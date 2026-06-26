<?php

namespace App\Controller\Api;

use App\Entity\Enrollment;
use App\Repository\EnrollmentRepository;
use App\Serializer\EntityNormalizer;
use App\Service\EnrollmentService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/enrollments')]
class EnrollmentApiController extends AbstractApiController
{
    public function __construct(
        private readonly EnrollmentRepository $enrollmentRepository,
        private readonly EnrollmentService $enrollmentService,
        private readonly EntityNormalizer $normalizer,
    ) {}

    #[Route('', name: 'api_enrollments_list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        return $this->jsonOk(array_map(
            fn (Enrollment $e) => $this->normalizer->enrollment($e),
            $this->enrollmentRepository->findRecent(100),
        ));
    }

    #[Route('', name: 'api_enrollments_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        try {
            $p = $this->decodeJson($request);
        } catch (\InvalidArgumentException $e) {
            return $this->jsonError($e->getMessage());
        }
        if (!isset($p['studentId'], $p['courseId'])) {
            return $this->jsonError('studentId and courseId are required.');
        }
        try {
            $enrollment = $this->enrollmentService->enroll((int) $p['studentId'], (int) $p['courseId']);
        } catch (\InvalidArgumentException $e) {
            return $this->jsonError($e->getMessage(), 404);
        } catch (\DomainException $e) {
            return $this->jsonError($e->getMessage(), 409);
        }

        return $this->jsonOk($this->normalizer->enrollment($enrollment), 201);
    }

    #[Route('/{id}/progress', name: 'api_enrollments_progress', methods: ['PATCH'], requirements: ['id' => '\d+'])]
    public function updateProgress(int $id, Request $request): JsonResponse
    {
        $enrollment = $this->enrollmentRepository->find($id);
        if (!$enrollment) {
            return $this->jsonError('Enrollment not found.', 404);
        }
        try {
            $p = $this->decodeJson($request);
        } catch (\InvalidArgumentException $e) {
            return $this->jsonError($e->getMessage());
        }
        try {
            $this->enrollmentService->updateProgress($enrollment, (int) ($p['progressPercent'] ?? 0));
        } catch (\DomainException $e) {
            return $this->jsonError($e->getMessage(), 409);
        }

        return $this->jsonOk($this->normalizer->enrollment($enrollment));
    }
}
