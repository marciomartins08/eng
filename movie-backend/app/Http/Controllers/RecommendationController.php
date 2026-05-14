<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Favorite;

class RecommendationController extends Controller
{
    /**
     * Obter recomendações personalizadas baseadas nos favoritos do utilizador
     */
    public function getRecommendations(Request $request)
    {
        $user = $request->user();
        $limit = $request->get('limit', 10);

        // Obter género favorito do utilizador
        $favoriteGenres = $user->favoriteMovies()
                               ->select('genre_id')
                               ->pluck('genre_id')
                               ->toArray();

        if (empty($favoriteGenres)) {
            // Se não tem favoritos, recomenda filmes populares
            return response()->json([
                'message' => 'Recomendações baseadas em filmes populares',
                'recommendations' => Movie::with('genre')
                                          ->orderBy('vote_average', 'desc')
                                          ->limit($limit)
                                          ->get()
            ]);
        }

        // Recomendações: filmes do mesmo género que não estão nos favoritos
        $recommendations = Movie::with('genre')
                                ->whereIn('genre_id', $favoriteGenres)
                                ->whereNotIn('id', $user->favoriteMovies()->pluck('id')->toArray())
                                ->orderBy('vote_average', 'desc')
                                ->limit($limit)
                                ->get();

        return response()->json([
            'message' => 'Recomendações personalizadas',
            'recommendations' => $recommendations,
            'based_on_genres' => $favoriteGenres
        ]);
    }

    /**
     * Recomendações por género específico
     */
    public function getByGenre(Request $request, $genreId)
    {
        $user = $request->user();
        $limit = $request->get('limit', 10);

        $recommendations = Movie::with('genre')
                                ->where('genre_id', $genreId)
                                ->whereNotIn('id', $user->favoriteMovies()->pluck('id')->toArray())
                                ->orderBy('vote_average', 'desc')
                                ->limit($limit)
                                ->get();

        return response()->json([
            'recommendations' => $recommendations,
            'genre_id' => $genreId
        ]);
    }

    /**
     * Filmes similares baseado em ratings
     */
    public function getSimilar(Request $request, $movieId)
    {
        $user = $request->user();
        $limit = $request->get('limit', 10);

        $movie = Movie::find($movieId);

        if (!$movie) {
            return response()->json([
                'message' => 'Filme não encontrado'
            ], 404);
        }

        // Filmes do mesmo género com rating similar
        $similar = Movie::with('genre')
                       ->where('genre_id', $movie->genre_id)
                       ->where('id', '!=', $movieId)
                       ->whereBetween('vote_average', [
                           $movie->vote_average - 2,
                           $movie->vote_average + 2
                       ])
                       ->orderBy('vote_average', 'desc')
                       ->limit($limit)
                       ->get();

        return response()->json([
            'movie' => $movie->load('genre'),
            'similar' => $similar
        ]);
    }

    /**
     * Trending - Filmes com melhor rating
     */
    public function getTrending(Request $request)
    {
        $limit = $request->get('limit', 10);

        $trending = Movie::with('genre')
                        ->orderBy('vote_average', 'desc')
                        ->limit($limit)
                        ->get();

        return response()->json([
            'trending' => $trending
        ]);
    }
}
