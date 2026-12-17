<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class RatingController extends AbstractController
{
    #[Route('/ratings', name: 'app_rating_index', methods: ['GET'])]
    public function index(): JsonResponse
    {
        return $this->json([
            'message' => 'liste des notes'
        ]);
    }

    #[Route('/rating/{id}', name: 'app_rating_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id): JsonResponse
    {
        return $this->json([
            'message' => 'detail de la note',
            'id' => $id
        ]);
    }

    #[Route('/rating/new', name: 'app_rating_new', methods: ['GET', 'POST'])]
    public function new(): JsonResponse
    {
        return $this->json([
            'message' => 'ajouter une nouvelle note'
        ]);
    }

    #[Route('/rating/{id}/edit', name: 'app_rating_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(int $id): JsonResponse
    {
        return $this->json([
            'message' => 'modifier une note',
            'id' => $id
        ]);
    }

    #[Route('/rating/{id}', name: 'app_rating_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(int $id): JsonResponse
    {
        return $this->json([
            'message' => 'supprimer une note',
            'id' => $id
        ]);
    }
}
