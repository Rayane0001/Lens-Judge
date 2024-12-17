<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('challenges', function (Blueprint $table) {
      $table->id(); // Identifiant unique
      $table->string('name'); // Nom du challenge
      $table->string('difficulty_level'); // Niveau de difficulté
      $table->text('description'); // Description détaillée
      $table->string('statement'); // Énoncé ou lien vers un énoncé
      $table->foreignId('id_competition') // Clé étrangère vers 'competitions'
      ->constrained('competitions') // Relation avec la table 'competitions'
      ->onDelete('cascade'); // Suppression en cascade
      $table->timestamps(); // Champs created_at et updated_at
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('challenges');
  }
};
