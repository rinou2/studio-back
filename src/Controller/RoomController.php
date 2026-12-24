<?php

namespace App\Controller;

use App\Entity\Room;
use App\Repository\RoomRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;
class RoomController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private RoomRepository $repository,
        private SerializerInterface $serializer
    ) {
    }

    #[Route('/room', name: 'room_new', methods: 'POST')]
    public function new(Request $request): JsonResponse
    {
        $room = $this->serializer->deserialize($request->getContent(), Room::class, 'json');

        $this->manager->persist($room);
        $this->manager->flush();

        $responseData = $this->serializer->serialize($room, 'json', ['groups' => 'room:read']);

        return new JsonResponse($responseData, Response::HTTP_CREATED, [], true);
    }

    #[Route('/room/{id}', name: 'room_show', methods: 'GET')]
    public function show(int $id): JsonResponse
    {   
        $room = $this->repository->find($id);
        if (!$room) {
            throw $this->createNotFoundException("Aucune salle pour l'id {$id}");
        }   

        $responseData = $this->serializer->serialize($room, 'json', ['groups' => 'room:read']);

        return new JsonResponse($responseData, Response::HTTP_OK, [], true);
    }

    #[Route('/room/{id}', name: 'room_edit', methods: 'PUT')]
    public function edit(int $id, Request $request): JsonResponse
    {
        $room = $this->repository->find($id);
        if (!$room) {
            throw $this->createNotFoundException("Aucune salle pour l'id {$id}");
        }

        $this->serializer->deserialize($request->getContent(), Room::class, 'json', [AbstractNormalizer::OBJECT_TO_POPULATE => $room]);

        $this->manager->flush();

        $responseData = $this->serializer->serialize($room, 'json', ['groups' => 'room:read']);

        return new JsonResponse($responseData, Response::HTTP_OK, [], true);
    }

    #[Route('/room/{id}', name: 'room_delete', methods: 'DELETE')]
    public function delete(int $id): Response
    {
        $room = $this->repository->find($id);
        if (!$room) {
            throw $this->createNotFoundException("Aucune salle pour l'id {$id}");
        }

        $this->manager->remove($room);
        $this->manager->flush();

        return $this->json(null);
    }
}