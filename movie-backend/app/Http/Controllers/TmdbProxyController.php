<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class TmdbProxyController extends Controller
{
    /**
     * Proxy de leitura para a API v3 do TMDB (evita CORS no browser).
     * Respostas bem-sucedidas são mantidas em cache por 30 minutos.
     */
    public function proxy(Request $request, string $path): \Illuminate\Http\Response
    {
        $path = trim($path, '/');
        if ($path === '') {
            return response()->json(['message' => 'Caminho TMDB inválido'], 400);
        }

        $query = $request->query();
        if (empty($query['api_key'])) {
            $key = config('services.tmdb.api_key');
            if ($key) {
                $query['api_key'] = $key;
            }
        }

        // Build cache key from path + public params (exclude api_key for security)
        $cacheParams = $query;
        unset($cacheParams['api_key']);
        ksort($cacheParams);
        $cacheKey = 'tmdb_proxy_' . md5($path . serialize($cacheParams));

        $body = Cache::remember($cacheKey, now()->addMinutes(30), function () use ($path, $query) {
            $response = Http::timeout(30)->get("https://api.themoviedb.org/3/{$path}", $query);
            if (!$response->successful()) {
                // Return null to prevent caching failures
                return null;
            }
            return $response->body();
        });

        if ($body === null) {
            // Cache miss due to a previous failure — make a fresh request to return the real error
            $response = Http::timeout(30)->get("https://api.themoviedb.org/3/{$path}", $query);
            return response($response->body(), $response->status())
                ->header('Content-Type', 'application/json; charset=utf-8');
        }

        return response($body, 200)
            ->header('Content-Type', 'application/json; charset=utf-8')
            ->header('X-Cache', 'HIT');
    }
}
