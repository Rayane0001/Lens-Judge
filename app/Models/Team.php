<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * The Team model represents a team entity.
 * It includes attributes such as name, description, visual, creation date, competition ID, and coach ID.
 *
 * Relationships:
 * - Has many members.
 * - Belongs to a coach.
 * - Has many submissions.
 * - Belongs to a competition.
 * - Has many challenges.
 * - Has many scores.
 */
class Team extends Model
{
    use HasFactory;

    protected $table = 'teams';

    // Define the fillable attributes for mass assignment
    protected $fillable = [
        'name',
        'description',
        'visuel',
        'creation_date',
        'id_competition',
        'id_coach',
    ];

    // Define the date attributes
    protected $dates = ['creation_date'];

    /**
     * Define a one-to-many relationship with the User model for team members.
     *
     * @return HasMany
     */
    public function members(): HasMany
    {
        return $this->hasMany(User::class, 'id_team');
    }

    /**
     * Define an inverse one-to-many relationship with the User model for the coach.
     *
     * @return BelongsTo
     */
    public function coach(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_coach');
    }

    /**
     * Define a one-to-many relationship with the Submission model.
     *
     * @return HasMany
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class, 'id_team');
    }

    /**
     * Define an inverse one-to-many relationship with the Competition model.
     *
     * @return BelongsTo
     */
    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class, 'id_competition');
    }

    /**
     * Define a one-to-many relationship with the Challenge model.
     *
     * @return HasMany
     */
    public function challenges(): HasMany
    {
        return $this->hasMany(Challenge::class);
    }

    /**
     * Define a one-to-many relationship with the Score model.
     *
     * @return HasMany
     */
    public function scores(): HasMany
    {
        return $this->hasMany(Score::class, 'id_team'); // Explicit foreign key
    }

    /**
     * Calculate the total score for the team.
     *
     * @return int
     */
    public function getTotalScoreAttribute(): int
    {
        $score = 0;
        foreach ($this->scores as $s) {
            $score += $s->value;
        }
        return $score;
    }
}
