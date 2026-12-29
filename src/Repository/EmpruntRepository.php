<?php

namespace App\Repository;

use App\Entity\Emprunt;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Emprunt> */
class EmpruntRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Emprunt::class);
    }

    /**
     * Tous les emprunts, les plus récents d'abord.
     *
     * @return Emprunt[]
     */
    public function findTous(): array
    {
        return $this->createQueryBuilder('e')
            ->innerJoin('e.materiel', 'm')
            ->addSelect('m')
            ->innerJoin('e.emprunteur', 'p')
            ->addSelect('p')
            ->orderBy('e.dateEmprunt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * Emprunts non rendus dont la date de retour prévue est dépassée.
     *
     * @return Emprunt[]
     */
    public function findRetards(): array
    {
        return $this->createQueryBuilder('e')
            ->innerJoin('e.materiel', 'm')
            ->addSelect('m')
            ->innerJoin('e.emprunteur', 'p')
            ->addSelect('p')
            ->andWhere('e.dateRetour IS NULL')
            ->andWhere('e.dateRetourPrevue < :aujourdhui')
            ->setParameter('aujourdhui', new \DateTimeImmutable('today'), Types::DATE_IMMUTABLE)
            ->orderBy('e.dateRetourPrevue', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
