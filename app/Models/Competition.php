<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Competition extends Model
{
    use HasFactory;

    // Les colonnes modifiables
    protected $fillable = ['name', 'description', 'registration_start_date', 'registration_end_date', 'visual', 'report'];

    public function challenges(): HasMany
    {
        return $this->hasMany(Challenge::class, 'id');
    }

  /**
   * Relation avec les équipes (Team).
   */
  public function teams(): HasMany
  {
    return $this->hasMany(Team::class, 'id_competition'); // Clé étrangère explicite
  }
}

