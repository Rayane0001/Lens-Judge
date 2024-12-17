<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    // Définir la relation inverse avec la compétition
    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    // Définir la relation avec les problèmes
    public function challenges()
    {
        return $this->hasMany(Challenge::class); // Relation un-à-plusieurs avec les challenges
    }

    public function problems()
    {
        return $this->hasMany(Problem::class);
    }
}
