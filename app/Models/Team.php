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

    protected $dates = ['creation_date'];

    public function members(): HasMany
    {
        return $this->hasMany(User::class, 'id_team');
    }

    public function coach(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_coach');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class, 'id_team');
    }

    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class, 'id_competition');
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class, 'id_team');
    }

    public function challenges(): HasMany
    {
        return $this->hasMany(Challenge::class);
    }

    /**
     * Calcule le score total d'une équipe.
     */
    public function getTotalScoreAttribute()
    {
        return $this->submissions->sum('solution'); // Remplacez `solution` par la colonne réelle du score.
    }

    /**
     * Compte le nombre de problèmes résolus.
     */
    public function getSolvedProblemsCountAttribute()
    {
        return $this->submissions->where('is_correct', true)->count();
    }
  /**
   * Relation avec les scores (Score).
   */
  public function scores(): HasMany
  {
    return $this->hasMany(Score::class, 'id_team'); // Clé étrangère explicite
  }

    public function getTotalScoreAttribute()
    {
        $score = 0;
        foreach($this->scores as $s){
            $score += $s->value;
        }
        return $score;
    }
}
