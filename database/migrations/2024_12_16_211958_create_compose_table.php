<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('compose', function (Blueprint $table) {
            $table->unsignedBigInteger('id_team');
            $table->unsignedBigInteger('id_user');

            // Définir les clés étrangères sans redondance
            $table->foreign('id_user')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('id_team')->references('id')->on('teams')->cascadeOnDelete();

            $table->timestamps();

            // Ajout d'une clé primaire composite pour éviter les doublons
            $table->primary(['id_user', 'id_team']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compose');
    }
};
