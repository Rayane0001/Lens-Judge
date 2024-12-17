<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create specific users with roles
        User::create([
            'name' => 'RayaneGod',
            'email' => 'rayane.god@example.com',
            'password' => Hash::make('password'), // Replace with a secure password
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'RayaneDob',
            'email' => 'rayane.dob@example.com',
            'password' => Hash::make('password'), // Replace with a secure password
            'role' => 'coach',
        ]);

        User::create([
            'name' => 'RayaneLol',
            'email' => 'rayane.lol@example.com',
            'password' => Hash::make('password'), // Replace with a secure password
            'role' => 'contestant',
        ]);

        // Create 10 additional users using the UserFactory
        User::factory(10)->create();
    }
}
