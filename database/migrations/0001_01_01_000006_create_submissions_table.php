<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description');
            $table->dateTime('date');
            $table->string('solution');
            $table->boolean('is_correct');
            $table->foreignId('id_test')->constrained('tests')->onDelete('cascade');
            $table->foreignId('id_team')->constrained('teams')->onDelete('cascade');
            $table->timestamps();
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
