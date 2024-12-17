<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
     * Relation avec le modèle User.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    /**
     * Relation avec le modèle DiscussionThread.
     */
    public function thread(): BelongsTo
    {
        return $this->belongsTo(DiscussionThread::class, 'id_thread');
    }
}
