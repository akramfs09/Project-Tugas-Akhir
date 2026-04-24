<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['super_admin', 'admin', 'customer'];
        
        foreach ($roles as $role) {
            Role::firstOrCreate(['nama_role' => $role]);
        }
        
        $this->command->info('Roles seeded successfully!');
    }
}