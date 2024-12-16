<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Submission extends Model
{

    protected $fillable = ['team_id', 'problem_number', 'tries', 'time'];

    // Définir la relation avec l'équipe
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    // Définir la relation avec le challenge
    public function challenge(): BelongsTo
    {
        return $this->belongsTo(Challenge::class);
    }
}
