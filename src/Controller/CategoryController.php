<?php

namespace App\Controller;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;

class CategoryController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private CategoryRepository $repository,
        private SerializerInterface $serializer
    ) {
    }

    #[Route('/category', name: 'category_new', methods: 'POST')]
public function new(Request $request): JsonResponse
{
    $category = $this->serializer->deserialize($request->getContent(), Category::class, 'json');

    $this->manager->persist($category);
    $this->manager->flush();

    $responseData = $this->serializer->serialize($category, 'json', ['groups' => 'category:read']);

    return new JsonResponse($responseData, Response::HTTP_CREATED, [], true);
}

    #[Route('/category/{id}', name: 'category_show', methods: 'GET')]
    public function show(int $id): JsonResponse
    {
        $category = $this->repository->find($id);
        if (!$category) {
            throw $this->createNotFoundException("Aucune catégorie pour l'id {$id}");
        }

        $responseData = $this->serializer->serialize($category, 'json', ['groups' => 'category:read']);

        return new JsonResponse($responseData, Response::HTTP_OK, [], true);
    }

    #[Route('/category/{id}', name: 'category_edit', methods: 'PUT')]
    public function edit(int $id, Request $request): JsonResponse
    {
        $category = $this->repository->find($id);
        if (!$category) {
            throw $this->createNotFoundException("Aucune catégorie pour l'id {$id}");
        }

        $category = $this->serializer->deserialize($request->getContent(), Category::class, 'json', [AbstractNormalizer::OBJECT_TO_POPULATE => $category]);

        $this->manager->flush();

        $responseData = $this->serializer->serialize($category, 'json', ['groups' => 'category:read']);

        return new JsonResponse($responseData, Response::HTTP_OK, [], true);
    }

    // Supprimer
    #[Route('/category/{id}', name: 'category_delete', methods: 'DELETE')]
    public function delete(int $id): JsonResponse
    {
        $category = $this->repository->find($id);
        if (!$category) {
            throw $this->createNotFoundException("Aucune catégorie pour l'id {$id}");
        }

        $this->manager->remove($category);
        $this->manager->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}