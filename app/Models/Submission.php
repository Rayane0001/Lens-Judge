<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * The Submission model represents a submission entity.
 * It includes attributes such as name, description, date, solution, correctness, test ID, and team ID.
 *
 * Relationships:
 * - Belongs to a team.
 * - Belongs to a test.
 * - Belongs to a challenge.
 */
class Submission extends Model
{
    use HasFactory;

    // Define the fillable attributes for mass assignment
    protected $fillable = [
        'name',
        'description',
        'date',
        'solution',
        'is_correct',
        'id_test',
        'id_team',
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
     * Define an inverse one-to-many relationship with the Test model.
     *
     * @return BelongsTo
     */
    public function test(): BelongsTo
    {
        return $this->belongsTo(Test::class, 'id_test');
    }

    /**
     * Define an inverse one-to-many relationship with the Challenge model.
     *
     * @return BelongsTo
     */
    public function challenge(): BelongsTo
    {
        return $this->belongsTo(Challenge::class);
    }
}
