<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Problem extends Model
{
    use HasFactory;

    // Relation avec les soumissions
    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    // Méthode pour vérifier si c'est la première soumission correcte
    public function getFirstSubmissionAttribute()
    {
        // Retourner true si c'est la première soumission correcte pour ce problème
        $firstSolvedSubmission = $this->submissions()->where('solved', true)->orderBy('created_at')->first();

        return $firstSolvedSubmission ? $firstSolvedSubmission->id == $this->id : false;
    }
}

