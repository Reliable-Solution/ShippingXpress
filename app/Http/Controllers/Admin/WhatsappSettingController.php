<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhatsappSetting;
use App\Models\StatusType;
use Illuminate\Http\Request;

class WhatsappSettingController extends Controller
{
    public function index()
    {
        $setting = WhatsappSetting::first() ?? new WhatsappSetting();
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
        $setting = WhatsappSetting::first() ?? new WhatsappSetting();
        $setting->api_key = $request->api_key;
        $setting->api_url = $request->api_url;
        $setting->api_phone_number = $request->api_phone_number;
        $setting->is_enabled = $request->has('is_enabled');
        $setting->save();

        return response()->json(['success' => true, 'message' => 'WhatsApp settings updated successfully.']);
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
}
