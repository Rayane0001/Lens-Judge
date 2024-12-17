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

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for JSON arrays.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Many-to-Many relationship with Team.
     */
    public function teams(): BelongsToMany
    {
        return $this->belongsToMany(Team::class, 'compose', 'id_user', 'id_team');
    }

    /**
     * One-to-Many relationship with Messages.
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'id_user');
    }

    /**
     * Check if the user is a coach.
     */
    public function isCoach(): bool
    {
        return $this->role === 'coach';
    }

    /**
     * Check if the user is a contestant.
     */
    public function isContestant(): bool
    {
        return $this->role === 'contestant';
    }

    /**
     * Check if the user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if the user is a spectator.
     */
    public function isSpectator(): bool
    {
        return $this->role === 'spectator';
    }
}
