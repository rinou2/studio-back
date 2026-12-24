<?php

namespace App\Controller;

use App\Entity\Picture;
use App\Repository\PictureRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;

class PictureController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private PictureRepository $repository,
        private SerializerInterface $serializer
    ) {
    }

    #[Route('/picture', name: 'picture_new', methods: 'POST')]
    public function new(Request $request): JsonResponse
    {
        $picture = $this->serializer->deserialize($request->getContent(), Picture::class, 'json');

        $this->manager->persist($picture);
        $this->manager->flush();

        $responseData = $this->serializer->serialize($picture, 'json');

        return new JsonResponse($responseData, Response::HTTP_CREATED, [], true);
    }

    #[Route('/picture/{id}', name: 'picture_show', methods: 'GET')]
    public function show(int $id): JsonResponse
    {
        $picture = $this->repository->find($id);
        if (!$picture) {
            throw $this->createNotFoundException("Aucune photo pour l'id {$id}");
        }

        $responseData = $this->serializer->serialize($picture, 'json');

        return new JsonResponse($responseData, Response::HTTP_OK, [], true);
    }

    #[Route('/picture/{id}', name: 'picture_edit', methods: 'PUT')]
    public function edit(int $id, Request $request): JsonResponse
    {
        $picture = $this->repository->find($id);
        if (!$picture) {
            throw $this->createNotFoundException("Aucune photo pour l'id {$id}");
        }

        $this->serializer->deserialize($request->getContent(), Picture::class, 'json', [AbstractNormalizer::OBJECT_TO_POPULATE => $picture]);

        $this->manager->flush();

        $responseData = $this->serializer->serialize($picture, 'json');

        return new JsonResponse($responseData, Response::HTTP_OK, [], true);
    }

    #[Route('/picture/{id}', name: 'picture_delete', methods: 'DELETE')]
    public function delete(int $id): JsonResponse
    {
        $picture = $this->repository->find($id);
        if (!$picture) {
            throw $this->createNotFoundException("Aucune photo pour l'id {$id}");
        }

        $this->manager->remove($picture);
        $this->manager->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}