<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * The DiscussionThread model represents a discussion thread entity.
 * It includes attributes such as name, title, and creation date.
 *
 * Relationships:
 * - Belongs to a competition.
 * - Has many messages associated with it.
 */
class DiscussionThread extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'title',
        'date_creation',
    ];

    protected $casts = [
        'name' => 'string',
        'title' => 'string',
        'date_creation' => 'datetime',

    ];

    /**
     * Define an inverse one-to-many relationship with the Competition model.
     *
     * @return BelongsTo
     */
    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class);
    }

    /**
     * Define a one-to-many relationship with the Message model.
     *
     * @return HasMany
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'id_thread', 'id');
    }
}
