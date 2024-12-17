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
        User::create([
            'name' => 'RayaneGod',
            'email' => 'rayane.god@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'RayaneDob',
            'email' => 'rayane.dob@example.com',
            'password' => Hash::make('password'),
            'role' => 'coach',
        ]);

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
