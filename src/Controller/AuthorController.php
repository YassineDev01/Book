<?php

namespace App\Controller;

use App\Repository\AuthorRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

final class AuthorController extends AbstractController
{
    #[Route('/api/author', name: 'app_author', methods:['GET'])]
public function getAuthorList(AuthorRepository $authorRepository): JsonResponse
{
    return $this->json(
        $authorRepository->findAll(),
        Response::HTTP_OK,
        [],
        ['groups' => ['getAuthors','getBooks']]
    );
}

#[Route('/api/author/{id}', name: 'detailauthor', methods:['GET'])]
public function getDetailAuthor(int $id, AuthorRepository $authorRepository): JsonResponse
{
    $author = $authorRepository->find($id);

    if (!$author) {
        return $this->json(['error' => 'Author not found'], Response::HTTP_NOT_FOUND);
    }

    return $this->json(
        $author,
        Response::HTTP_OK,
        [],
        ['groups' => ['getAuthors','getBooks']]

    );
}
    }

