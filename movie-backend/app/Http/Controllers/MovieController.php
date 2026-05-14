<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Genre;

class MovieController extends Controller
{
    /**
     * Listar todos os filmes com filtros
     */
    public function index(Request $request)
    {
        $query = Movie::with('genre');

        // Filtro por género
        if ($request->filled('genre_id')) {
            $query->where('genre_id', $request->genre_id);
        }

        // Busca por título
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        // Ordenação
        if ($request->filled('sort')) {
            $sort = $request->sort;
            if ($sort === 'rating') {
                $query->orderBy('vote_average', 'desc');
            } elseif ($sort === 'recent') {
                $query->orderBy('created_at', 'desc');
            }
        }

        // Paginação
        $perPage = $request->get('per_page', 15);
        $movies = $query->paginate($perPage);

        return response()->json($movies);
    }

    /**
     * Obter detalhe de um filme
     */
    public function show($id)
    {
        $movie = Movie::with('genre')->find($id);

        if (!$movie) {
            return response()->json([
                'message' => 'Filme não encontrado'
            ], 404);
        }

        return response()->json($movie);
    }

    /**
     * Criar novo filme
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'poster_path' => 'nullable|string',
            'vote_average' => 'required|numeric|min:0|max:10',
            'genre_id' => 'required|exists:genres,id'
        ]);

        $movie = Movie::create($validated);

        return response()->json([
            'message' => 'Filme criado com sucesso',
            'movie' => $movie->load('genre')
        ], 201);
    }

    /**
     * Atualizar filme
     */
    public function update(Request $request, $id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'message' => 'Filme não encontrado'
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'poster_path' => 'nullable|string',
            'vote_average' => 'sometimes|numeric|min:0|max:10',
            'genre_id' => 'sometimes|exists:genres,id'
        ]);

        $movie->update($validated);

        return response()->json([
            'message' => 'Filme atualizado com sucesso',
            'movie' => $movie->load('genre')
        ]);
    }

    /**
     * Eliminar filme
     */
    public function destroy($id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'message' => 'Filme não encontrado'
            ], 404);
        }

        $movie->delete();

        return response()->json([
            'message' => 'Filme eliminado com sucesso'
        ]);
    }

    /**
     * Listar géneros
     */
    public function genres()
    {
        $genres = Genre::all();
        return response()->json($genres);
    }
}