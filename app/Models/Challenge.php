<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Challenge extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'difficulty_level', 'statement', 'description', 'id_competition'];

    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }

    public function tests()
    {
        return $this->belongsToMany(Test::class);
    }
}
