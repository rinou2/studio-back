<?php

namespace App\Controller;

use App\Entity\OpeningHour;
use App\Repository\OpeningHourRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;

class OpeningHourController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private OpeningHourRepository $repository,
        private SerializerInterface $serializer
    ) {
    }

    #[Route('/opening-hour', name: 'opening_hour_new', methods: 'POST')]
    public function new(Request $request): JsonResponse
    {
        $openingHour = $this->serializer->deserialize($request->getContent(), OpeningHour::class, 'json');

        $this->manager->persist($openingHour);
        $this->manager->flush();

        $responseData = $this->serializer->serialize($openingHour, 'json', ['datetime_format' => 'H:i']);

        return new JsonResponse($responseData, Response::HTTP_CREATED, [], true);
    }

    #[Route('/opening-hour/{id}', name: 'opening_hour_show', methods: 'GET')]
    public function show(int $id): JsonResponse
    {
        $openingHour = $this->repository->find($id);
        if (!$openingHour) {
            throw $this->createNotFoundException("Aucun horaire pour l'id {$id}");
        }

        $responseData = $this->serializer->serialize($openingHour, 'json', ['datetime_format' => 'H:i']);

        return new JsonResponse($responseData, Response::HTTP_OK, [], true);
    }

    #[Route('/opening-hour/{id}', name: 'opening_hour_edit', methods: 'PUT')]
    public function edit(int $id, Request $request): JsonResponse
    {
        $openingHour = $this->repository->find($id);
        if (!$openingHour) {
            throw $this->createNotFoundException("Aucun horaire pour l'id {$id}");
        }

        $this->serializer->deserialize($request->getContent(), OpeningHour::class, 'json', [AbstractNormalizer::OBJECT_TO_POPULATE => $openingHour]);

        $this->manager->flush();

        $responseData = $this->serializer->serialize($openingHour, 'json', ['datetime_format' => 'H:i']);

        return new JsonResponse($responseData, Response::HTTP_OK, [], true);
    }

    #[Route('/opening-hour/{id}', name: 'opening_hour_delete', methods: 'DELETE')]
    public function delete(int $id): JsonResponse
    {
        $openingHour = $this->repository->find($id);
        if (!$openingHour) {
            throw $this->createNotFoundException("Aucun horaire pour l'id {$id}");
        }

        $this->manager->remove($openingHour);
        $this->manager->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}