<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a default user
        User::create([
            'name' => 'Arpit',
            'email' => 'deva@example.com',
            'password' => Hash::make('1234'), // encrypt password
            'role_id' => 2, // optional if you have role_id column
        ]);
    }
}
