<?php

namespace App\Controller;

use App\Entity\Materiel;
use App\Repository\CategorieRepository;
use App\Repository\MaterielRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MaterielController extends AbstractController
{
    #[Route('/materiels', name: 'materiel_index', methods: ['GET'])]
    public function index(Request $request, MaterielRepository $materielRepository, CategorieRepository $categorieRepository): Response
    {
        // Les filtres arrivent dans l'URL : /materiels?categorie=1&etat=en_service&q=dell
        $categorieId = (int) $request->query->get('categorie');
        $etat = $request->query->get('etat');
        $motCle = $request->query->get('q');

        return $this->render('materiel/index.html.twig', [
            'materiels' => $materielRepository->findByFiltres($categorieId, $etat, $motCle),
            'categories' => $categorieRepository->findBy([], ['libelle' => 'ASC']),
            'etats' => Materiel::ETATS,
            'categorieId' => $categorieId,
            'etat' => $etat,
            'motCle' => $motCle,
        ]);
    }

    // Symfony cherche le Materiel correspondant à {id} et renvoie une 404 s'il n'existe pas
    #[Route('/materiels/{id}', name: 'materiel_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Materiel $materiel): Response
    {
        return $this->render('materiel/show.html.twig', [
            'materiel' => $materiel,
        ]);
    }
}
