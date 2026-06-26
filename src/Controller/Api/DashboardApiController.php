<?php

namespace App\Controller\Api;

use App\Entity\Course;
use App\Enum\CourseLevel;
use App\Enum\CourseStatus;
use App\Repository\CategoryRepository;
use App\Repository\CourseRepository;
use App\Repository\EnrollmentRepository;
use App\Repository\InstructorRepository;
use App\Repository\StudentRepository;
use App\Serializer\EntityNormalizer;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class DashboardApiController extends AbstractApiController
{
    public function __construct(
        private readonly CourseRepository $courseRepository,
        private readonly StudentRepository $studentRepository,
        private readonly InstructorRepository $instructorRepository,
        private readonly CategoryRepository $categoryRepository,
        private readonly EnrollmentRepository $enrollmentRepository,
        private readonly EntityNormalizer $normalizer,
    ) {}

    #[Route('/api/dashboard', name: 'api_dashboard', methods: ['GET'])]
    public function index(): JsonResponse
    {
        $statusCounts = $this->courseRepository->countByStatus();
        $enrollmentCounts = $this->enrollmentRepository->countByStatus();

        return $this->jsonOk([
            'totals' => [
                'courses' => array_sum($statusCounts),
                'publishedCourses' => $statusCounts['published'] ?? 0,
                'students' => $this->studentRepository->count([]),
                'instructors' => $this->instructorRepository->count(['active' => true]),
                'categories' => $this->categoryRepository->count([]),
                'enrollments' => array_sum($enrollmentCounts),
            ],
            'coursesByStatus' => $statusCounts,
            'enrollmentsByStatus' => $enrollmentCounts,
            'recentCourses' => array_map(fn (Course $c) => [
                'id' => $c->getId(), 'title' => $c->getTitle(), 'status' => $c->getStatus()->value,
                'instructorName' => $c->getInstructor()?->getName(), 'price' => $c->getPrice(),
            ], $this->courseRepository->findRecent(10)),
            'statuses' => $this->normalizer->statusOptions(),
            'levels' => $this->normalizer->levelOptions(),
        ]);
    }
}
