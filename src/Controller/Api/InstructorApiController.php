<?php

namespace App\Controller\Api;

use App\Entity\Instructor;
use App\Repository\InstructorRepository;
use App\Serializer\EntityNormalizer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/instructors')]
class InstructorApiController extends AbstractApiController
{
    public function __construct(
        private readonly InstructorRepository $instructorRepository,
        private readonly EntityManagerInterface $em,
        private readonly EntityNormalizer $normalizer,
        private readonly ValidatorInterface $validator,
    ) {}

    #[Route('', name: 'api_instructors_list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        return $this->jsonOk(array_map(
            fn (Instructor $i) => $this->normalizer->instructor($i),
            $this->instructorRepository->findActiveOrdered(),
        ));
    }

    #[Route('', name: 'api_instructors_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        try {
            $p = $this->decodeJson($request);
        } catch (\InvalidArgumentException $e) {
            return $this->jsonError($e->getMessage());
        }
        $instructor = (new Instructor())
            ->setName((string) ($p['name'] ?? ''))
            ->setEmail((string) ($p['email'] ?? ''))
            ->setTitle($p['title'] ?? null)
            ->setBio($p['bio'] ?? null);
        if (\count($this->validator->validate($instructor)) > 0) {
            return $this->jsonError('Validation failed.', 422);
        }
        $this->em->persist($instructor);
        $this->em->flush();

        return $this->jsonOk($this->normalizer->instructor($instructor), 201);
    }
}
