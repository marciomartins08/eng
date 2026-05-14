<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    // Criar Géneros
    $acao = \App\Models\Genre::create(['name' => 'Ação']);
    $scifi = \App\Models\Genre::create(['name' => 'Ficção Científica']);

    // Criar Filmes
    \App\Models\Movie::create([
        'tmdb_id' => 27205,
        'title' => 'Inception',
        'description' => 'Um ladrão que rouba segredos através da tecnologia de partilha de sonhos.',
        'vote_average' => 8.8,
        'genre_id' => $scifi->id,
    ]);
}
}
