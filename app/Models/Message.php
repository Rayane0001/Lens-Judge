<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * The Message model represents a message entity within a discussion thread.
 * It includes attributes such as user ID, thread ID, content, and date.
 *
 * Relationships:
 * - Belongs to a user.
 * - Belongs to a discussion thread.
 *
 * The model uses a composite primary key consisting of user ID and thread ID.
 * Timestamps are disabled for this model.
 */
class Message extends Model
{
    use HasFactory;

    public $timestamps = false;
    protected $primaryKey = ['id_user', 'id_thread'];
    public $incrementing = false;
    protected $keyType = 'int';

    protected $fillable = [
        'id_user',
        'id_thread',
        'content',
        'date',
    ];

    /**
     * Get the user that owns the message.
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    /**
     * Define an inverse one-to-many relationship with the DiscussionThread model.
     *
     * @return BelongsTo
     */
    public function thread(): BelongsTo
    {
        return $this->belongsTo(DiscussionThread::class, 'id_thread');
    }
}
