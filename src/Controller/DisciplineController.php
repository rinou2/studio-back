<?php

namespace App\Controller;

use App\Entity\Discipline;
use App\Repository\CategoryRepository;
use App\Repository\DisciplineRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;

class DisciplineController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private DisciplineRepository $repository,
        private CategoryRepository $categoryRepository,
        private SerializerInterface $serializer
    ) {
    }

    #[Route('/discipline', name: 'discipline_new', methods: 'POST')]
    public function new(Request $request): JsonResponse
    {
        $discipline = $this->serializer->deserialize($request->getContent(), Discipline::class, 'json');

        // On cherche la catégorie envoyée dans Postman
        $data = $request->toArray();
        $category = $this->categoryRepository->find($data['categoryId'] ?? 0);
        if (!$category) {
            throw $this->createNotFoundException('Catégorie introuvable');
        }
        $discipline->setCategory($category);

        $this->manager->persist($discipline);
        $this->manager->flush();

        $responseData = $this->serializer->serialize($discipline, 'json', ['groups' => 'discipline:read']);

        return new JsonResponse($responseData, Response::HTTP_CREATED, [], true);
    }

    #[Route('/discipline/{id}', name: 'discipline_show', methods: 'GET')]
    public function show(int $id): JsonResponse
    {
        $discipline = $this->repository->find($id);
        if (!$discipline) {
            throw $this->createNotFoundException("Aucune discipline pour l'id {$id}");
        }

        $responseData = $this->serializer->serialize($discipline, 'json', ['groups' => 'discipline:read']);

        return new JsonResponse($responseData, Response::HTTP_OK, [], true);
    }

    #[Route('/discipline/{id}', name: 'discipline_edit', methods: 'PUT')]
    public function edit(int $id, Request $request): JsonResponse
    {
        $discipline = $this->repository->find($id);
        if (!$discipline) {
            throw $this->createNotFoundException("Aucune discipline pour l'id {$id}");
        }

        $this->serializer->deserialize($request->getContent(), Discipline::class, 'json', [AbstractNormalizer::OBJECT_TO_POPULATE => $discipline]);

        // On change la catégorie seulement si elle est envoyée
        $data = $request->toArray();
        if (isset($data['categoryId'])) {
            $category = $this->categoryRepository->find($data['categoryId']);
            if (!$category) {
                throw $this->createNotFoundException('Catégorie introuvable');
            }
            $discipline->setCategory($category);
        }

        $this->manager->flush();

        $responseData = $this->serializer->serialize($discipline, 'json', ['groups' => 'discipline:read']);

        return new JsonResponse($responseData, Response::HTTP_OK, [], true);
    }

    #[Route('/discipline/{id}', name: 'discipline_delete', methods: 'DELETE')]
    public function delete(int $id): JsonResponse
    {
        $discipline = $this->repository->find($id);
        if (!$discipline) {
            throw $this->createNotFoundException("Aucune discipline pour l'id {$id}");
        }

        $this->manager->remove($discipline);
        $this->manager->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}