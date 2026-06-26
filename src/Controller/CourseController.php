<?php

namespace App\Controller;

use App\Entity\Course;
use App\Enum\CourseLevel;
use App\Enum\CourseStatus;
use App\Repository\CategoryRepository;
use App\Repository\CourseRepository;
use App\Repository\InstructorRepository;
use App\Service\CourseService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/courses')]
final class CourseController extends AbstractController
{
    #[Route('', name: 'courses_index')]
    public function index(CourseRepository $courseRepository, Request $request): Response
    {
        $statusParam = $request->query->get('status');
        if (\is_string($statusParam) && $statusParam !== '') {
            $status = CourseStatus::tryFrom($statusParam);
            $courses = $status ? $courseRepository->findBy(['status' => $status], ['updatedAt' => 'DESC']) : $courseRepository->findRecent(100);
        } else {
            $courses = $courseRepository->findRecent(100);
        }

        return $this->render('course/index.html.twig', [
            'courses' => $courses,
            'statuses' => CourseStatus::cases(),
            'currentStatus' => $statusParam,
        ]);
    }

    #[Route('/catalog', name: 'courses_catalog')]
    public function catalog(CourseRepository $courseRepository): Response
    {
        return $this->render('course/catalog.html.twig', ['courses' => $courseRepository->findPublished()]);
    }

    #[Route('/new', name: 'courses_new', methods: ['GET', 'POST'])]
    public function new(Request $request, CategoryRepository $categoryRepository, InstructorRepository $instructorRepository, CourseService $courseService): Response
    {
        if ($request->isMethod('POST')) {
            $level = CourseLevel::tryFrom((string) $request->request->get('level', 'beginner')) ?? CourseLevel::Beginner;
            try {
                $course = $courseService->createCourse(
                    (int) $request->request->get('instructorId'),
                    (int) $request->request->get('categoryId'),
                    (string) $request->request->get('title'),
                    (string) $request->request->get('description'),
                    (string) $request->request->get('price', '0'),
                    $level,
                );
                $this->addFlash('success', sprintf('Course "%s" created.', $course->getTitle()));

                return $this->redirectToRoute('courses_show', ['id' => $course->getId()]);
            } catch (\Throwable $e) {
                $this->addFlash('error', $e->getMessage());
            }
        }

        return $this->render('course/new.html.twig', [
            'categories' => $categoryRepository->findAllOrdered(),
            'instructors' => $instructorRepository->findActiveOrdered(),
            'levels' => CourseLevel::cases(),
        ]);
    }

    #[Route('/{id}', name: 'courses_show', requirements: ['id' => '\d+'])]
    public function show(int $id, CourseRepository $courseRepository): Response
    {
        $course = $courseRepository->find($id);
        if (!$course instanceof Course) {
            throw $this->createNotFoundException('Course not found.');
        }

        return $this->render('course/show.html.twig', ['course' => $course]);
    }

    #[Route('/{id}/add-lesson', name: 'courses_add_lesson', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function addLesson(int $id, Request $request, CourseRepository $courseRepository, CourseService $courseService): Response
    {
        $course = $courseRepository->find($id);
        if (!$course) {
            throw $this->createNotFoundException('Course not found.');
        }
        try {
            $courseService->addLesson(
                $course,
                (string) $request->request->get('title'),
                $request->request->get('content') ?: null,
                (int) $request->request->get('durationMinutes', 10),
                $request->request->getBoolean('isFreePreview'),
            );
            $this->addFlash('success', 'Lesson added.');
        } catch (\Throwable $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('courses_show', ['id' => $id]);
    }

    #[Route('/{id}/publish', name: 'courses_publish', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function publish(int $id, CourseRepository $courseRepository, CourseService $courseService): Response
    {
        $course = $courseRepository->find($id);
        if (!$course) {
            throw $this->createNotFoundException('Course not found.');
        }
        try {
            $courseService->publish($course);
            $this->addFlash('success', 'Course published.');
        } catch (\Throwable $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('courses_show', ['id' => $id]);
    }
}
