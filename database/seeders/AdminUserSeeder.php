<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = User::role('Admin')->count();
        
        if ($admins == 0) {
            $admin = User::updateOrCreate([
                'email' => env('DEFAULT_ADMIN_EMAIL', 'admin@globalnetwork.in'),
            ],[
                'name' => env('DEFAULT_ADMIN_NAME', 'Admin'),
                'password' => Hash::make(env('DEFAULT_ADMIN_PASSWORD', '12345678'))
            ]);
            
            $admin->email_verified_at = time();
            $admin->save();

            assignRole($admin, 'Admin');
        }
    }
}
