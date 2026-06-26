<?php

namespace App\Controller;

use App\Repository\CourseRepository;
use App\Repository\EnrollmentRepository;
use App\Repository\StudentRepository;
use App\Service\EnrollmentService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/enrollments')]
final class EnrollmentController extends AbstractController
{
    #[Route('', name: 'enrollments_index')]
    public function index(EnrollmentRepository $enrollmentRepository): Response
    {
        return $this->render('enrollment/index.html.twig', ['enrollments' => $enrollmentRepository->findRecent(100)]);
    }

    #[Route('/new', name: 'enrollments_new', methods: ['GET', 'POST'])]
    public function new(Request $request, StudentRepository $studentRepository, CourseRepository $courseRepository, EnrollmentService $enrollmentService): Response
    {
        if ($request->isMethod('POST')) {
            try {
                $enrollmentService->enroll((int) $request->request->get('studentId'), (int) $request->request->get('courseId'));
                $this->addFlash('success', 'Student enrolled successfully.');

                return $this->redirectToRoute('enrollments_index');
            } catch (\Throwable $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('enrollment/new.html.twig', [
            'students' => $studentRepository->findAllOrdered(),
            'courses' => $courseRepository->findPublished(),
        ]);
    }

    #[Route('/{id}/progress', name: 'enrollments_update_progress', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function updateProgress(int $id, Request $request, EnrollmentRepository $enrollmentRepository, EnrollmentService $enrollmentService): Response
    {
        $enrollment = $enrollmentRepository->find($id);
        if (!$enrollment) {
            throw $this->createNotFoundException('Enrollment not found.');
        }
        try {
            $enrollmentService->updateProgress($enrollment, (int) $request->request->get('progressPercent', 0));
            $this->addFlash('success', 'Progress updated.');
        } catch (\Throwable $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('enrollments_index');
    }
}
