<?php

namespace App\Entity;

use App\Enum\CourseLevel;
use App\Enum\CourseStatus;
use App\Repository\CourseRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CourseRepository::class)]
#[ORM\Table(name: 'courses')]
class Course
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 120, unique: true)]
    private ?string $slug = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    private ?string $title = null;

    #[ORM\Column(type: 'text')]
    #[Assert\NotBlank]
    private ?string $description = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private string $price = '0.00';

    #[ORM\Column(length: 20, enumType: CourseLevel::class)]
    private CourseLevel $level = CourseLevel::Beginner;

    #[ORM\Column(length: 20, enumType: CourseStatus::class)]
    private CourseStatus $status = CourseStatus::Draft;

    #[ORM\ManyToOne(inversedBy: 'courses')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Instructor $instructor = null;

    #[ORM\ManyToOne(inversedBy: 'courses')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Category $category = null;

    /** @var Collection<int, Lesson> */
    #[ORM\OneToMany(targetEntity: Lesson::class, mappedBy: 'course', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['sortOrder' => 'ASC'])]
    private Collection $lessons;

    /** @var Collection<int, Enrollment> */
    #[ORM\OneToMany(targetEntity: Enrollment::class, mappedBy: 'course')]
    private Collection $enrollments;

    #[ORM\Column]
    private int $durationMinutes = 0;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column]
    private \DateTimeImmutable $updatedAt;

    public function __construct()
    {
        $this->lessons = new ArrayCollection();
        $this->enrollments = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }
    public function getSlug(): ?string { return $this->slug; }
    public function setSlug(string $slug): static { $this->slug = $slug; return $this; }
    public function getTitle(): ?string { return $this->title; }
    public function setTitle(string $title): static { $this->title = $title; $this->touch(); return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(string $description): static { $this->description = $description; $this->touch(); return $this; }
    public function getPrice(): string { return $this->price; }
    public function setPrice(string $price): static { $this->price = $price; $this->touch(); return $this; }
    public function getLevel(): CourseLevel { return $this->level; }
    public function setLevel(CourseLevel $level): static { $this->level = $level; $this->touch(); return $this; }
    public function getStatus(): CourseStatus { return $this->status; }
    public function setStatus(CourseStatus $status): static { $this->status = $status; $this->touch(); return $this; }
    public function getInstructor(): ?Instructor { return $this->instructor; }
    public function setInstructor(?Instructor $instructor): static { $this->instructor = $instructor; return $this; }
    public function getCategory(): ?Category { return $this->category; }
    public function setCategory(?Category $category): static { $this->category = $category; return $this; }
    /** @return Collection<int, Lesson> */ public function getLessons(): Collection { return $this->lessons; }
    public function addLesson(Lesson $lesson): static
    {
        if (!$this->lessons->contains($lesson)) {
            $this->lessons->add($lesson);
            $lesson->setCourse($this);
        }
        return $this;
    }
    /** @return Collection<int, Enrollment> */ public function getEnrollments(): Collection { return $this->enrollments; }
    public function getDurationMinutes(): int { return $this->durationMinutes; }
    public function recalculateDuration(): void
    {
        $total = 0;
        foreach ($this->lessons as $lesson) {
            $total += $lesson->getDurationMinutes();
        }
        $this->durationMinutes = $total;
        $this->touch();
    }
    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }
    public function getUpdatedAt(): \DateTimeImmutable { return $this->updatedAt; }
    public function isPublished(): bool { return $this->status === CourseStatus::Published; }
    private function touch(): void { $this->updatedAt = new \DateTimeImmutable(); }
}
