<?php

namespace App\Repository;

use App\Entity\ReadLog;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ReadLog>
 */
class ReadLogRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ReadLog::class);
    }

    
    public function findByFinishDates(string $startDate, string $finishDate): array
    {
        $result = $this->createQueryBuilder('r')
            ->andWhere('r.finishDate >= :startDate')
            ->andWhere('r.finishDate <= :finishDate')
            ->setParameter('startDate', new \DateTime($startDate))
            ->setParameter('finishDate', new \DateTime($finishDate))
            ->orderBy('r.finishDate', 'ASC')
            ->getQuery()
            ->getResult();

        return $result;
    }
}