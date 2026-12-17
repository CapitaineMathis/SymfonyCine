<?php

namespace App\Tests\Controller;

use App\Service\TmdbApiService;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class MovieControllerTest extends WebTestCase
{
    public function testIndexDisplaysPopularMovies(): void
    {
        $client = static::createClient();
        static::getContainer()->set(TmdbApiService::class, $this->mockTmdb());

        $crawler = $client->request('GET', '/movies');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Films populaires');
        $this->assertSelectorTextContains('h2', 'Dune : Deuxième Partie');
        // Chaque film de la liste pointe vers sa fiche détail.
        $this->assertSelectorExists('a[href="/movies/123"]');
        $this->assertStringContainsString('/abc123.jpg', $client->getResponse()->getContent());
    }

    public function testSearchDisplaysResults(): void
    {
        $tmdb = $this->mockTmdb();
        $tmdb->method('search')->willReturn([[
            'id' => 7,
            'title' => 'Alien',
            'poster_path' => '/alien.jpg',
            'release_date' => '1979-05-25',
            'vote_average' => 8.4,
        ]]);

        $client = static::createClient();
        static::getContainer()->set(TmdbApiService::class, $tmdb);

        $crawler = $client->request('GET', '/search', ['q' => 'alien']);

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Résultats pour « alien »');
        $this->assertSelectorTextContains('h2', 'Alien');
        // La requête est pré-remplie dans le formulaire.
        $this->assertSame('alien', $crawler->filter('#movie-search')->attr('value'));
    }

    public function testSearchWithoutQueryRedirectsToIndex(): void
    {
        $client = static::createClient();
        static::getContainer()->set(TmdbApiService::class, $this->mockTmdb());

        $client->request('GET', '/search');

        $this->assertResponseRedirects('/movies');
    }

    public function testShowDisplaysMovieDetail(): void
    {
        $client = static::createClient();
        static::getContainer()->set(TmdbApiService::class, $this->mockTmdb());

        $crawler = $client->request('GET', '/movies/123');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorTextContains('h1', 'Dune : Deuxième Partie');
        $content = $client->getResponse()->getContent();
        $this->assertStringContainsString("venger son père", $content);
        $this->assertStringContainsString('Science-Fiction', $content);
        $this->assertStringContainsString('165 minutes', $content);
        // Budget formaté à la française.
        $this->assertStringContainsString('190 000 000 $', $content);
    }

    private function mockTmdb(): TmdbApiService
    {
        $service = self::createStub(TmdbApiService::class);

        $service->method('discover')->willReturn([[
            'id' => 123,
            'title' => 'Dune : Deuxième Partie',
            'poster_path' => '/abc123.jpg',
            'release_date' => '2024-02-28',
            'vote_average' => 8.5,
        ]]);

        $service->method('getById')->willReturn([
            'id' => 123,
            'title' => 'Dune : Deuxième Partie',
            'original_title' => 'Dune: Part Two',
            'overview' => "Paul Atreides s'allie aux Fremen pour venger son père.",
            'poster_path' => '/abc123.jpg',
            'release_date' => '2024-02-28',
            'runtime' => 165,
            'original_language' => 'en',
            'status' => 'Sorti',
            'vote_average' => 8.5,
            'vote_count' => 3200,
            'budget' => 190000000,
            'revenue' => 714000000,
            'genres' => [
                ['id' => 878, 'name' => 'Science-Fiction'],
                ['id' => 12, 'name' => 'Aventure'],
            ],
        ]);

        return $service;
    }
}