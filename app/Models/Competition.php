<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Competition extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'registration_start_date', 'registration_end_date', 'visual', 'report'];

    public function challenges(): HasMany
    {
        return $this->hasMany(Challenge::class, 'id');
    }

    public function teams(): HasMany
    {
        return $this->hasMany(Team::class, 'id_competition');
    }

    public function threads(): HasMany
    {
        return $this->hasMany(DiscussionThread::class, 'id_competition');
    }

    /**
     * Relation with all submissions via teams.
     */
    public function submissions()
    {
        return $this->hasManyThrough(Submission::class, Team::class, 'id_competition', 'id_team');
    }
}
