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
        Schema::create('movies', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->text('description');
    $table->string('poster_path')->nullable();
    $table->decimal('vote_average', 3, 1); // Nome igual ao que o teu Angular já espera
    $table->foreignId('genre_id')->constrained('genres'); // Chave estrangeira obrigatória
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
