<?php

namespace App\Controller;

use App\Entity\Formules;
use App\Repository\FormulesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class FormuleController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private FormulesRepository $repository
    ) {
    }

    #[Route('/formule', name: 'formule_new', methods: 'POST')]
    public function new(): Response
    {
        $formule = new Formules();
        $formule->setTitle('Carte 10 cours');
        $formule->setDescription('10 séances, toutes disciplines.');
        $formule->setPrice(120);
        $formule->setValidityDays(180);

        $this->manager->persist($formule);
        $this->manager->flush();

        return $this->json(
            ['message' => "Formule créée avec l'id {$formule->getId()}"]
        );
    }

    #[Route('/formule/{id}', name: 'formule_show', methods: 'GET')]
    public function show(int $id): Response
    {
        $formule = $this->repository->find($id);
        if (!$formule) {
            throw $this->createNotFoundException("Aucune formule pour l'id {$id}");
        }

        return $this->json(
            ['message' => "Formule trouvée : {$formule->getTitle()} ({$formule->getPrice()} euros)"]
        );
    }

    #[Route('/formule/{id}', name: 'formule_edit', methods: 'PUT')]
    public function edit(int $id): Response
    {
        $formule = $this->repository->find($id);
        if (!$formule) {
            throw $this->createNotFoundException("Aucune formule pour l'id {$id}");
        }

        $formule->setPrice(110);
        $this->manager->flush();

        return $this->redirectToRoute('formule_show', ['id' => $formule->getId()]);
    }

    #[Route('/formule/{id}', name: 'formule_delete', methods: 'DELETE')]
    public function delete(int $id): Response
    {
        $formule = $this->repository->find($id);
        if (!$formule) {
            throw $this->createNotFoundException("Aucune formule pour l'id {$id}");
        }

        $this->manager->remove($formule);
        $this->manager->flush();

        return $this->json(null);
    }
}
