<?php

namespace App\Controller;

use App\Entity\Seance;
use App\Repository\DisciplineRepository;
use App\Repository\OpeningHourRepository;
use App\Repository\RoomRepository;
use App\Repository\SeanceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\Normalizer\AbstractNormalizer;
use Symfony\Component\Serializer\SerializerInterface;

class SeanceController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $manager,
        private SeanceRepository $repository,
        private DisciplineRepository $disciplineRepository,
        private RoomRepository $roomRepository,
        private OpeningHourRepository $openingHourRepository,
        private SerializerInterface $serializer
    ) {
    }

    #[Route('/seance', name: 'seance_list', methods: 'GET')]
    public function list(): JsonResponse
    {
        $seances = $this->repository->findBy([], ['startAt' => 'ASC']);

        $responseData = $this->serializer->serialize($seances, 'json', ['groups' => 'seance:read', 'datetime_format' => 'Y-m-d H:i']);

        return new JsonResponse($responseData, Response::HTTP_OK, [], true);
    }

    #[Route('/seance', name: 'seance_new', methods: 'POST')]
    public function new(Request $request): JsonResponse
    {
        $seance = $this->serializer->deserialize($request->getContent(), Seance::class, 'json');

        $data = $request->toArray();
        $discipline = $this->disciplineRepository->find($data['disciplineId'] ?? 0);
        $room = $this->roomRepository->find($data['roomId'] ?? 0);
        if (!$discipline || !$room) {
            throw $this->createNotFoundException('Discipline ou salle introuvable');
        }
        $seance->setDiscipline($discipline);
        $seance->setRoom($room);

        $error = $this->checkRules($seance);
        if ($error) {
            return new JsonResponse(['message' => $error], Response::HTTP_BAD_REQUEST);
        }

        $this->manager->persist($seance);
        $this->manager->flush();

        $responseData = $this->serializer->serialize($seance, 'json', ['groups' => 'seance:read', 'datetime_format' => 'Y-m-d H:i']);

        return new JsonResponse($responseData, Response::HTTP_CREATED, [], true);
    }

    #[Route('/seance/{id}', name: 'seance_show', methods: 'GET')]
    public function show(int $id): JsonResponse
    {
        $seance = $this->repository->find($id);
        if (!$seance) {
            throw $this->createNotFoundException("Aucune séance pour l'id {$id}");
        }

        $responseData = $this->serializer->serialize($seance, 'json', ['groups' => 'seance:read', 'datetime_format' => 'Y-m-d H:i']);

        return new JsonResponse($responseData, Response::HTTP_OK, [], true);
    }

    #[Route('/seance/{id}', name: 'seance_edit', methods: 'PUT')]
    public function edit(int $id, Request $request): JsonResponse
    {
        $seance = $this->repository->find($id);
        if (!$seance) {
            throw $this->createNotFoundException("Aucune séance pour l'id {$id}");
        }

        $this->serializer->deserialize($request->getContent(), Seance::class, 'json', [AbstractNormalizer::OBJECT_TO_POPULATE => $seance]);

        $data = $request->toArray();
        if (isset($data['disciplineId'])) {
            $discipline = $this->disciplineRepository->find($data['disciplineId']);
            if (!$discipline) {
                throw $this->createNotFoundException('Discipline introuvable');
            }
            $seance->setDiscipline($discipline);
        }
        if (isset($data['roomId'])) {
            $room = $this->roomRepository->find($data['roomId']);
            if (!$room) {
                throw $this->createNotFoundException('Salle introuvable');
            }
            $seance->setRoom($room);
        }

        $error = $this->checkRules($seance);
        if ($error) {
            return new JsonResponse(['message' => $error], Response::HTTP_BAD_REQUEST);
        }

        $this->manager->flush();

        $responseData = $this->serializer->serialize($seance, 'json', ['groups' => 'seance:read', 'datetime_format' => 'Y-m-d H:i']);

        return new JsonResponse($responseData, Response::HTTP_OK, [], true);
    }

    #[Route('/seance/{id}', name: 'seance_delete', methods: 'DELETE')]
    public function delete(int $id): JsonResponse
    {
        $seance = $this->repository->find($id);
        if (!$seance) {
            throw $this->createNotFoundException("Aucune séance pour l'id {$id}");
        }

        $this->manager->remove($seance);
        $this->manager->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }

    private function checkRules(Seance $seance): ?string
    {
        $start = $seance->getStartAt();
        if (!$start) {
            return 'La date de la séance est obligatoire';
        }
        $end = $start->modify("+{$seance->getDiscipline()->getDuration()} minutes");

        $days = [1 => 'Lundi', 2 => 'Mardi', 3 => 'Mercredi', 4 => 'Jeudi', 5 => 'Vendredi', 6 => 'Samedi', 7 => 'Dimanche'];
        $day = $days[(int) $start->format('N')];
        $openingHour = $this->openingHourRepository->findOneBy(['day' => $day]);

        if (!$openingHour
            || $start->format('Y-m-d') !== $end->format('Y-m-d')
            || $start->format('H:i') < $openingHour->getOpenAt()->format('H:i')
            || $end->format('H:i') > $openingHour->getCloseAt()->format('H:i')
        ) {
            return 'Le studio est fermé à cette heure';
        }

        foreach ($this->repository->findBy(['room' => $seance->getRoom()]) as $other) {
            if ($other === $seance) {
                continue;
            }
            $otherStart = $other->getStartAt();
            $otherEnd = $otherStart->modify("+{$other->getDiscipline()->getDuration()} minutes");
            if ($start < $otherEnd && $end > $otherStart) {
                return 'Cette salle est déjà prise à cette heure';
            }
        }

        return null;
    }
}