<?php

namespace App\Repository;

use App\Entity\Categorie;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Categorie> */
class CategorieRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Categorie::class);
    }

    /**
     * Le LEFT JOIN garde les catégories qui n'ont aucun matériel (nombre = 0).
     *
     * @return array<array{id: int, libelle: string, nombre: int}>
     */
    public function findAvecNombreMateriels(): array
    {
        return $this->createQueryBuilder('c')
            ->select('c.id', 'c.libelle', 'COUNT(m.id) AS nombre')
            ->leftJoin('c.materiels', 'm')
            ->groupBy('c.id')
            ->orderBy('c.libelle', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
