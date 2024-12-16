<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
  use HasFactory;

  protected $table = 'teams';

  protected $fillable = [
      'nom',
      'description',
      'visual',
      'creation_date',
      'id_competition',
      'id_coach',
  ];

  protected $dates = ['date_creation', 'created_at', 'updated_at'];

  /**
   * The members of the team (including the coach).
   */
    // Définir la relation many-to-many avec User
    public function users()
    {
        return $this->belongsToMany(User::class, 'compose', 'id_team', 'id_user');
    }

  /**
   * The coach of the team.
   */
  public function coach(): BelongsTo
  {
    return $this->belongsTo(User::class, 'id_coach');
  }

  /**
   * The competition this team is part of.
   */
  public function competition(): BelongsTo
  {
    return $this->belongsTo(Competition::class, 'id_competition');
  }

  /**
   * The submissions made by the team.
   */
  public function submissions(): HasMany
  {
    return $this->hasMany(Submission::class, 'team_id');
  }

  public function uploadVisual($file)
  {
    if ($this->visual) {
      Storage::delete($this->visual);
    }

    // Store the new file and return its path
    return $file->store('visuals', 'public');
  }

  /**
   * Delete the associated visuel file when the team is deleted.
   */
  protected static function boot(): void
  {
    parent::boot();

    static::deleting(function ($equipe) {
      if ($equipe->visuel) {
        Storage::delete($equipe->visuel);
      }
    });
  }

  /**
   * Check if a team has reached its member limit.
   *
   * @return bool
   */
  public function isFull(): bool
  {
    return $this->members()->count() >= 4;
  }
}
