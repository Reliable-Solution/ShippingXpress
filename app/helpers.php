<?php

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

/*
 * Assign Role to User
 */
if (!function_exists('assignRole')) {
    function assignRole($user, $role) {
        try {
            if ($role != null && $role != '') {
                $role_exists = Role::where('name', $role)->first();
    
                // Check if role exists
                if (!$role_exists) {
                    // If not exists, then create
                    $role_exists = Role::create(['name' => $role]);
                }
    
                if (!$user->hasRole($role)) {
                    $user->assignRole($role);
                }
            }
            return true;
        } catch (\Exception $e) {
            \Log::error($e->getMessage());
            return false;
        }
    }
}