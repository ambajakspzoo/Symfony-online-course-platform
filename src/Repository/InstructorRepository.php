<?php

namespace App\Repository;

use App\Entity\Instructor;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Instructor> */
class InstructorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry) { parent::__construct($registry, Instructor::class); }
    /** @return list<Instructor> */ public function findActiveOrdered(): array
    {
        return $this->createQueryBuilder('i')->andWhere('i.active = :a')->setParameter('a', true)->orderBy('i.name')->getQuery()->getResult();
    }
}
