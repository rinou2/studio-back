<?php

namespace App\Controller;

use App\Entity\Room;
use App\Repository\RoomRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class RoomController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private RoomRepository $repository
    ) {
    }

    #[Route('/room', name: 'room_new', methods: 'POST')]
    public function new(): Response
    {
        $room = new Room();
        $room->setName('Salle Soleil');
        $room->setCapacity(12);

        $this->manager->persist($room);
        $this->manager->flush();

        return $this->json(
            ['message' => "Salle créée avec l'id {$room->getId()}"]
        );
    }

    #[Route('/room/{id}', name: 'room_show', methods: 'GET')]
    public function show(int $id): Response
    {
        $room = $this->repository->find($id);
        if (!$room) {
            throw $this->createNotFoundException("Aucune salle pour l'id {$id}");
        }

        return $this->json(
            ['message' => "Salle trouvée : {$room->getName()} ({$room->getCapacity()} places)"]
        );
    }

    #[Route('/room/{id}', name: 'room_edit', methods: 'PUT')]
    public function edit(int $id): Response
    {
        $room = $this->repository->find($id);
        if (!$room) {
            throw $this->createNotFoundException("Aucune salle pour l'id {$id}");
        }

        $room->setCapacity(14);
        $this->manager->flush();

        return $this->redirectToRoute('room_show', ['id' => $room->getId()]);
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