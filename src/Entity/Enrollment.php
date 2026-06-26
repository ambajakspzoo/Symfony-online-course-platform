<?php

namespace App\Entity;

use App\Enum\EnrollmentStatus;
use App\Repository\EnrollmentRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EnrollmentRepository::class)]
#[ORM\Table(name: 'enrollments')]
#[ORM\UniqueConstraint(name: 'student_course_unique', columns: ['student_id', 'course_id'])]
class Enrollment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'enrollments')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Student $student = null;

    #[ORM\ManyToOne(inversedBy: 'enrollments')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Course $course = null;

    #[ORM\Column(length: 20, enumType: EnrollmentStatus::class)]
    private EnrollmentStatus $status = EnrollmentStatus::Active;

    #[ORM\Column]
    private int $progressPercent = 0;

    #[ORM\Column]
    private \DateTimeImmutable $enrolledAt;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $completedAt = null;

    public function __construct()
    {
        $this->enrolledAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getStudent(): ?Student { return $this->student; }
    public function setStudent(?Student $student): static { $this->student = $student; return $this; }
    public function getCourse(): ?Course { return $this->course; }
    public function setCourse(?Course $course): static { $this->course = $course; return $this; }
    public function getStatus(): EnrollmentStatus { return $this->status; }
    public function setStatus(EnrollmentStatus $status): static
    {
        $this->status = $status;
        if ($status === EnrollmentStatus::Completed && $this->completedAt === null) {
            $this->completedAt = new \DateTimeImmutable();
            $this->progressPercent = 100;
        }
        return $this;
    }
    public function getProgressPercent(): int { return $this->progressPercent; }
    public function setProgressPercent(int $progressPercent): static
    {
        $this->progressPercent = min(100, max(0, $progressPercent));
        if ($this->progressPercent === 100 && $this->status === EnrollmentStatus::Active) {
            $this->setStatus(EnrollmentStatus::Completed);
        }
        return $this;
    }
    public function getEnrolledAt(): \DateTimeImmutable { return $this->enrolledAt; }
    public function getCompletedAt(): ?\DateTimeImmutable { return $this->completedAt; }
}
