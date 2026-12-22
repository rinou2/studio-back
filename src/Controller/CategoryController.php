<?php

namespace App\Controller;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CategoryController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private CategoryRepository $repository
    ) {
    }

    #[Route('/category', name: 'category_new', methods: 'POST')]
    public function new(): Response
    {
        $category = new Category();
        $category->setTitle('Yoga');

        $this->manager->persist($category);
        $this->manager->flush();

        return $this->json(
            ['message' => "Catégorie créée avec l'id {$category->getId()}"]
        );
    }

    #[Route('/category/{id}', name: 'category_show', methods: 'GET')]
    public function show(int $id): Response
    {
        $category = $this->repository->find($id);
        if (!$category) {
            throw $this->createNotFoundException("Aucune catégorie pour l'id {$id}");
        }

        return $this->json(
            ['message' => "Catégorie trouvée : {$category->getTitle()}"]
        );
    }

    #[Route('/category/{id}', name: 'category_edit', methods: 'PUT')]
    public function edit(int $id): Response
    {
        $category = $this->repository->find($id);
        if (!$category) {
            throw $this->createNotFoundException("Aucune catégorie pour l'id {$id}");
        }

        $category->setTitle('Yoga modifié');
        $this->manager->flush();

        return $this->redirectToRoute('category_show', ['id' => $category->getId()]);
    }

    // Supprimer
    #[Route('/category/{id}', name: 'category_delete', methods: 'DELETE')]
    public function delete(int $id): Response
    {
        $category = $this->repository->find($id);
        if (!$category) {
            throw $this->createNotFoundException("Aucune catégorie pour l'id {$id}");
        }

        $this->manager->remove($category);
        $this->manager->flush();

        return $this->json(null);
    }
}