<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MaterielController extends AbstractController
{
    // Données fictives, remplacées par la base de données au jalon 3.
    // La clé du tableau est l'id du matériel.
    private const MATERIELS = [
        1 => ['id' => 1, 'reference' => 'PC-001', 'nom' => 'Dell Latitude 5540', 'categorie' => 'Ordinateurs portables', 'description' => 'PC portable 15 pouces', 'dateAchat' => '2025-09-01', 'valeur' => 950, 'etat' => 'en_service'],
        2 => ['id' => 2, 'reference' => 'PC-002', 'nom' => 'MacBook Air M3', 'categorie' => 'Ordinateurs portables', 'description' => 'PC portable 13 pouces', 'dateAchat' => '2025-10-15', 'valeur' => 1200, 'etat' => 'en_reparation'],
        3 => ['id' => 3, 'reference' => 'CAM-001', 'nom' => 'Canon EOS R50', 'categorie' => 'Caméras', 'description' => 'Appareil hybride photo et vidéo', 'dateAchat' => '2024-03-12', 'valeur' => 780, 'etat' => 'en_service'],
        4 => ['id' => 4, 'reference' => 'VID-001', 'nom' => 'Epson EB-FH52', 'categorie' => 'Vidéoprojecteurs', 'description' => 'Vidéoprojecteur Full HD', 'dateAchat' => '2021-01-20', 'valeur' => 640, 'etat' => 'hors_service'],
        5 => ['id' => 5, 'reference' => 'RES-001', 'nom' => 'Kit réseau Cisco', 'categorie' => 'Kits réseau', 'description' => 'Un routeur, deux switchs et des câbles', 'dateAchat' => '2023-11-05', 'valeur' => 430, 'etat' => 'en_service'],
    ];

    #[Route('/materiels', name: 'materiel_index', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('materiel/index.html.twig', [
            'materiels' => self::MATERIELS,
        ]);
    }

    #[Route('/materiels/{id}', name: 'materiel_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(int $id): Response
    {
        if (!isset(self::MATERIELS[$id])) {
            throw $this->createNotFoundException('Matériel introuvable.');
        }

        return $this->render('materiel/show.html.twig', [
            'materiel' => self::MATERIELS[$id],
        ]);
    }
}
