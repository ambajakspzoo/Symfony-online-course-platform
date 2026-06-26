<?php

namespace App\Command;

use App\Entity\Category;
use App\Entity\Instructor;
use App\Entity\Student;
use App\Enum\CourseLevel;
use App\Service\CourseService;
use App\Service\EnrollmentService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:seed', description: 'Seed the database with sample course platform data')]
final class SeedCommand extends Command
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly CourseService $courseService,
        private readonly EnrollmentService $enrollmentService,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        if ($this->entityManager->getRepository(Category::class)->count([]) > 0) {
            $io->warning('Database already has data. Skipping seed.');

            return Command::SUCCESS;
        }

        $categories = [
            (new Category())->setSlug('web-development')->setName('Web Development')->setDescription('Frontend and backend web technologies'),
            (new Category())->setSlug('data-science')->setName('Data Science')->setDescription('Analytics, ML, and data engineering'),
            (new Category())->setSlug('design')->setName('Design')->setDescription('UI/UX, graphics, and product design'),
            (new Category())->setSlug('business')->setName('Business')->setDescription('Management, marketing, and entrepreneurship'),
            (new Category())->setSlug('programming')->setName('Programming')->setDescription('Languages, algorithms, and software craft'),
        ];

        foreach ($categories as $category) {
            $this->entityManager->persist($category);
        }

        $instructors = [
            (new Instructor())->setName('Dr. Alice Nguyen')->setEmail('alice.nguyen@courses.local')->setTitle('Senior Web Developer')->setBio('10+ years building scalable web applications.'),
            (new Instructor())->setName('Prof. James Okonkwo')->setEmail('james.okonkwo@courses.local')->setTitle('Data Scientist')->setBio('PhD in Machine Learning, former research lead at a FAANG company.'),
            (new Instructor())->setName('Maria Santos')->setEmail('maria.santos@courses.local')->setTitle('UX Designer')->setBio('Award-winning product designer specializing in learner experiences.'),
        ];

        foreach ($instructors as $instructor) {
            $this->entityManager->persist($instructor);
        }

        $students = [
            (new Student())->setName('Emily Chen')->setEmail('emily.chen@student.local'),
            (new Student())->setName('David Miller')->setEmail('david.miller@student.local'),
            (new Student())->setName('Sophie Laurent')->setEmail('sophie.laurent@student.local'),
            (new Student())->setName('Ahmed Hassan')->setEmail('ahmed.hassan@student.local'),
        ];

        foreach ($students as $student) {
            $this->entityManager->persist($student);
        }

        $this->entityManager->flush();

        $symfonyCourse = $this->courseService->createCourse(
            $instructors[0]->getId(),
            $categories[0]->getId(),
            'Symfony 7 Fundamentals',
            'Learn Symfony from scratch: routing, controllers, Doctrine ORM, forms, and REST APIs.',
            '49.99',
            CourseLevel::Beginner,
        );
        $this->courseService->addLesson($symfonyCourse, 'Introduction to Symfony', 'What is Symfony and why use it?', 15, true);
        $this->courseService->addLesson($symfonyCourse, 'Routing & Controllers', 'Define routes and build controllers.', 25);
        $this->courseService->addLesson($symfonyCourse, 'Doctrine ORM Basics', 'Entities, repositories, and migrations.', 30);
        $this->courseService->publish($symfonyCourse);

        $reactCourse = $this->courseService->createCourse(
            $instructors[0]->getId(),
            $categories[0]->getId(),
            'Modern React with Hooks',
            'Build interactive UIs with React hooks, context, and modern patterns.',
            '39.99',
            CourseLevel::Intermediate,
        );
        $this->courseService->addLesson($reactCourse, 'Components & JSX', 'Functional components and JSX syntax.', 20, true);
        $this->courseService->addLesson($reactCourse, 'State with useState', 'Managing component state.', 25);
        $this->courseService->addLesson($reactCourse, 'Effects with useEffect', 'Side effects and lifecycle.', 30);
        $this->courseService->publish($reactCourse);

        $mlCourse = $this->courseService->createCourse(
            $instructors[1]->getId(),
            $categories[1]->getId(),
            'Machine Learning Essentials',
            'Supervised learning, model evaluation, and practical ML workflows.',
            '79.99',
            CourseLevel::Advanced,
        );
        $this->courseService->addLesson($mlCourse, 'ML Overview', 'Types of machine learning problems.', 20, true);
        $this->courseService->addLesson($mlCourse, 'Linear Regression', 'Theory and implementation.', 35);
        $this->courseService->addLesson($mlCourse, 'Model Evaluation', 'Cross-validation and metrics.', 40);
        $this->courseService->publish($mlCourse);

        $uxCourse = $this->courseService->createCourse(
            $instructors[2]->getId(),
            $categories[2]->getId(),
            'UX Design for Digital Products',
            'User research, wireframing, prototyping, and usability testing.',
            '59.99',
            CourseLevel::Beginner,
        );
        $this->courseService->addLesson($uxCourse, 'Design Thinking', 'Empathize, define, ideate, prototype, test.', 20, true);
        $this->courseService->addLesson($uxCourse, 'Wireframing', 'Low-fidelity layouts and flows.', 25);
        // Leave as draft intentionally

        $this->enrollmentService->enroll($students[0]->getId(), $symfonyCourse->getId());
        $this->enrollmentService->enroll($students[0]->getId(), $reactCourse->getId());
        $this->enrollmentService->enroll($students[1]->getId(), $symfonyCourse->getId());
        $this->enrollmentService->enroll($students[2]->getId(), $mlCourse->getId());
        $this->enrollmentService->enroll($students[3]->getId(), $reactCourse->getId());

        $enrollments = $this->entityManager->getRepository(\App\Entity\Enrollment::class)->findAll();
        foreach ($enrollments as $i => $enrollment) {
            $this->enrollmentService->updateProgress($enrollment, [25, 60, 100, 10, 45][$i] ?? 0);
        }

        $io->success('Seeded categories, instructors, students, courses, lessons, and enrollments.');

        return Command::SUCCESS;
    }
}
