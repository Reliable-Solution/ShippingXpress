<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Courier extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'order_id',
        'courier_category',
        'courier_type',
        'payment_method',
        'weight',
        'length',
        'breadth',
        'height',
        'volumetric_weight',
        'vol_weight',
        'shipping_charges',
        'shopify_shipping_charges',
        'woocommerce_shipping_charges',
        'fee_amount',
        'fee_name',
        'cod_charges',
        'cod_amt',
        'tax_amount',
        'TaxIncluded',
        'discount',
        'Amt_off',
        'status',
        'vendor_id',
        'vendor_order_no',
        'warehouse_id',
        'transport_mode',
        'courier_company',
        'courier_status',
        'courier_status_date',
        'awb_number',
        'ndr_status',
        'ndr_type',
        'expected_tat',
        'seller_name',
        'is_deleted',
        'shopify_id',
        'spid',
        'channels',
        'wc_id',
        'error',
        'eway_no', 
        'cod_utilize',
        'return_reason',
        'weight_status',
        'transport_id',
        'inv_num',
        'inv_amt',
        'box_count',
        'description',
        'waybills',
        'doc_file',
    ];
    
    protected $appends = [
        'created_date', 'updated_date', 'grand_total'
    ];

    /**
     * Model casts
     * Ensure expected_tat is treated as a date by Eloquent
     */
    protected $casts = [
        'expected_tat' => 'date',
        'courier_status' => 'integer',
        'status' => 'boolean',
    ];

    /**
     * Get the shippingDetail associated with the Courier
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function shippingDetail()
    {
        return $this->hasOne(CourierShippingDetail::class);
    }

    /**
     * Get the billingDetail associated with the Courier
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function billingDetail()
    {
        return $this->hasOne(CourierBillingDetail::class);
    }

    /**
     * Get all of the products for the Courier
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function products()
    {
        return $this->hasMany(CourierProduct::class);
    }

    public function productMasters()
    {
        return $this->hasMany(ProductMaster::class, 'courier_id');
    }

    /**
     * Get all of the firstProduct for the Courier
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function firstProduct()
    {
        return $this->hasOne(CourierProduct::class);
    }

    public function getCreatedDateAttribute()
    {
        $date = $this->created_at;
        if (!$date) return 'N/A';
        return ($date instanceof \Carbon\Carbon) ? $date->format('d-m-Y') : \Carbon\Carbon::parse($date)->format('d-m-Y');
    }

    public function getUpdatedDateAttribute()
    {
        $date = $this->updated_at;
        if (!$date) return 'N/A';
        return ($date instanceof \Carbon\Carbon) ? $date->format('d-m-Y') : \Carbon\Carbon::parse($date)->format('d-m-Y');
    }
    
    public function getGrandTotalAttribute()
    {
        $total = $this->products->pluck('total')->toArray();
        return array_sum($total);
    }

    public function remittance()
    {
        return $this->hasOne(Remittance::class, 'awb', 'awb_number');
    }

    public function vendor()
    {
        return $this->belongsTo(User::class, 'vendor_id');
    }
    public function lostCourier()
    {
        return $this->hasOne(LostCourier::class, 'courier_id');
    }

    public function qcQuestion()
    {
        return $this->hasOne(courier_qc_question::class, 'courier_id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'vendor_id'); // if FK is vendor_id
    }

    protected static function booted()
    {
        static::updated(function ($courier) {
            // Trigger Shopify / WooCommerce fulfillment on AWB assignment
            if ($courier->isDirty('awb_number') && !empty($courier->awb_number) && empty($courier->getOriginal('awb_number'))) {
                // 1. Shopify
                if (!empty($courier->shopify_id)) {
                    try {
                        $integration = \App\Models\ShopifyIntegration::where('user_id', $courier->vendor_id)->where('is_active', 1)->first();
                        if ($integration) {
                            \Log::info("Triggering Shopify fulfillment call on Courier AWB update", [
                                'shopify_id' => $courier->shopify_id,
                                'awb' => $courier->awb_number,
                                'courier_company' => $courier->courier_company
                            ]);
                            $shopifyService = app(\App\Services\ShopifyService::class);
                            $shopifyService->fulfillOrder($integration, $courier->shopify_id, $courier->courier_company, $courier->awb_number);
                        }
                    } catch (\Exception $e) {
                        \Log::error('Failed to trigger Shopify fulfillment on Courier AWB update: ' . $e->getMessage());
                    }
                }

                // 2. WooCommerce
                if (!empty($courier->wc_id)) {
                    try {
                        $wcIntegration = \App\Models\WordPressIntegration::where('user_id', $courier->vendor_id)->where('is_active', 1)->first();
                        if ($wcIntegration) {
                            \Log::info("Triggering WooCommerce fulfillment call on Courier AWB update", [
                                'wc_id' => $courier->wc_id,
                                'awb' => $courier->awb_number,
                                'courier_company' => $courier->courier_company
                            ]);
                            $wordPressService = app(\App\Services\WordPressService::class);
                            $wordPressService->fulfillOrder($wcIntegration, $courier->wc_id, $courier->courier_company, $courier->awb_number);
                        }
                    } catch (\Exception $e) {
                        \Log::error('Failed to trigger WooCommerce fulfillment on Courier AWB update: ' . $e->getMessage());
                    }
                }
            }

            if ($courier->isDirty('courier_status')) {
                $newStatus = (int)$courier->courier_status;
                
                $type = null;
                if (in_array($newStatus, [8, 13], true)) {
                    $type = 'delivered';
                } elseif ($newStatus === 3) {
                    $type = 'manifest_created';
                } elseif ($newStatus === 7) {
                    $type = 'out_for_delivery';
                } elseif (in_array($newStatus, [5, 6], true)) {
                    $type = 'in_transit__reached_hub';
                } elseif (in_array($newStatus, [9, 10], true)) {
                    $type = 'rto_return_to_origin';
                }
                
                if ($type) {
                    try {
                        $controller = app()->make(\App\Http\Controllers\Admin\WhatsappSettingController::class);
                        $controller->sendOrderNotification($courier, $type);
                    } catch (\Exception $e) {
                        \Log::error('Failed to trigger WhatsApp notification on Courier status update: ' . $e->getMessage());
                    }
                }
            }
        });
    }

    /**
     * Calculate exact grand total matching the show blade and index blade.
     */
    public function getCalculatedGrandTotalAttribute(): float
    {
        $totalProductNetPrice = 0;
        foreach ($this->products ?? [] as $product) {
            $itemDiscount = (float) ($product->discount_amount ?? 0);
            $itemGrossPrice = (float) ($product->amount ?? 0) * (int) ($product->qty ?? 1);
            $itemNetPrice = max(0, $itemGrossPrice - $itemDiscount);
            $totalProductNetPrice += $itemNetPrice;
        }

        $taxToAdd = ((int)($this->TaxIncluded ?? 0) === 1) ? 0 : (float)($this->tax_amount ?? 0);

        $grandTotal = $totalProductNetPrice
            - (float)($this->discount ?? 0)
            - (float)($this->Amt_off ?? 0)
            + $taxToAdd
            + (float)($this->cod_charges ?? 0)
            + (float)($this->shopify_shipping_charges ?? 0)
            + (float)($this->woocommerce_shipping_charges ?? 0)
            + (float)($this->fee_amount ?? 0)
            + (float)($this->shipping_charges ?? 0);

        return (float) max(0, $grandTotal);
    }
}

