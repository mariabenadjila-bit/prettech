<?php

namespace App\Repository;

use App\Entity\Emprunt;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Emprunt> */
class EmpruntRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Emprunt::class);
    }

    /**
     * Emprunts non rendus dont la date de retour prévue est dépassée.
     *
     * @return Emprunt[]
     */
    public function findRetards(): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.dateRetour IS NULL')
            ->andWhere('e.dateRetourPrevue < :aujourdhui')
            ->setParameter('aujourdhui', new \DateTimeImmutable('today'))
            ->orderBy('e.dateRetourPrevue', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
