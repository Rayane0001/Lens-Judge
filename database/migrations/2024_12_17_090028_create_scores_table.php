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
        Schema::create('scores', function (Blueprint $table) {

            $table->unsignedBigInteger('id_challenge');
            $table->unsignedBigInteger('id_team');
            $table->integer('value');
            $table->foreign('id_challenge')->references('id')->on('challenges')->cascadeOnDelete();
            $table->foreign('id_team')->references('id')->on('teams')->cascadeOnDelete();

            $table->timestamps();

            $table->primary(['id_challenge', 'id_team']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('score');
    }
};
