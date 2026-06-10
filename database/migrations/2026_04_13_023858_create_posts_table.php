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
    Schema::create('posts', function (Blueprint $table) {
        $table->id();
        $table->string('title'); // Título de la entrada
        $table->string('slug')->unique(); // URL amigable: mi-primer-post
        $table->text('excerpt')->nullable(); // Un resumen corto para la lista principal
        $table->longText('content'); // El cuerpo del blog
        $table->string('category')->default('General'); // Categoría (Programación, Música, etc.)
        $table->string('image')->nullable(); // Por si quieres subir una foto de portada
        $table->timestamps(); // create_at y update_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
