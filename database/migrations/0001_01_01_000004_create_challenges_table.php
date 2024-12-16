<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('challenges', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('difficulty_level');
            $table->text('description'); // Description du challenge
            $table->string('statement'); // Lien vers le fichier PDF du challenge
            $table->foreignId('id_competition')->constrained('competitions')->onDelete('cascade');
            $table->timestamps(); // Dates de création et de mise à jour
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('challenges');
    }
};
