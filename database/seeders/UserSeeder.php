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
        // Créer les rôles
        $adminRole = Role::create(['name' => 'admin']);
        $coachRole = Role::create(['name' => 'coach']);
        $contestantRole = Role::create(['name' => 'contestant']);

        // Créer les utilisateurs
        $admin = User::create([
            'name' => 'RayaneGod',
            'email' => 'rayane.god@example.com',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole($adminRole);

        $coach = User::create([
            'name' => 'RayaneDob',
            'email' => 'rayane.dob@example.com',
            'password' => Hash::make('password'),
        ]);
        $coach->assignRole($coachRole);

        $contestant = User::create([
            'name' => 'RayaneLol',
            'email' => 'rayane.lol@example.com',
            'password' => Hash::make('password'),
        ]);
        $contestant->assignRole($contestantRole);

        // Créer 10 utilisateurs supplémentaires avec des rôles aléatoires
        User::factory(10)->create()->each(function ($user) {
            $user->assignRole(['admin', 'coach', 'contestant'][rand(0, 2)]);
        });
    }
}
