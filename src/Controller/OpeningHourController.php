<?php

namespace App\Controller;

use App\Entity\OpeningHour;
use App\Repository\OpeningHourRepository;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class OpeningHourController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private OpeningHourRepository $repository
    ) {
    }

    #[Route('/opening-hour', name: 'opening_hour_new', methods: 'POST')]
    public function new(): Response
    {
        $openingHour = new OpeningHour();
        $openingHour->setDay('Lundi');
        $openingHour->setOpenAt(new DateTimeImmutable('07:00'));
        $openingHour->setCloseAt(new DateTimeImmutable('21:00'));

        $this->manager->persist($openingHour);
        $this->manager->flush();

        return $this->json(
            ['message' => "Horaire créé avec l'id {$openingHour->getId()}"]
            );
    }

    #[Route('/opening-hour/{id}', name: 'opening_hour_show', methods: 'GET')]
    public function show(int $id): Response
    {
        $openingHour = $this->repository->find($id);
        if (!$openingHour) {
            throw $this->createNotFoundException("Aucun horaire pour l'id {$id}");
        }

        return $this->json(
            ['message' => "{$openingHour->getDay()} : {$openingHour->getOpenAt()->format('H:i')} - {$openingHour->getCloseAt()->format('H:i')}"]
        );
    }

    #[Route('/opening-hour/{id}', name: 'opening_hour_edit', methods: 'PUT')]
    public function edit(int $id): Response
    {
        $openingHour = $this->repository->find($id);
        if (!$openingHour) {
            throw $this->createNotFoundException("Aucun horaire pour l'id {$id}");
        }

        $openingHour->setCloseAt(new DateTimeImmutable('20:30'));
        $this->manager->flush();

        return $this->redirectToRoute('opening_hour_show', ['id' => $openingHour->getId()]);
    }

    #[Route('/opening-hour/{id}', name: 'opening_hour_delete', methods: 'DELETE')]
    public function delete(int $id): Response
    {
        $openingHour = $this->repository->find($id);
        if (!$openingHour) {
            throw $this->createNotFoundException("Aucun horaire pour l'id {$id}");
        }

        $this->manager->remove($openingHour);
        $this->manager->flush();

        return $this->json(null);
    }
}