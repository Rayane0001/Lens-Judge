<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Score extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_team',
        'id_challenge',
        'value',
        ];

    protected $casts = [
        'id_team' => 'integer',
        'id_challenge' => 'integer',
        'value' => 'integer',
    ];

    /**
     * Relation vers le modèle Team.
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'id_team');
    }

    /**
     * Relation vers le modèle Challenge
     */
    public function challenge(): BelongsTo
    {
        return $this->belongsTo(Challenge::class, 'id_challenge');
    }

}
