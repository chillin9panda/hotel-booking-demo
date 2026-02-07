<?php

namespace Database\Seeders;

use App\Models\AssignedRoles;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class AssignedRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superUser = User::Where('email', 'chillin9panda@gmail.com')->first();
        $superRole = Role::Where('name', 'Super Admin')->first();

        AssignedRoles::create([
            'user_id' => $superUser->id,
            'role_id' => $superRole->id,
            'assigned_by_id' => null,
            'is_active' => false
        ]);
    }
}
