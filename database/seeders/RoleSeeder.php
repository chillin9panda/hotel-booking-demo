<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'CEO',
            'Super Admin',
            'Admin',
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
