<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Competition;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Policies\CompetitionPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * Register any authentication / authorization services.
     */
    public function boot()
    {
        $this->registerPolicies();

        // Define Gates for roles

        // Check if the user can view competitions
        Gate::define('view-competition', function (User $user) {
            return $user->role === 'admin' || $user->role === 'coach' || $user->role === 'contestant';
        });

        // Check if the user can manage competitions
        Gate::define('manage-competition', function (User $user) {
            return $user->role === 'admin';
        });

        // Check if the user can manage teams
        Gate::define('manage-team', function (User $user, Team $team) {
            return $user->role === 'admin' || $user->role === 'coach' && $team->coach_id === $user->id;
        });
    }

    protected $policies = [
        Competition::class => CompetitionPolicy::class,
    ];
}
