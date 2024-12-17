<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * The UserSeeder class seeds the database with User data.
 */
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create a specific admin user
        User::create([
            'name' => 'RayaneGod',
            'email' => 'rayane.god@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create a specific coach user
        User::create([
            'name' => 'RayaneDob',
            'email' => 'rayane.dob@example.com',
            'password' => Hash::make('password'),
            'role' => 'coach',
        ]);

        // Create a specific contestant user
        User::create([
            'name' => 'RayaneLol',
            'email' => 'rayane.lol@example.com',
            'password' => Hash::make('password'),
            'role' => 'contestant',
        ]);

        // Create 10 additional users with random roles
        User::factory(10)->create()->each(function ($user) {
            $roles = ['admin', 'coach', 'contestant'];
            $user->update(['role' => $roles[array_rand($roles)]]);
        });
    }
}
