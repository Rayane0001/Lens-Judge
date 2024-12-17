<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('creation_date');
            $table->text('description')->nullable();
            $table->string('visuel')->nullable();
            $table->integer('score')->default(0);
            $table->foreignId('id_competition')->constrained('competitions')->onDelete('cascade');
            $table->foreignId('id_coach')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
