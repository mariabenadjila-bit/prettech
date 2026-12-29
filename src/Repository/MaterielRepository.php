<?php

namespace App\Repository;

use App\Entity\Materiel;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Materiel> */
class MaterielRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Materiel::class);
    }

    /**
     * Chaque filtre est facultatif : la condition n'est ajoutée que si une valeur est fournie.
     *
     * @return Materiel[]
     */
    public function findByFiltres(?string $categorie, ?string $etat, ?string $motCle): array
    {
        $qb = $this->createQueryBuilder('m')
            ->orderBy('m.nom', 'ASC');

        if ($categorie) {
            $qb->andWhere('m.categorie = :categorie')
                ->setParameter('categorie', $categorie);
        }

        if ($etat) {
            $qb->andWhere('m.etat = :etat')
                ->setParameter('etat', $etat);
        }

        if ($motCle) {
            $qb->andWhere('m.nom LIKE :motCle OR m.reference LIKE :motCle')
                ->setParameter('motCle', '%'.$motCle.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
