<?php

namespace App\Service;

use App\Entity\Course;
use App\Entity\Enrollment;
use App\Entity\Student;
use App\Enum\EnrollmentStatus;
use App\Repository\CourseRepository;
use App\Repository\EnrollmentRepository;
use App\Repository\StudentRepository;
use Doctrine\ORM\EntityManagerInterface;

class EnrollmentService
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly StudentRepository $studentRepository,
        private readonly CourseRepository $courseRepository,
        private readonly EnrollmentRepository $enrollmentRepository,
    ) {}

    public function enroll(int $studentId, int $courseId): Enrollment
    {
        $student = $this->studentRepository->find($studentId);
        $course = $this->courseRepository->find($courseId);
        if (!$student instanceof Student) {
            throw new \InvalidArgumentException(sprintf('Student #%d not found.', $studentId));
        }
        if (!$course instanceof Course || !$course->isPublished()) {
            throw new \InvalidArgumentException('Course not found or not published.');
        }

        $existing = $this->enrollmentRepository->findOneBy(['student' => $student, 'course' => $course]);
        if ($existing instanceof Enrollment && $existing->getStatus() !== EnrollmentStatus::Cancelled) {
            throw new \DomainException('Student is already enrolled in this course.');
        }

        $enrollment = (new Enrollment())->setStudent($student)->setCourse($course)->setStatus(EnrollmentStatus::Active);
        $this->em->persist($enrollment);
        $this->em->flush();

        return $enrollment;
    }

    public function updateProgress(Enrollment $enrollment, int $progressPercent): Enrollment
    {
        if ($enrollment->getStatus() === EnrollmentStatus::Cancelled) {
            throw new \DomainException('Cannot update progress on a cancelled enrollment.');
        }
        $enrollment->setProgressPercent($progressPercent);
        $this->em->flush();

        return $enrollment;
    }
}
