<?php

namespace App\Service;

use App\Entity\Category;
use App\Entity\Course;
use App\Entity\Instructor;
use App\Entity\Lesson;
use App\Enum\CourseLevel;
use App\Enum\CourseStatus;
use App\Repository\CategoryRepository;
use App\Repository\InstructorRepository;
use Doctrine\ORM\EntityManagerInterface;

class CourseService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly InstructorRepository $instructorRepository,
        private readonly CategoryRepository $categoryRepository,
        private readonly SlugGenerator $slugGenerator,
    ) {}

    public function createCourse(
        int $instructorId,
        int $categoryId,
        string $title,
        string $description,
        string $price,
        CourseLevel $level = CourseLevel::Beginner,
    ): Course {
        $instructor = $this->instructorRepository->find($instructorId);
        $category = $this->categoryRepository->find($categoryId);
        if (!$instructor instanceof Instructor) {
            throw new \InvalidArgumentException(sprintf('Instructor #%d not found.', $instructorId));
        }
        if (!$category instanceof Category) {
            throw new \InvalidArgumentException(sprintf('Category #%d not found.', $categoryId));
        }

        $course = (new Course())
            ->setSlug($this->slugGenerator->fromTitle($title))
            ->setInstructor($instructor)
            ->setCategory($category)
            ->setTitle($title)
            ->setDescription($description)
            ->setPrice($price)
            ->setLevel($level)
            ->setStatus(CourseStatus::Draft);

        $this->em->persist($course);
        $this->em->flush();

        return $course;
    }

    public function publish(Course $course): Course
    {
        if ($course->getLessons()->isEmpty()) {
            throw new \DomainException('Cannot publish a course without lessons.');
        }
        $course->setStatus(CourseStatus::Published);
        $this->em->flush();

        return $course;
    }

    public function addLesson(Course $course, string $title, ?string $content, int $durationMinutes, bool $isFreePreview = false): Lesson
    {
        $sortOrder = $course->getLessons()->count() + 1;
        $lesson = (new Lesson())
            ->setTitle($title)
            ->setContent($content)
            ->setDurationMinutes($durationMinutes)
            ->setSortOrder($sortOrder)
            ->setIsFreePreview($isFreePreview);

        $course->addLesson($lesson);
        $course->recalculateDuration();
        $this->em->persist($lesson);
        $this->em->flush();

        return $lesson;
    }
}
