<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Whatsappsetting;
use App\Models\StatusType;
use App\Models\Courier;
use App\Models\Passbook;
use App\Models\User;
use App\Models\WhatappsUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class WhatsappSettingController extends Controller
{
    public function index()
    {
        $setting = Whatsappsetting::first() ?? new Whatsappsetting();
        $statusTypes = StatusType::all();
        
        return view('admin.whatsapp.index', compact('setting', 'statusTypes'));
    }

    public function updateSetting(Request $request)
    {
        $request->validate([
            'api_key' => 'required|string',
            'api_url' => 'required|url',
            'api_phone_number' => 'required|string',
        ]);
        $setting = Whatsappsetting::first() ?? new Whatsappsetting();
        $setting->api_key = $request->api_key;
        $setting->api_url = $request->api_url;
        $setting->api_phone_number = $request->api_phone_number;
        $setting->save();

        return response()->json(['success' => true, 'message' => 'WhatsApp settings updated successfully.']);
    }

    public function toggleGlobalStatus(Request $request)
    {
        $setting = Whatsappsetting::first() ?? new Whatsappsetting();
        $setting->is_enabled = $request->input('is_enabled') ? 1 : 0;
        $setting->save();

        return response()->json(['success' => true, 'message' => 'WhatsApp notifications status updated successfully.']);
    }

    public function updateStatusType(Request $request, $id)
    {
        $statusType = StatusType::findOrFail($id);

        $request->validate([
            'name' => 'required|string',
            'message_template' => 'required|string',
            'price' => 'required|numeric|min:0',
            'is_free' => 'nullable',
            'is_enabled' => 'nullable',
            'is_recommended' => 'nullable',
        ]);

        $statusType->update([
            'name' => $request->name,
            'message_template' => $request->message_template,
            'price' => $request->price,
            'is_free' => $request->is_free == 'Free',
            'is_enabled' => $request->has('is_enabled'),
            'is_recommended' => $request->has('is_recommended'),
        ]);

        return response()->json(['success' => true, 'message' => 'Notification type updated successfully.']);
    }

    public function toggleStatusType(Request $request, $id)
    {
        $statusType = StatusType::findOrFail($id);
        $statusType->is_enabled = $request->is_enabled;
        $statusType->save();

        return response()->json(['success' => true, 'message' => 'Status updated successfully.']);
    }
    
    public function sendOrderNotification(Courier $order, $notificationType)
    {
        Log::info('sendOrderNotification called', [
            'order_id' => $order->id,
            'notification_type' => $notificationType
        ]);

        // Get WhatsApp settings
        $settings = Whatsappsetting::first();
        
        if (!$settings || !$settings->is_enabled) {
            Log::warning('sendOrderNotification aborted: WhatsApp notifications are disabled globally.');
            return [
                'success' => false,
                'message' => 'WhatsApp notifications are disabled.'
            ];
        }

        // Get notification type settings from StatusType
        $notificationConfig = StatusType::where('type', $notificationType)->first();

        if (!$notificationConfig || !$notificationConfig->is_enabled) {
            Log::warning('sendOrderNotification aborted: This notification status type is disabled or does not exist.', [
                'notification_type' => $notificationType
            ]);
            return [
                'success' => false,
                'message' => 'This notification type is disabled by admin.'
            ];
        }

        // Get user (vendor)
        $user = $order->user;
        if (!$user) {
            Log::warning('sendOrderNotification aborted: User associated with order not found.', [
                'order_id' => $order->id
            ]);
            return [
                'success' => false,
                'message' => 'User associated with order not found.'
            ];
        }

        // Check if user has purchased this service
        $whatappsUser = WhatappsUser::where('users_id', $user->id)->first();
        $purchasedIds = [];
        if ($whatappsUser && $whatappsUser->notification_list) {
            $purchasedIds = explode(',', $whatappsUser->notification_list);
            $purchasedIds = array_filter(array_map('trim', $purchasedIds));
        }

        if ($user->isVendor() && !in_array($notificationConfig->id, $purchasedIds)) {
            Log::warning('sendOrderNotification aborted: User has not purchased this WhatsApp status service.', [
                'user_id' => $user->id,
                'status_type_id' => $notificationConfig->id,
                'status_type_name' => $notificationConfig->name
            ]);
            return [
                'success' => false,
                'message' => 'User has not purchased this WhatsApp service.'
            ];
        }

        // Get customer shipping details
        $customer = $order->shippingDetail;
        if (!$customer || !$customer->phone) {
            Log::warning('sendOrderNotification aborted: Customer phone number not found.', [
                'order_id' => $order->id
            ]);
            return [
                'success' => false,
                'message' => 'Customer phone number not found.'
            ];
        }

        // Prepare message components
        $components = $this->prepareComponents($order, $notificationType);
        if (!$components) {
            Log::warning('sendOrderNotification aborted: Failed to prepare components for WhatsApp notification.', [
                'order_id' => $order->id,
                'notification_type' => $notificationType
            ]);
            return [
                'success' => false,
                'message' => 'Failed to prepare components for WhatsApp notification.'
            ];
        }
        
        // Check user wallet balance for paid notifications
        if (!$notificationConfig->is_free && $user->isVendor()) {
            if ($user->wallet_balance < $notificationConfig->price) {
                Log::warning('sendOrderNotification aborted: Insufficient wallet balance.', [
                    'user_id' => $user->id,
                    'wallet_balance' => $user->wallet_balance,
                    'required_price' => $notificationConfig->price
                ]);
                return [
                    'success' => false,
                    'message' => 'Insufficient wallet balance for WhatsApp notification.'
                ];
            }
        }

        // Send WhatsApp message
        $response = $this->sendMessage($customer->phone, $notificationType, $components);
        
        // Log the notification
        Log::info('WhatsApp Notification Processed', [
            'order_id' => $order->id,
            'user_id' => $user->id,
            'notification_type' => $notificationType,
            'phone_number' => $customer->phone,
            'message' => $components,
            'charge' => $notificationConfig->is_free ? 0 : $notificationConfig->price,
            'status' => $response['success'] ? 'sent' : 'failed',
            'response' => $response,
        ]);
 
        // Deduct wallet balance if paid and successful
        if ($response['success'] && !$notificationConfig->is_free && $user->isVendor()) { 
            $price = floatval($notificationConfig->price);
            $user->decrement('wallet_balance', $price);
            $newBalance = floatval($user->fresh()->wallet_balance);

            // Create Passbook Entry
            Passbook::create([
                'user_id' => $user->id,
                'description' => "WhatsApp notification sent for {$notificationConfig->name} — Order No. #{$order->order_id}",
                'credit' => 0,
                'debit' => $price,
                'balance' => $newBalance,
                'courier_id' => $order->id,
            ]);
        }

        return $response;
    }

    /**
     * Send WhatsApp message via API.
     *
     * @param string $phoneNumber
     * @param string $templateName
     * @param array $components
     * @return array
     */
    protected function sendMessage($phoneNumber, $templateName, $components = [])
    {
        $settings = Whatsappsetting::first();
        if (!$settings || !$settings->api_url || !$settings->api_key) {
            return [
                'success' => false,
                'message' => 'WhatsApp API credentials not configured.'
            ];
        }
        
        try {
            // Format phone number (remove spaces and special characters)
            $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);
            if (strlen($phoneNumber) === 10) {
                $phoneNumber = '91' . $phoneNumber;
            }

            $data = [
                "token" => $settings->api_key,
                "phone" => $phoneNumber,
                "template_name" => $templateName,
                "template_language" => "en",
                "components" => $components
            ];
                
            // Make API request
            $apiUrl = rtrim($settings->api_url, '/') . '/api/v2/templates/send';
            
            Log::info('Hitting WhatsApp API', [
                'url' => $apiUrl,
                'phone' => $phoneNumber,
                'template' => $templateName,
                'payload' => $data
            ]);

            $response = Http::withHeaders([ 
                'Content-Type' => 'application/json',
            ])->post($apiUrl, $data);

            if ($response->successful()) {
                Log::info('WhatsApp API Response Success', [
                    'phone' => $phoneNumber,
                    'response' => $response->json()
                ]);
                return [
                    'success' => true,
                    'message' => 'WhatsApp message sent successfully.',
                    'response' => $response->json()
                ];
            }

            Log::error('WhatsApp API Response Failed', [
                'phone' => $phoneNumber,
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to send WhatsApp message.',
                'response' => $response->json()
            ];
        } catch (\Exception $e) {
            Log::error('WhatsApp API Error: ' . $e->getMessage());

            return [
                'success' => false,
                'message' => 'Error sending WhatsApp message: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Prepare message with dynamic data.
     *
     * @param Courier $order
     * @param string $notificationType
     * @return array
     */
    protected function prepareComponents($order, $notificationType)
    {
        // Define notification groups for clarity
        $deliveredTypes = ['delivered', 'manifest_created'];
        $outForDeliveryTypes = ['out_for_delivery', 'in_transit__reached_hub', 'rto_return_to_origin'];

        if (in_array($notificationType, $deliveredTypes, true)) {
            return $this->deliveredComponents($order);
        }

        if (in_array($notificationType, $outForDeliveryTypes, true)) {
            return $this->outforDeliveryComponents($order);
        }
		
        if (in_array($notificationType, ['shipment_picked_up'], true)) {
            return $this->shipmentPickupComponents($order);
        }

        return []; // fallback if type not matched
    }

    private function shipmentPickupComponents($order)
    {
        $customer = $order->shippingDetail;

        return [
            [
                'type' => 'BODY',
                'parameters' => [
					['type' => 'text', 'text' => trim(($customer->first_name ?? '') . ' ' . ($customer->last_name ?? '')) ?: 'Customer'],
					['type' => 'text', 'text' => $order->order_id ?? 'N/A'],
					['type' => 'text', 'text' => $order->awb_number ?? 'N/A'],
				],
            ],
        ];
    }
	
    private function deliveredComponents($order)
    {
        $customer = $order->shippingDetail;
        $user = $order->user;
        $warehouse = $order->warehouse;

        return [
            [
                'type' => 'BODY',
                'parameters' => [
					['type' => 'text', 'text' => trim(($customer->first_name ?? '') . ' ' . ($customer->last_name ?? '')) ?: 'Customer'],
					['type' => 'text', 'text' => $order->order_id ?? 'N/A'],
					['type' => 'text', 'text' => $user->company ?? $user->name ?? $warehouse->warehouse_name ?? 'N/A'],
				],
            ],
        ];
    }

    private function outforDeliveryComponents($order)
    {
        $customer = $order->shippingDetail;

        return [
            [
                'type' => 'BODY',
                'parameters' => [
                        ['type' => 'text', 'text' => trim(($customer->first_name ?? '') . ' ' . ($customer->last_name ?? '')) ?: 'Customer'],
                        ['type' => 'text', 'text' => $order->order_id ?? 'N/A'],
                    ],
            ],
        ];
    }

    public function userServices()
    {
        $userId = Auth::id();
        
        $settings = Whatsappsetting::first();
        if (!$settings || !$settings->is_enabled) {
            $statusTypes = collect();
        } else {
            $statusTypes = StatusType::where('is_enabled', true)->get();
        }

        $whatsappUser = WhatappsUser::where('users_id', $userId)->first();
        
        $purchasedIds = [];
        if ($whatsappUser && $whatsappUser->notification_list) {
            $purchasedIds = explode(',', $whatsappUser->notification_list);
            $purchasedIds = array_filter(array_map('trim', $purchasedIds));
        }

        $totalPurchased = count($purchasedIds);
        $activeServices = count($purchasedIds);
        $availableToPurchase = max(0, $statusTypes->count() - $totalPurchased);

        return view('admin.whatsapp.services', compact(
            'statusTypes',
            'whatsappUser',
            'purchasedIds',
            'totalPurchased',
            'activeServices',
            'availableToPurchase'
        ));
    }

    public function addUserService(Request $request)
    {
        $request->validate([
            'status_type_id' => 'required|exists:status_types,id',
        ]);

        $userId = Auth::id();
        $statusTypeId = $request->input('status_type_id');

        $statusType = StatusType::find($statusTypeId);
        if (!$statusType || !$statusType->is_enabled) {
            return response()->json([
                'success' => false,
                'message' => 'This service is not active.'
            ]);
        }

        $whatsappUser = WhatappsUser::where('users_id', $userId)->first();

        if ($whatsappUser) {
            $list = $whatsappUser->notification_list ? explode(',', $whatsappUser->notification_list) : [];
            $list = array_filter(array_map('trim', $list));

            if (!in_array($statusTypeId, $list)) {
                $list[] = $statusTypeId;
                $whatsappUser->notification_list = implode(',', $list);
                $whatsappUser->updated_at = now();
                $whatsappUser->save();
            }
        } else {
            WhatappsUser::create([
                'users_id' => $userId,
                'notification_list' => $statusTypeId,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Service added successfully.'
        ]);
    }

    public function removeUserService(Request $request)
    {
        $request->validate([
            'status_type_id' => 'required|exists:status_types,id',
        ]);

        $userId = Auth::id();
        $statusTypeId = $request->input('status_type_id');
        $whatsappUser = WhatappsUser::where('users_id', $userId)->first();

        if ($whatsappUser) {
            $list = $whatsappUser->notification_list ? explode(',', $whatsappUser->notification_list) : [];
            $list = array_filter(array_map('trim', $list));

            if (($key = array_search($statusTypeId, $list)) !== false) {
                unset($list[$key]);
                $whatsappUser->notification_list = implode(',', $list);
                $whatsappUser->updated_at = now();
                $whatsappUser->save();
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Service removed successfully.'
        ]);
    }

}
