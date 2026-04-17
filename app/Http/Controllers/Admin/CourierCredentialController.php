<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourierCredential;
use Illuminate\Http\Request;

class CourierCredentialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $credentials = CourierCredential::all();
        return view('admin.courier_credentials.index', compact('credentials'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $credential = CourierCredential::findOrFail($id);
        return view('admin.courier_credentials.edit', compact('credential'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $credential = CourierCredential::findOrFail($id);

        $request->validate([
            'courier_name' => 'required|string',
            'api_url' => 'nullable|url',
            'api_key' => 'nullable|string',
            'api_secret' => 'nullable|string',
            'username' => 'nullable|string',
            'password' => 'nullable|string',
            'clientId' => 'nullable|string',
            'status' => 'required|in:0,1',
        ]);

        $credential->update([
            'courier_name' => $request->courier_name,
            'api_url' => $request->api_url,
            'api_key' => $request->api_key,
            'api_secret' => $request->api_secret,
            'username' => $request->username,
            'password' => $request->password,
            'clientId' => $request->clientId,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.courier-credentials.index')->with('success', 'Courier credentials updated successfully.');
    }
}
