<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
  use HasFactory;

  protected $table = 'teams';

  protected $fillable = [
      'name',
      'description',
      'visuel',
      'creation_date',
      'id_competition',
      'id_coach',
  ];

  protected $dates = [ 'creation_date' ];

  public function members(): HasMany
  {
      return $this->hasMany(User::class, 'id_team');
  }

  public function coach(): BelongsTo
  {
    return $this->belongsTo(User::class, 'id_coach'); // Spécifiez explicitement la clé étrangère
  }

  public function submissions(): HasMany
  {
    return $this->hasMany(Submission::class, 'id_team');
  }

  // Définir la relation inverse avec la compétition
  public function competition(): BelongsTo
  {
    return $this->belongsTo(Competition::class, 'id_competition');
  }

  /**
   * Relation avec les scores (Score).
   */
  public function scores(): HasMany
  {
    return $this->hasMany(Score::class, 'id_team'); // Clé étrangère explicite
  }

  // Définir la relation avec les problèmes
  public function challenges(): HasMany
  {
    return $this->hasMany(Challenge::class); // Relation un-à-plusieurs avec les challenges
  }

  public function problems(): HasMany
  {
    return $this->hasMany(Problem::class);
  }
}
