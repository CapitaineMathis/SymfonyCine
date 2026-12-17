<?php

namespace App\Controller;

use App\Service\TmdbApiService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MovieController extends AbstractController
{
    #[Route('/movies', name: 'app_movie_index', methods: ['GET'])]
    public function index(TmdbApiService $tmdb): Response
    {
        return $this->render('movie/index.html.twig', [
            'movies' => $tmdb->discover(),
            'pageTitle' => 'Films populaires',
        ]);
    }

    #[Route('/movies/{id}', name: 'app_movie_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id, TmdbApiService $tmdb): Response
    {
        return $this->render('movie/show.html.twig', [
            'movie' => $tmdb->getById($id),
        ]);
    }

    #[Route('/search', name: 'app_movie_search', methods: ['GET'])]
    public function search(Request $request, TmdbApiService $tmdb): Response
    {
        $query = trim((string) $request->query->get('q', ''));

        if ('' === $query) {
            return $this->redirectToRoute('app_movie_index');
        }

        return $this->render('movie/index.html.twig', [
            'movies' => $tmdb->search($query),
            'pageTitle' => 'Résultats pour « ' . $query . ' »',
            'searchQuery' => $query,
        ]);
    }

    // ---------------------------------------------------------------
    // Stubs CRUD à compléter (persistence + formulaires) plus tard.
    // ---------------------------------------------------------------

    #[Route('/movie/new', name: 'app_movie_new', methods: ['GET', 'POST'])]
    public function new(): JsonResponse
    {
        return $this->json([
            'message' => 'ajouter un film',
        ]);
    }

    #[Route('/movie/{id}/edit', name: 'app_movie_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(int $id): JsonResponse
    {
        return $this->json([
            'message' => 'modifier un film',
            'id' => $id,
        ]);
    }

    #[Route('/movie/{id}', name: 'app_movie_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(int $id): JsonResponse
    {
        return $this->json([
            'message' => 'supprimer un film',
            'id' => $id,
        ]);
    }
}
