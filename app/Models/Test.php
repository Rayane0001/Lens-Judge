<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * The Test model represents a test entity.
 * It includes attributes such as name, input link, output link, and challenge ID.
 *
 * Relationships:
 * - Belongs to a challenge.
 */
class Test extends Model
{
    use HasFactory;

    // Define the fillable attributes for mass assignment
    protected $fillable = [
        'name',
        'input_link',
        'output_link',
        'id_challenge',
    ];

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
