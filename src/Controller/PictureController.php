<?php

namespace App\Controller;

use App\Entity\Picture;
use App\Repository\PictureRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class PictureController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private PictureRepository $repository
    ) {
    }

    #[Route('/picture', name: 'picture_new', methods: 'POST')]
    public function new(): Response
    {
        $picture = new Picture();
        $picture->setTitle('La Salle Soleil');
        $picture->setDescription('Notre grande salle lumineuse.');
        $picture->setFileName('salle-soleil.jpg');

        $this->manager->persist($picture);
        $this->manager->flush();

        return $this->json(
            ['message' => "Photo créée avec l'id {$picture->getId()}"]
        );
    }

    #[Route('/picture/{id}', name: 'picture_show', methods: 'GET')]
    public function show(int $id): Response
    {
        $picture = $this->repository->find($id);
        if (!$picture) {
            throw $this->createNotFoundException("Aucune photo pour l'id {$id}");
        }

        return $this->json(
            ['message' => "Photo trouvée : {$picture->getTitle()} ({$picture->getFileName()})"]
        );
    }

    #[Route('/picture/{id}', name: 'picture_edit', methods: 'PUT')]
    public function edit(int $id): Response
    {
        $picture = $this->repository->find($id);
        if (!$picture) {
            throw $this->createNotFoundException("Aucune photo pour l'id {$id}");
        }

        $picture->setTitle('La Salle Soleil le matin');
        $this->manager->flush();

        return $this->redirectToRoute('picture_show', ['id' => $picture->getId()]);
    }

    #[Route('/picture/{id}', name: 'picture_delete', methods: 'DELETE')]
    public function delete(int $id): Response
    {
        $picture = $this->repository->find($id);
        if (!$picture) {
            throw $this->createNotFoundException("Aucune photo pour l'id {$id}");
        }

        $this->manager->remove($picture);
        $this->manager->flush();

        return $this->json(null);
    }
}