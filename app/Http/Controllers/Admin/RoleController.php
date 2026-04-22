<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

use DataTables;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Role::withCount('staff')->latest();

            // Apply date range filters
            $dateField = $request->get('date_field', 'created_at');
            if ($request->has('from_date') && !empty($request->from_date)) {
                $query->whereDate($dateField, '>=', $request->from_date);
            }
            if ($request->has('to_date') && !empty($request->to_date)) {
                $query->whereDate($dateField, '<=', $request->to_date);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if ($search = $request->input('search.value')) {
                        $query->where(function ($q) use ($search) {
                            $q->where('role.name', 'like', "%{$search}%")
                                ->orWhere('role.created_at', 'like', "%{$search}%");
                        });
                    }

                    $columns = $request->input('columns');
                    if (is_array($columns)) {
                        foreach ($columns as $column) {
                            $searchValue = $column['search']['value'] ?? null;
                            if ($searchValue && $searchValue !== '') {
                                $colName = $column['name'] ?? null;
                                switch ($colName) {
                                    case 'name':
                                        $query->where('name', 'like', "%{$searchValue}%");
                                        break;
                                    case 'created_at':
                                        $query->whereDate('created_at', $searchValue);
                                        break;
                                }
                            }
                        }
                    }
                })
                ->addColumn('action', function ($row) {
                    $editUrl = route('admin.roles.edit', $row->id);
                    $deleteUrl = route('admin.roles.destroy', $row->id);
                    $csrf = csrf_field();
                    $method = method_field('DELETE');

                    return '
                    <div class="action-buttons">
                        <a href="' . $editUrl . '" class="btn-action btn-edit" title="Edit">
                            <i class="bx bx-edit"></i>
                        </a>
                        <form action="' . $deleteUrl . '" method="POST" style="display:inline;" onsubmit="return confirm(\'Are you sure you want to delete this role?\')">
                            ' . $csrf . '
                            ' . $method . '
                            <button type="submit" class="btn-action btn-delete" title="Delete">
                                <i class="bx bx-trash"></i>
                            </button>
                        </form>
                    </div>';
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->format('Y-m-d');
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin.roles.index');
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
