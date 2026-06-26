<?php

namespace App\Controller\Api;

use App\Entity\Course;
use App\Enum\CourseLevel;
use App\Enum\CourseStatus;
use App\Repository\CourseRepository;
use App\Serializer\EntityNormalizer;
use App\Service\CourseService;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/courses')]
class CourseApiController extends AbstractApiController
{
    public function __construct(
        private readonly CourseRepository $courseRepository,
        private readonly CourseService $courseService,
        private readonly EntityNormalizer $normalizer,
    ) {}

    #[Route('', name: 'api_courses_list', methods: ['GET'])]
    public function list(Request $request): JsonResponse
    {
        $status = $request->query->get('status');
        if (\is_string($status) && $status !== '') {
            $enum = CourseStatus::tryFrom($status);
            $courses = $enum ? $this->courseRepository->findBy(['status' => $enum], ['updatedAt' => 'DESC']) : $this->courseRepository->findRecent(100);
        } else {
            $courses = $this->courseRepository->findRecent(100);
        }

        return $this->jsonOk(array_map(fn (Course $c) => $this->normalizer->course($c, false), $courses));
    }

    #[Route('/{id}', name: 'api_courses_show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(int $id): JsonResponse
    {
        $course = $this->courseRepository->find($id);
        if (!$course instanceof Course) {
            return $this->jsonError('Course not found.', 404);
        }

        return $this->jsonOk($this->normalizer->course($course));
    }

    #[Route('', name: 'api_courses_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        try {
            $p = $this->decodeJson($request);
        } catch (\InvalidArgumentException $e) {
            return $this->jsonError($e->getMessage());
        }
        foreach (['instructorId', 'categoryId', 'title', 'description'] as $f) {
            if (!isset($p[$f])) {
                return $this->jsonError("$f is required.");
            }
        }
        $level = isset($p['level']) ? CourseLevel::tryFrom((string) $p['level']) ?? CourseLevel::Beginner : CourseLevel::Beginner;
        try {
            $course = $this->courseService->createCourse(
                (int) $p['instructorId'],
                (int) $p['categoryId'],
                (string) $p['title'],
                (string) $p['description'],
                (string) ($p['price'] ?? '0.00'),
                $level,
            );
        } catch (\InvalidArgumentException $e) {
            return $this->jsonError($e->getMessage(), 404);
        }

        return $this->jsonOk($this->normalizer->course($course), 201);
    }

    #[Route('/{id}/publish', name: 'api_courses_publish', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function publish(int $id): JsonResponse
    {
        $course = $this->courseRepository->find($id);
        if (!$course) {
            return $this->jsonError('Course not found.', 404);
        }
        try {
            $this->courseService->publish($course);
        } catch (\DomainException $e) {
            return $this->jsonError($e->getMessage(), 409);
        }

        return $this->jsonOk($this->normalizer->course($course));
    }

    #[Route('/{id}/lessons', name: 'api_courses_add_lesson', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function addLesson(int $id, Request $request): JsonResponse
    {
        $course = $this->courseRepository->find($id);
        if (!$course) {
            return $this->jsonError('Course not found.', 404);
        }
        try {
            $p = $this->decodeJson($request);
        } catch (\InvalidArgumentException $e) {
            return $this->jsonError($e->getMessage());
        }
        if (!isset($p['title'])) {
            return $this->jsonError('title is required.');
        }
        $this->courseService->addLesson(
            $course,
            (string) $p['title'],
            $p['content'] ?? null,
            (int) ($p['durationMinutes'] ?? 10),
            (bool) ($p['isFreePreview'] ?? false),
        );

        return $this->jsonOk($this->normalizer->course($course));
    }
}
