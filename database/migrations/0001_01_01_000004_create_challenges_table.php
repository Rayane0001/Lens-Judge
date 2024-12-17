<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('challenges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('competition_id'); // Clé étrangère vers competitions
            $table->string('title'); // Titre du challenge
            $table->text('description'); // Description du challenge
            $table->string('pdf_link'); // Lien vers le fichier PDF du challenge
            $table->char('letter', 1); // Lettre associée au challenge (A, B, C, etc.)
            $table->string('name'); // Nom du problème
            $table->string('difficulty_level'); // Niveau de difficulté
            $table->integer('timelimit')->nullable(); // Limite de temps
            $table->integer('memlimit')->nullable(); // Limite de mémoire
            $table->integer('outputlimit')->nullable(); // Limite de sortie
            $table->boolean('special_run')->default(false); // Indicateur de contrainte spéciale
            $table->timestamps(); // Dates de création et de mise à jour

            // Définir la clé étrangère
            $table->foreign('competition_id')->references('id')->on('competitions')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('challenges');
    }
};
