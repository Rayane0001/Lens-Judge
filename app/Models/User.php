<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /*
     * Les attributs assignables en masse.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // Ajouter le champ role
    ];

    /*
     * Les attributs masqués pour les tableaux JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*
     * Les types des colonnes pour la conversion automatique.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relation many-to-many avec Team.
     */
    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'compose', 'id_user', 'id_team');
    }

    /**
     * Relation avec les messages.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'id_user');
    }

    /**
     * Vérifie si l'utilisateur est un coach.
     */
    public function isCoach(): bool
    {
        return $this->role === 'coach';
    }

    /**
     * Vérifie si l'utilisateur est un participant.
     */
    public function isContestant(): bool
    {
        return $this->role === 'contestant';
    }

    /**
     * Vérifie si l'utilisateur est un administrateur.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Vérifie si l'utilisateur est un spectateur.
     */
    public function isSpectator(): bool
    {
        return $this->role === 'spectator';
    }
}
