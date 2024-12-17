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
   * Relation vers le modèle User (un message appartient à un utilisateur).
   */
  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class, 'id_user');
  }

  /**
   * Relation vers le modèle DiscussionThread (un message appartient à un fil de discussion).
   */
  public function discussionThread(): BelongsTo
  {
    return $this->belongsTo(DiscussionThread::class, 'id_thread');
  }
}
