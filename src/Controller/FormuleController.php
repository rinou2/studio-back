<?php

namespace App\Controller;

use App\Entity\Formules;
use App\Repository\FormulesRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;

class FormuleController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private FormulesRepository $repository,
        private SerializerInterface $serializer
    ) {
    }

    #[Route('/formule', name: 'formule_new', methods: 'POST')]
    public function new(Request $request): JsonResponse
    {
        $formule = $this->serializer->deserialize($request->getContent(), Formules::class, 'json');

        $this->manager->persist($formule);
        $this->manager->flush();

        $responseData = $this->serializer->serialize($formule, 'json');

        return new JsonResponse($responseData, Response::HTTP_CREATED, [], true);
    }

    #[Route('/formule/{id}', name: 'formule_show', methods: 'GET')]
    public function show(int $id): JsonResponse
    {
        $formule = $this->repository->find($id);
        if (!$formule) {
            throw $this->createNotFoundException("Aucune formule pour l'id {$id}");
        }

        $responseData = $this->serializer->serialize($formule, 'json');

        return new JsonResponse($responseData, Response::HTTP_OK, [], true);
    }

    #[Route('/formule/{id}', name: 'formule_edit', methods: 'PUT')]
    public function edit(int $id, Request $request): JsonResponse
    {
        $formule = $this->repository->find($id);
        if (!$formule) {
            throw $this->createNotFoundException("Aucune formule pour l'id {$id}");
        }

        $this->serializer->deserialize($request->getContent(), Formules::class, 'json', [AbstractNormalizer::OBJECT_TO_POPULATE => $formule]);

        $this->manager->flush();

        $responseData = $this->serializer->serialize($formule, 'json');

        return new JsonResponse($responseData, Response::HTTP_OK, [], true);
    }

    #[Route('/formule/{id}', name: 'formule_delete', methods: 'DELETE')]
    public function delete(int $id): JsonResponse
    {
        $formule = $this->repository->find($id);
        if (!$formule) {
            throw $this->createNotFoundException("Aucune formule pour l'id {$id}");
        }

        $this->manager->remove($formule);
        $this->manager->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}