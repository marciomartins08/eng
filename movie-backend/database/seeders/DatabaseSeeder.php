<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Criar géneros
        $genres = [
            ['name' => 'Ação'],
            ['name' => 'Ficção Científica'],
            ['name' => 'Drama'],
            ['name' => 'Comédia'],
            ['name' => 'Terror'],
            ['name' => 'Aventura'],
            ['name' => 'Romance'],
            ['name' => 'Mistério'],
        ];

        foreach ($genres as $genre) {
            Genre::create($genre);
        }

        // Criar utilizador de teste
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        // Criar filmes de exemplo
        $movies = [
            ['title' => 'Inception', 'description' => 'Um ladrão que rouba segredos corporativos através da tecnologia de sonho compartilhado', 'poster_path' => 'inception.jpg', 'vote_average' => 8.8, 'genre_id' => 2],
            ['title' => 'The Dark Knight', 'description' => 'Quando a ameaça conhecida como o Coringa se aproxima, Batman deve aceitar um dos maiores desafios psicológicos', 'poster_path' => 'dark_knight.jpg', 'vote_average' => 9.0, 'genre_id' => 1],
            ['title' => 'Pulp Fiction', 'description' => 'As vidas de dois homens de máfias, uma boxeadora, um gângster e sua esposa são entrelaçadas em quatro histórias de violência e redenção', 'poster_path' => 'pulp_fiction.jpg', 'vote_average' => 8.9, 'genre_id' => 3],
            ['title' => 'Forrest Gump', 'description' => 'A vida é como uma caixa de chocolates - nunca sabes o que vais encontrar. Acompanha a vida de Forrest', 'poster_path' => 'forrest_gump.jpg', 'vote_average' => 8.8, 'genre_id' => 3],
            ['title' => 'The Shining', 'description' => 'Uma família isolada num hotel remoto durante o inverno, onde eventos sinistros e comportamentos psicológicos ganham forma', 'poster_path' => 'shining.jpg', 'vote_average' => 8.4, 'genre_id' => 5],
            ['title' => 'Avatar', 'description' => 'Um paraplégico é enviado para a lua Pandora em uma missão, onde acaba lutando contra a ganância corporativa', 'poster_path' => 'avatar.jpg', 'vote_average' => 7.8, 'genre_id' => 2],
            ['title' => 'Titanic', 'description' => 'Um viajante de terceira classe e uma passageira de primeira classe vivem um romance epopeia a bordo do Titanic', 'poster_path' => 'titanic.jpg', 'vote_average' => 7.8, 'genre_id' => 7],
            ['title' => 'Gladiator', 'description' => 'Um general traído pelas mãos de um imperador ciumento planeja sua vingança como gladiador na arena de Morte', 'poster_path' => 'gladiator.jpg', 'vote_average' => 8.5, 'genre_id' => 1],
        ];

        foreach ($movies as $movie) {
            Movie::create($movie);
        }
    }
}
