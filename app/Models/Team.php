<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'competition_id', 'country_code'];

    // Relation inverse avec Competition
    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    // Relation avec les problèmes (résultats)
    public function problems()
    {
        return $this->hasMany(Problem::class);
    }

    // Relation avec les participants
    public function participants()
    {
        return $this->hasMany(Participant::class);
    }

    // Calculer le nombre total de problèmes résolus
    public function getSolvedProblemsCountAttribute()
    {
        return $this->problems()->where('solved', true)->count();
    }

    // Calculer les points de l'équipe
    public function getPointsAttribute()
    {
        return $this->problems()->sum('score');
    }
}
