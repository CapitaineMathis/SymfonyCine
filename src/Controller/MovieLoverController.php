<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class MovieLoverController extends AbstractController
{
    #[Route('/movielovers', name: 'app_movie_lover_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return $this->json([
            'message' => 'liste des MovieLovers'
        ]);
    }

    #[Route('/movielover/{id}', name: 'app_movie_lover_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        return $this->json([
            'message' => 'detail du MovieLover',
            'id' => $id
        ]);
    }

    #[Route('/movielover/new', name: 'app_movie_lover_new', methods: ['GET', 'POST'])]
    public function new(): JsonResponse
    {
        return $this->json([
            'message' => 'ajouter un MovieLover'
        ]);
    }

    #[Route('/movielover/{id}/edit', name: 'app_movie_lover_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(int $id): JsonResponse
    {
        return $this->json([
            'message' => 'modifier un MovieLover',
            'id' => $id
        ]);
    }

    #[Route('/movielover/{id}', name: 'app_movie_lover_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(int $id): JsonResponse
    {
        return $this->json([
            'message' => 'supprimer un MovieLover',
            'id' => $id
        ]);
    }
}
