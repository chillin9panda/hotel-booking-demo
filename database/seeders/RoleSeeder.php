<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'Super Admin', // System Admin
            'Sub Admin', // System Sub Admin
            'CEO',
            'Admin', // Hotel Admin
            'Manager',
            'Receptionist',
            'Cashier'
        ];

        foreach ($roles as $role) {
            Role::create([
                'name' => $role,
                'is_deleted' => false,
            ]);
        }
    }
}
