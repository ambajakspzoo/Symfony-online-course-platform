<?php

namespace App\Serializer;

use App\Entity\Category;
use App\Entity\Course;
use App\Entity\Enrollment;
use App\Entity\Instructor;
use App\Entity\Lesson;
use App\Entity\Student;
use App\Enum\CourseLevel;
use App\Enum\CourseStatus;
use App\Enum\EnrollmentStatus;

final class EntityNormalizer
{
    /** @return array<string, mixed> */
    public function category(Category $c): array
    {
        return ['id' => $c->getId(), 'slug' => $c->getSlug(), 'name' => $c->getName(), 'description' => $c->getDescription()];
    }

    /** @return array<string, mixed> */
    public function instructor(Instructor $i): array
    {
        return ['id' => $i->getId(), 'name' => $i->getName(), 'email' => $i->getEmail(), 'title' => $i->getTitle(), 'bio' => $i->getBio(), 'active' => $i->isActive()];
    }

    /** @return array<string, mixed> */
    public function student(Student $s): array
    {
        return ['id' => $s->getId(), 'name' => $s->getName(), 'email' => $s->getEmail(), 'createdAt' => $s->getCreatedAt()->format(\DateTimeInterface::ATOM)];
    }

    /** @return array<string, mixed> */
    public function lesson(Lesson $l): array
    {
        return ['id' => $l->getId(), 'title' => $l->getTitle(), 'content' => $l->getContent(), 'sortOrder' => $l->getSortOrder(), 'durationMinutes' => $l->getDurationMinutes(), 'isFreePreview' => $l->isFreePreview()];
    }

    /** @return array<string, mixed> */
    public function course(Course $c, bool $detailed = true): array
    {
        $data = [
            'id' => $c->getId(), 'slug' => $c->getSlug(), 'title' => $c->getTitle(), 'description' => $c->getDescription(),
            'price' => $c->getPrice(), 'level' => $c->getLevel()->value, 'levelLabel' => $c->getLevel()->label(),
            'status' => $c->getStatus()->value, 'statusLabel' => $c->getStatus()->label(),
            'instructorId' => $c->getInstructor()?->getId(), 'instructorName' => $c->getInstructor()?->getName(),
            'categoryId' => $c->getCategory()?->getId(), 'categoryName' => $c->getCategory()?->getName(),
            'durationMinutes' => $c->getDurationMinutes(), 'lessonCount' => $c->getLessons()->count(),
            'createdAt' => $c->getCreatedAt()->format(\DateTimeInterface::ATOM), 'updatedAt' => $c->getUpdatedAt()->format(\DateTimeInterface::ATOM),
        ];
        if ($detailed) {
            $data['lessons'] = array_map(fn (Lesson $l) => $this->lesson($l), $c->getLessons()->toArray());
        }
        return $data;
    }

    /** @return array<string, mixed> */
    public function enrollment(Enrollment $e): array
    {
        return [
            'id' => $e->getId(), 'studentId' => $e->getStudent()?->getId(), 'studentName' => $e->getStudent()?->getName(),
            'courseId' => $e->getCourse()?->getId(), 'courseTitle' => $e->getCourse()?->getTitle(),
            'status' => $e->getStatus()->value, 'statusLabel' => $e->getStatus()->label(),
            'progressPercent' => $e->getProgressPercent(),
            'enrolledAt' => $e->getEnrolledAt()->format(\DateTimeInterface::ATOM),
            'completedAt' => $e->getCompletedAt()?->format(\DateTimeInterface::ATOM),
        ];
    }

    /** @return list<array{value: string, label: string}> */
    public function statusOptions(): array
    {
        return array_map(fn (CourseStatus $s) => ['value' => $s->value, 'label' => $s->label()], CourseStatus::cases());
    }

    /** @return list<array{value: string, label: string}> */
    public function levelOptions(): array
    {
        return array_map(fn (CourseLevel $l) => ['value' => $l->value, 'label' => $l->label()], CourseLevel::cases());
    }
}
