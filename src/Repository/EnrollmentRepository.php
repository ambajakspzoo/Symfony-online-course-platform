<?php

namespace App\Repository;

use App\Entity\Enrollment;
use App\Enum\EnrollmentStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Enrollment> */
class EnrollmentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry) { parent::__construct($registry, Enrollment::class); }

    /** @return list<Enrollment> */
    public function findRecent(int $limit = 20): array
    {
        return $this->createQueryBuilder('e')
            ->leftJoin('e.student', 's')->addSelect('s')
            ->leftJoin('e.course', 'c')->addSelect('c')
            ->orderBy('e.enrolledAt', 'DESC')->setMaxResults($limit)->getQuery()->getResult();
    }

    /** @return array<string, int> */
    public function countByStatus(): array
    {
        $counts = array_fill_keys(array_map(fn (EnrollmentStatus $s) => $s->value, EnrollmentStatus::cases()), 0);
        foreach ($this->createQueryBuilder('e')->select('e.status AS status, COUNT(e.id) AS total')->groupBy('e.status')->getQuery()->getArrayResult() as $row) {
            $status = $row['status'] instanceof EnrollmentStatus ? $row['status']->value : (string) $row['status'];
            $counts[$status] = (int) $row['total'];
        }
        return $counts;
    }
}
