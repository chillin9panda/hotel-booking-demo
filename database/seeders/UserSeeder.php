<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'first_name' => 'Duressa',
            'last_name' => 'Markos',
            'email' => env('DEFAULT_USER_EMAIL'),
            'phone_number' => '0916042902',
            'password' => Hash::make(env('DEFAULT_USER_PASSWORD')),
            'added_by' => null,
            'is_system_active' => true
        ]);
    }
}
