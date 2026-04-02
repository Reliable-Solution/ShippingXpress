<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('staff')->latest()->get();
        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        $modules = $this->getModules();
        return view('admin.roles.create', compact('modules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:role,name',
        ]);

        $permissions = [];
        foreach ($request->permissions ?? [] as $module => $actions) {
            $permissions[$module] = $actions;
        }

        Role::create([
            'name' => $request->name,
            'permissions' => $permissions,
        ]);

        return redirect()->route('admin.roles.index')->with('success', 'Role created successfully');
    }

    public function edit(Role $role)
    {
        $modules = $this->getModules();
        return view('admin.roles.edit', compact('role', 'modules'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:role,name,' . $role->id,
        ]);

        $permissions = [];
        foreach ($request->permissions ?? [] as $module => $actions) {
            $permissions[$module] = $actions;
        }

        $role->update([
            'name' => $request->name,
            'permissions' => $permissions,
        ]);

        return redirect()->route('admin.roles.index')->with('success', 'Role updated successfully');
    }

    public function destroy(Role $role)
    {
        if ($role->staff()->count() > 0) {
            return back()->with('error', 'Cannot delete role with assigned staff members');
        }

        $role->delete();
        return redirect()->route('admin.roles.index')->with('success', 'Role deleted successfully');
    }

    private function getModules()
    {
        return [
            'orders' => 'Orders',
            'warehouses' => 'Warehouses',
            // 'shipments' => 'Shipments',
            'remittances' => 'Remittances',
            // 'reports' => 'Reports',
            'vendors' => 'Vendors',
            'rate_carts' => 'Rate Cart',
            'kyc' => 'KYC Management',
            'pickup-requests' => 'Pickup Requests',
            'bulk_order' => 'Bulk Order',
            // 'pincode' => 'Pincode Serviceability',
            // 'vendor_payment_requests' => 'Vendor Payment Requests',
            'tickets' => 'Tickets',
            'staff' => 'Staff Management',
            'roles' => 'Roles Management',
            'ndrShipments' => 'ndrShipments',
            'order-report' => 'Order Report',
            'passbook' => 'Passbook',
            'recharge-history' => 'Recharge History',
            'payment-report' => 'Payment Report',
            'billing-invoice' => 'Billing Invoice',
            'demo-videos' => 'Demo Video',
            'vendor-payments' => 'Vendor Payment',
            'weight-discrepancies' => 'Weight Discrepancies',
            'product-master' => 'Product Master',
            'cod-payout' => 'COD Payout',

        ];
    }
}
