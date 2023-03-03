<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = array('Admin');
        
        foreach ($roles as $key => $role) {
            $role_exists = Role::where('name', $role)->first();

            // Check if role exists
            if (!$role_exists) {
                // If not exists, then create
                $role_exists = Role::create(['name' => $role]);
            }
        }
    }
}
