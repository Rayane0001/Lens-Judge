<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiscussionThread extends Model
{
    use HasFactory;

    // Define the attributes that are mass assignable
    protected $fillable = [
        'name',
        'title',
        'date_creation',
    ];

    // Casts the attributes to their respective data types
    protected $casts = [
        'name' => 'string',
        'title' => 'string',
        'date_creation' => 'datetime',

    ];

    /**
     * Define the relationship between a Challenge and its Competition.
     * Chaque challenge appartient à une compétition.
     */
    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class);
    }

    /**
     * Relation vers le modèle Message (un fil de discussion peut avoir plusieurs messages).
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'id_thread');
    }
}
