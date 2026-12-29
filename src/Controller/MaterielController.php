<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MaterielController extends AbstractController
{
    #[Route('/materiels', name: 'materiel_index', methods: ['GET'])]
    public function index(): Response
    {
        return new Response('<h1>Liste des matériels</h1>');
    }
}
