<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * The Challenge model represents a challenge within a competition.
 * It includes attributes such as name, difficulty level, statement, and description.
 *
 * Relationships:
 * - Belongs to a Competition.
 * - Has a many-to-many relationship with the Test model.
 * - Has a scoring relationship with the Test model.
 */
class Challenge extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'difficulty_level', 'statement', 'description', 'id_competition'];

    /**
     * Get the competition that owns the challenge.
     *
     * @return BelongsTo
     */
    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class);
    }

    /**
     * Define a many-to-many relationship with the Test model.
     *
     * @return BelongsToMany
     */
    public function tests(): BelongsToMany
    {
        return $this->belongsToMany(Test::class);
    }

    /**
     * Define a relationship with the Test model for scoring purposes.
     *
     * @return BelongsTo
     */
    public function score(): BelongsTo
    {
        return $this->belongsTo(Test::class, 'score')
            ->as('score')
            ->withPivot('value');
    }
}
