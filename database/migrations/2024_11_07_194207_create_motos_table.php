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
    Schema::create('motos', function (Blueprint $table) {
      $table->id();
      $table->foreignId('user_id')->constrained('users');
      $table->string('marca', 100);
      $table->string('modelo', 100);
      $table->decimal('precio', 8, 2)->default(0);
      $table->text('descripcion');
      $table->string('banner_image', 210)->nullable();
      $table->enum('status', ['0', '1', '2', '3', '4']);
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('motos');
  }
};
