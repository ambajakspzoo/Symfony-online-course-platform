<?php

namespace App\Repository;

use App\Entity\Course;
use App\Enum\CourseStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Course> */
class CourseRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry) { parent::__construct($registry, Course::class); }

    /** @return list<Course> */
    public function findPublished(): array
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.instructor', 'i')->addSelect('i')
            ->leftJoin('c.category', 'cat')->addSelect('cat')
            ->andWhere('c.status = :status')->setParameter('status', CourseStatus::Published)
            ->orderBy('c.updatedAt', 'DESC')->getQuery()->getResult();
    }

    /** @return list<Course> */
    public function findRecent(int $limit = 50): array
    {
        return $this->createQueryBuilder('c')
            ->leftJoin('c.instructor', 'i')->addSelect('i')
            ->leftJoin('c.category', 'cat')->addSelect('cat')
            ->orderBy('c.updatedAt', 'DESC')->setMaxResults($limit)->getQuery()->getResult();
    }

    public function findOneBySlug(string $slug): ?Course { return $this->findOneBy(['slug' => $slug]); }

    /** @return array<string, int> */
    public function countByStatus(): array
    {
        $counts = array_fill_keys(array_map(fn (CourseStatus $s) => $s->value, CourseStatus::cases()), 0);
        foreach ($this->createQueryBuilder('c')->select('c.status AS status, COUNT(c.id) AS total')->groupBy('c.status')->getQuery()->getArrayResult() as $row) {
            $status = $row['status'] instanceof CourseStatus ? $row['status']->value : (string) $row['status'];
            $counts[$status] = (int) $row['total'];
        }
        return $counts;
    }
}
