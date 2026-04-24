<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\AdminProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Get super_admin role
            $superAdminRole = Role::where('nama_role', 'super_admin')->first();
            
            if (!$superAdminRole) {
                $this->command->error('Super Admin role not found. Run RoleSeeder first!');
                return;
            }

            // Create super admin user
            $user = User::firstOrCreate(
                ['email' => 'superadmin@properti.com'],
                [
                    'password' => Hash::make('SuperAdmin123!'),
                    'role_id' => $superAdminRole->id,
                    'email_verified_at' => now(),
                ]
            );

            // Create admin profile
            AdminProfile::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'nama_lengkap' => 'Super Administrator',
                    'divisi' => 'IT & Development',
                    'jabatan' => 'System Administrator',
                    'no_hp' => '081234567890',
                ]
            );

            $this->command->info('Super Admin created successfully!');
            $this->command->info('Email: superadmin@properti.com');
            $this->command->info('Password: SuperAdmin123!');
        });
    }
}