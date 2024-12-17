<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
// Migration pour ajouter competition_id à la table challenges
    public function up(): void
    {
        Schema::table('challenges', function (Blueprint $table) {
            // Vérification de l'existence de la colonne avant de l'ajouter
            if (!Schema::hasColumn('challenges', 'competition_id')) {
                $table->unsignedBigInteger('competition_id')->nullable(); // Ajouter la colonne
                $table->foreign('competition_id')->references('id')->on('competitions'); // Ajouter la clé étrangère
            }
        });
    }

    public function down(): void
    {
        Schema::table('challenges', function (Blueprint $table) {
            // Vérification de l'existence de la colonne avant de la supprimer
            if (Schema::hasColumn('challenges', 'competition_id')) {
                $table->dropForeign(['competition_id']); // Supprimer la clé étrangère
                $table->dropColumn('competition_id'); // Supprimer la colonne
            }
        });
    }
};
