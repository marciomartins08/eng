<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;
use App\Models\Genre;
use App\Models\Movie;

class FavoriteController extends Controller
{
    /**
     * Obter filmes favoritos do utilizador
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $favorites = $user->favoriteMovies()->with('genre')->paginate(15);

        return response()->json($favorites);
    }

    /**
     * Adicionar filme aos favoritos (ID local ou dados TMDB para sincronizar a tabela movies)
     */
    public function store(Request $request)
    {
        $user = $request->user();

        $movieId = null;

        if ($request->filled('tmdb_id')) {
            $data = $request->validate([
                'tmdb_id' => 'required|integer',
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'poster_path' => 'nullable|string|max:2048',
                'vote_average' => 'nullable|numeric',
                'genre_id' => 'nullable|exists:genres,id',
            ]);

            $defaultGenre = Genre::query()->orderBy('id')->first();
            if (! $defaultGenre) {
                return response()->json([
                    'message' => 'Sem géneros na base de dados. Execute as migrations e seeders.',
                ], 500);
            }

            $movie = Movie::updateOrCreate(
                ['tmdb_id' => $data['tmdb_id']],
                [
                    'title' => $data['title'],
                    'description' => $data['description'] ?? '',
                    'poster_path' => $data['poster_path'] ?? null,
                    'vote_average' => $data['vote_average'] ?? 0,
                    'genre_id' => $data['genre_id'] ?? $defaultGenre->id,
                ]
            );
            $movieId = $movie->id;
        } else {
            $validated = $request->validate([
                'movie_id' => 'required|exists:movies,id',
            ]);
            $movieId = $validated['movie_id'];
        }

        if ($user->favorites()->where('movie_id', $movieId)->exists()) {
            return response()->json([
                'message' => 'Filme já está nos favoritos',
            ], 409);
        }

        $favorite = Favorite::create([
            'user_id' => $user->id,
            'movie_id' => $movieId,
        ]);

        return response()->json([
            'message' => 'Filme adicionado aos favoritos',
            'favorite' => $favorite->load('movie.genre'),
        ], 201);
    }

    /**
     * Remover filme dos favoritos
     */
    public function destroy(Request $request, $movieId)
    {
        $user = $request->user();

        $movie = Movie::where('id', $movieId)->orWhere('tmdb_id', $movieId)->first();

        if (! $movie) {
            return response()->json([
                'message' => 'Filme não encontrado',
            ], 404);
        }

        $favorite = Favorite::where('user_id', $user->id)
            ->where('movie_id', $movie->id)
            ->first();

        if (! $favorite) {
            return response()->json([
                'message' => 'Favorito não encontrado',
            ], 404);
        }

        $favorite->delete();

        return response()->json([
            'message' => 'Filme removido dos favoritos',
        ]);
    }

    /**
     * Verificar se um filme é favorito
     */
    public function isFavorite(Request $request, $movieId)
    {
        $user = $request->user();

        $movie = Movie::where('id', $movieId)->orWhere('tmdb_id', $movieId)->first();

        if (! $movie) {
            return response()->json([
                'is_favorite' => false,
            ]);
        }

        $isFavorite = $user->favorites()->where('movie_id', $movie->id)->exists();

        return response()->json([
            'is_favorite' => $isFavorite,
        ]);
    }
}
