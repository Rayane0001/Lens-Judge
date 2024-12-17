<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/**
 * The Competition model represents a competition event.
 * It includes attributes such as name, description, registration dates, and visual elements.
 *
 * Relationships:
 * - Has many challenges associated with it.
 * - Has many teams participating in it.
 * - Has many submissions through the associated teams.
 */
class Competition extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'registration_start_date', 'registration_end_date', 'visual', 'report'];

    /**
     * Get all challenges associated with the competition.
     *
     * @return HasMany
     */
    public function challenges(): HasMany
    {
        return $this->hasMany(Challenge::class, 'id');
    }

    /**
     * Get all teams associated with the competition.
     *
     * @return HasMany
     */
    public function teams(): HasMany
    {
        return $this->hasMany(Team::class, 'id_competition');
    }

    public function threads(): HasMany
    {
        return $this->hasMany(DiscussionThread::class, 'id_competition');
    }

    /**
     * Relation with all submissions via teams.
     *
     * @return HasManyThrough
     */
    public function submissions(): HasManyThrough
    {
        return $this->hasManyThrough(Submission::class, Team::class, 'id_competition', 'id_team');
    }
}
