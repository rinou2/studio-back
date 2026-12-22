<?php

namespace App\Controller;

use App\Entity\Discipline;
use App\Repository\CategoryRepository;
use App\Repository\DisciplineRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DisciplineController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private DisciplineRepository $repository
    ) {
    }

    #[Route('/discipline', name: 'discipline_new', methods: 'POST')]
    public function new(CategoryRepository $categoryRepository): Response
    {

        $category = $categoryRepository->find(1);
        if (!$category) {
            throw $this->createNotFoundException("Crée d'abord une catégorie");
        }

        $discipline = new Discipline();
        $discipline->setTitle('Hatha yoga');
        $discipline->setDescription('Postures tenues et respiration.');
        $discipline->setLevel('Tous niveaux');
        $discipline->setDuration(60);
        $discipline->setCategory($category);

        $this->manager->persist($discipline);
        $this->manager->flush();

        return $this->json(
            ['message' => "Discipline créée avec l'id {$discipline->getId()}"]
        );
    }

    #[Route('/discipline/{id}', name: 'discipline_show', methods: 'GET')]
    public function show(int $id): Response
    {
        $discipline = $this->repository->find($id);
        if (!$discipline) {
            throw $this->createNotFoundException("Aucune discipline pour l'id {$id}");
        }

        return $this->json(
            ['message' => "Discipline trouvée : {$discipline->getTitle()}"]
        );
    }

    #[Route('/discipline/{id}', name: 'discipline_edit', methods: 'PUT')]
    public function edit(int $id): Response
    {
        $discipline = $this->repository->find($id);
        if (!$discipline) {
            throw $this->createNotFoundException("Aucune discipline pour l'id {$id}");
        }

        $discipline->setTitle('Hatha yoga doux');
        $this->manager->flush();

        return $this->redirectToRoute('discipline_show', ['id' => $discipline->getId()]);
    }

    #[Route('/discipline/{id}', name: 'discipline_delete', methods: 'DELETE')]
    public function delete(int $id): Response
    {
        $discipline = $this->repository->find($id);
        if (!$discipline) {
            throw $this->createNotFoundException("Aucune discipline pour l'id {$id}");
        }

        $this->manager->remove($discipline);
        $this->manager->flush();

        return $this->json(null);
    }
}
