<?php

namespace App\Controller;

use App\Enum\CourseLevel;
use App\Enum\CourseStatus;
use App\Repository\CategoryRepository;
use App\Repository\CourseRepository;
use App\Repository\EnrollmentRepository;
use App\Repository\InstructorRepository;
use App\Repository\StudentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DashboardController extends AbstractController
{
    #[Route('/', name: 'dashboard')]
    public function index(
        CourseRepository $courseRepository,
        StudentRepository $studentRepository,
        InstructorRepository $instructorRepository,
        CategoryRepository $categoryRepository,
        EnrollmentRepository $enrollmentRepository,
    ): Response {
        $statusCounts = $courseRepository->countByStatus();
        $enrollmentCounts = $enrollmentRepository->countByStatus();

        return $this->render('dashboard/index.html.twig', [
            'statusCounts' => $statusCounts,
            'enrollmentCounts' => $enrollmentCounts,
            'recentCourses' => $courseRepository->findRecent(10),
            'recentEnrollments' => $enrollmentRepository->findRecent(10),
            'publishedCourses' => $statusCounts['published'] ?? 0,
            'totalCourses' => array_sum($statusCounts),
            'totalStudents' => $studentRepository->count([]),
            'totalInstructors' => $instructorRepository->count(['active' => true]),
            'totalCategories' => $categoryRepository->count([]),
            'totalEnrollments' => array_sum($enrollmentCounts),
            'statuses' => CourseStatus::cases(),
            'levels' => CourseLevel::cases(),
        ]);
    }
}
