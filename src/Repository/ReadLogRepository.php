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

    
    public function findByDates(string $startDateAfter, string $startDateBefore, string $finishDateAfter, string $finishDateBefore): array
    {
        $query = $this->createQueryBuilder('r');

        if ($startDateAfter) {
            $query->andWhere('r.startDate >= :startDateAfter')
                  ->setParameter('startDateAfter', new \DateTime($startDateAfter));
        }

        if ($startDateBefore) {
            $query->andWhere('r.startDate <= :startDateBefore')
                  ->setParameter('startDateBefore', new \DateTime($startDateBefore));
        }

        if ($finishDateAfter) {
            $query->andWhere('r.finishDate >= :finishDateAfter')
                  ->setParameter('finishDateAfter', new \DateTime($finishDateAfter));
        }

        if ($finishDateBefore) {
            $query->andWhere('r.finishDate <= :finishDateBefore')
                  ->setParameter('finishDateBefore', new \DateTime($finishDateBefore));
        }

        return $query->orderBy('r.finishDate', 'ASC')
                     ->getQuery()
                     ->getResult();
    }
}