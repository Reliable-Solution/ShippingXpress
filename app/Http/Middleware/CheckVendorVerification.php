<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckVendorVerification
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Admin (type=0) - Full access, no checks
        if ($user->type == 0) {
            return $next($request);
        }

        // Vendor (type=1) - Check verification status
        if ($user->type == 1) {
            if ($user->is_verify != '1') {
                return redirect()->route('dashboard')->with('error', 'You don\'t have approval to access this module, Please wait for admin approval.');
            }
            return $next($request);
        }

        // Staff (type=2) - Check active status and role permissions
        if ($user->type == 2) {
            // Check if staff is active
            if (isset($user->status) && $user->status == 0) {
                return redirect()->route('dashboard')->with('error', 'Your account is inactive');
            }

            // Check if staff has role assigned
            if (!$user->role_id || !$user->role) {
                return redirect()->route('dashboard')->with('error', 'No role assigned to your account');
            }

            // Get current route name and extract module
            $routeName = $request->route()->getName();

            // Skip permission check for dashboard and profile routes
            $skipRoutes = ['dashboard', 'admin.profileUpdate', 'admin.updateProfile', 'adminLogout'];
            if (in_array($routeName, $skipRoutes)) {
                return $next($request);
            }

            $module = $this->getModuleFromRoute($routeName);
            $action = $this->getActionFromRoute($routeName);

            // If module detected, check permission (if not detected, block access)
            if ($module) {
                if (!$user->hasPermission($module, $action)) {
                    return redirect()->route('dashboard')->with('error', 'You don\'t have permission to access this module');
                }
            } else {
                // Module not detected - log for debugging and block access
                \Log::warning('Staff access blocked - Module not detected for route: ' . $routeName);
                return redirect()->route('dashboard')->with('error', 'Access denied - Route not configured: ' . $routeName);
            }

            return $next($request);
        }

        return $next($request);
    }

    private function getModuleFromRoute($routeName)
    {
        // Special route mappings
        $specialRoutes = [
            'vendorIndex' => 'vendors',
            'vendorAdd' => 'vendors',
            'vendorEdit' => 'vendors',
            'deleteVendor' => 'vendors',
            'deleteVendorListing' => 'vendors',
            'restoreVendor' => 'vendors',
            'storeVendor' => 'vendors',
            'updateVendor' => 'vendors',
            'loginAsVendor' => 'vendors',
            'vendorRange' => 'vendors',
            'vendorRangeShow' => 'vendors',
            'storeVendorRange' => 'vendors',
            'toggleVendorBooking' => 'vendors',
            'toggleVendorVerification' => 'vendors',
            'toggleVendorSendMessage' => 'vendors',
            'pendingClients' => 'vendors',
            'get_setting' => 'vendors',
            'add_Setting' => 'vendors',
            'vendorOrder' => 'orders',
            'vendorShipmentShow' => 'shipments',
            'ndrShipments' => 'shipments',
            'shipments' => 'shipments',
            'bulkOrder' => 'bulk_order',
            'rate_calculator' => 'rate_carts',
            'rate_calculate' => 'rate_carts',
            'vendorPaymentRequests' => 'vendor_payment_requests',
            'report' => 'reports',
            'dailyReport' => 'reports',
            'shipmentSummaryReport' => 'reports',
            'kyc' => 'kyc',
            'remittances' => 'remittances',
            'ndrShipments' => 'ndrShipments',
        ];

        // Remove admin. prefix
        $route = str_replace('admin.', '', $routeName);

        // Check special routes first (exact match)
        if (isset($specialRoutes[$route])) {
            return $specialRoutes[$route];
        }

        // Check if route contains any special pattern
        foreach ($specialRoutes as $pattern => $module) {
            if (str_contains($route, $pattern)) {
                return $module;
            }
        }

        // Extract module from route name (e.g., orders.index -> orders)
        if (preg_match('/^([a-z_-]+)\./i', $route, $matches)) {
            return $matches[1];
        }

        // If no dot found, the route itself might be the module (e.g., kyc, shipments)
        if (preg_match('/^([a-z_-]+)$/i', $route, $matches)) {
            return $matches[1];
        }

        return null;
    }

    private function getActionFromRoute($routeName)
    {
        // Remove admin. prefix for checking
        $route = str_replace('admin.', '', $routeName);

        // Check for specific action patterns in route name
        // Create actions
        if (str_contains($route, 'Add') || str_contains($route, 'add') || 
            str_contains($route, 'store') || str_contains($route, 'Store') ||
            str_contains($route, '.create') || str_contains($route, '.store')) {
            return 'create';
        }

        // Edit actions
        if (str_contains($route, 'Edit') || str_contains($route, 'edit') || 
            str_contains($route, 'update') || str_contains($route, 'Update') ||
            str_contains($route, '.edit') || str_contains($route, '.update') ||
            str_contains($route, 'toggle')) {
            return 'edit';
        }

        // Delete actions
        if (str_contains($route, 'delete') || str_contains($route, 'Delete') ||
            str_contains($route, 'destroy') || str_contains($route, '.destroy')) {
            return 'delete';
        }

        // View actions (index, show, listing, etc.)
        if (str_contains($route, 'Index') || str_contains($route, 'index') ||
            str_contains($route, 'Show') || str_contains($route, 'show') ||
            str_contains($route, 'Listing') || str_contains($route, 'listing') ||
            str_contains($route, '.index') || str_contains($route, '.show')) {
            return 'view';
        }

        // Default to view for safety
        return 'view';
    }
}
