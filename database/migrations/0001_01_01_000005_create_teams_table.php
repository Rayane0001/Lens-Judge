<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nom de l'équipe
            $table->date('creation_date');
            $table->text('description')->nullable(); // Description optionnelle
            $table->string('visual')->nullable(); // Logo ou image de l'équipe
            $table->foreignId('id_competition')->constrained('competitions')->onDelete('cascade'); // Compétition associée
            $table->foreignId('id_coach')->constrained('users')->onDelete('cascade'); // Coach (utilisateur)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
