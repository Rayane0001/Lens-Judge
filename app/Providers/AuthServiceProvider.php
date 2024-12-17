<?php

use App\Models\Competition;
use App\Models\Team;
use App\Models\Challenge;
use App\Policies\CompetitionPolicy;
use App\Policies\TeamPolicy;
use App\Policies\ChallengePolicy;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->registerPolicies();

        // Enregistrement des policies
        Gate::define('view-competition', [CompetitionPolicy::class, 'view']);
        Gate::define('manage-competitions', [CompetitionPolicy::class, 'manage']);
        Gate::define('view-report', [CompetitionPolicy::class, 'viewReport']);
        Gate::define('view-team', [TeamPolicy::class, 'view']);
        Gate::define('manage-members', [TeamPolicy::class, 'manageMembers']);
        Gate::define('update-description', [TeamPolicy::class, 'updateDescription']);
        Gate::define('update-visual', [TeamPolicy::class, 'updateVisual']);
        Gate::define('view-challenge', [ChallengePolicy::class, 'view']);
        Gate::define('submit-solution', [ChallengePolicy::class, 'submitSolution']);
    }
}
