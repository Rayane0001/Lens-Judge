<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * The Score model represents a score entity.
 * It includes attributes such as team ID, challenge ID, and value.
 *
 * Relationships:
 * - Belongs to a team.
 * - Belongs to a challenge.
 */
class Score extends Model
{
    use HasFactory;

    // Define the fillable attributes for mass assignment
    protected $fillable = [
        'id_team',
        'id_challenge',
        'value',
    ];

    // Define the attribute casting
    protected $casts = [
        'id_team' => 'integer',
        'id_challenge' => 'integer',
        'value' => 'integer',
    ];

    /**
     * Define an inverse one-to-many relationship with the Team model.
     *
     * @return BelongsTo
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'id_team');
    }

    /**
     * Define an inverse one-to-many relationship with the Challenge model.
     *
     * @return BelongsTo
     */
    public function challenge(): BelongsTo
    {
        return $this->belongsTo(Challenge::class, 'id_challenge');
    }
}
