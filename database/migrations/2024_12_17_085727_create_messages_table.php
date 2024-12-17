<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up(): void
  {
    Schema::create('messages', function (Blueprint $table) {
      $table->unsignedBigInteger('id_user');
      $table->unsignedBigInteger('id_thread');
      $table->text('content');
      $table->date('date');
      $table->primary(['id_user', 'id_thread']);

      // Foreign keys
      $table->foreign('id_user')->references('id')->on('users')->onDelete('cascade');
      $table->foreign('id_thread')->references('id')->on('discussion_threads')->onDelete('cascade');
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down(): void
  {
    Schema::dropIfExists('messages');
  }
};
