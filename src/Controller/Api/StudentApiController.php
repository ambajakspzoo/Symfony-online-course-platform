<?php

namespace App\Controller\Api;

use App\Entity\Student;
use App\Repository\StudentRepository;
use App\Serializer\EntityNormalizer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/students')]
class StudentApiController extends AbstractApiController
{
    public function __construct(
        private readonly StudentRepository $studentRepository,
        private readonly EntityManagerInterface $em,
        private readonly EntityNormalizer $normalizer,
        private readonly ValidatorInterface $validator,
    ) {}

    #[Route('', name: 'api_students_list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        return $this->jsonOk(array_map(
            fn (Student $s) => $this->normalizer->student($s),
            $this->studentRepository->findAllOrdered(),
        ));
    }

    #[Route('', name: 'api_students_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        try {
            $p = $this->decodeJson($request);
        } catch (\InvalidArgumentException $e) {
            return $this->jsonError($e->getMessage());
        }
        $student = (new Student())
            ->setName((string) ($p['name'] ?? ''))
            ->setEmail((string) ($p['email'] ?? ''));
        if (\count($this->validator->validate($student)) > 0) {
            return $this->jsonError('Validation failed.', 422);
        }
        $this->em->persist($student);
        $this->em->flush();

        return $this->jsonOk($this->normalizer->student($student), 201);
    }
}
