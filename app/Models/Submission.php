<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Submission extends Model
{
  use HasFactory;

  protected $fillable = [
      'name',
      'description',
      'date',
      'solution',
      'is_correct',
      'id_test',
      'id_team',
  ];

  // Définir la relation avec l'équipe
  public function team(): BelongsTo
  {
    return $this->belongsTo(Team::class, 'id_team');
  }

  // Définir la relation avec le test
  public function test(): BelongsTo
  {
    return $this->belongsTo(Test::class, 'id_test');
  }

  public function challenge(): BelongsTo
  {
    return $this->belongsTo(Challenge::class);
  }
}
