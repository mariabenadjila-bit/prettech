<?php

namespace App\Controller;

use App\Entity\Emprunteur;
use App\Form\EmprunteurType;
use App\Repository\EmprunteurRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EmprunteurController extends AbstractController
{
    #[Route('/emprunteurs', name: 'emprunteur_index', methods: ['GET'])]
    public function index(EmprunteurRepository $emprunteurRepository): Response
    {
        return $this->render('emprunteur/index.html.twig', [
            'emprunteurs' => $emprunteurRepository->findBy([], ['nom' => 'ASC']),
        ]);
    }

    #[Route('/emprunteurs/nouveau', name: 'emprunteur_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $emprunteur = new Emprunteur();
        $form = $this->createForm(EmprunteurType::class, $emprunteur);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($emprunteur);
            $entityManager->flush();

            $this->addFlash('success', "L'emprunteur a été créé.");

            return $this->redirectToRoute('emprunteur_index');
        }

        return $this->render('formulaire.html.twig', [
            'titre' => 'Ajouter un emprunteur',
            'form' => $form,
        ]);
    }
}
