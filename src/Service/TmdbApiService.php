<?php

namespace App\Service;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Client pour l'API TMDB (The Movie Database) v3.
 */
class TmdbApiService
{
    private const BASE_URI = 'https://api.themoviedb.org/3';

    /**
     * @param string $apiKey Clé API TMDB (fournie par la variable d'environnement API_TMDB)
     */
    public function __construct(
        private readonly HttpClientInterface $httpClient,
        #[Autowire(env: 'API_TMDB')]
        private readonly string $apiKey,
    ) {
    }

    /**
     * Films populaires (page 1, triés par popularité décroissante).
     *
     * @return list<array<string, mixed>>
     */
    public function discover(): array
    {
        return $this->fetch('/discover/movie', [
            'sort_by' => 'popularity.desc',
            'include_adult' => 'false',
            'include_video' => 'false',
        ])['results'];
    }

    /**
     * Recherche de films par nom.
     *
     * @return list<array<string, mixed>>
     */
    public function search(string $term): array
    {
        return $this->fetch('/search/movie', [
            'query' => $term,
            'include_adult' => 'false',
        ])['results'] ?? [];
    }

    /**
     * Fiche complète d'un film (genres inclus).
     *
     * @return array<string, mixed>
     */
    public function getById(int $id): array
    {
        return $this->fetch('/movie/'.$id);
    }

    /**
     * @return array<string, mixed>
     */
    private function fetch(string $path, array $query = []): array
    {
        $response = $this->httpClient->request('GET', self::BASE_URI.$path, [
            'query' => array_merge([
                'api_key' => $this->apiKey,
                'language' => 'fr-FR',
            ], $query),
            'timeout' => 15,
        ]);

        // Lance une exception si la réponse est une erreur 3xx/4xx/5xx
        // ou si le corps n'est pas du JSON valide.
        return $response->toArray();
    }
}