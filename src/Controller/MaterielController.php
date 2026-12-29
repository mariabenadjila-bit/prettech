<?php

namespace App\Controller;

use App\Entity\Materiel;
use App\Form\MaterielType;
use App\Repository\CategorieRepository;
use App\Repository\MaterielRepository;
use Doctrine\ORM\EntityManagerInterface;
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

    #[Route('/materiels/nouveau', name: 'materiel_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $materiel = new Materiel();
        $form = $this->createForm(MaterielType::class, $materiel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($materiel);
            $entityManager->flush();

            $this->addFlash('success', 'Le matériel a été créé.');

            return $this->redirectToRoute('materiel_index');
        }

        return $this->render('materiel/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/materiels/{id}/modifier', name: 'materiel_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Request $request, Materiel $materiel, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(MaterielType::class, $materiel);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Le matériel a été modifié.');

            return $this->redirectToRoute('materiel_show', ['id' => $materiel->getId()]);
        }

        return $this->render('materiel/edit.html.twig', [
            'form' => $form,
            'materiel' => $materiel,
        ]);
    }

    #[Route('/materiels/{id}/supprimer', name: 'materiel_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Request $request, Materiel $materiel, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid('supprimer'.$materiel->getId(), $request->request->get('_token'))) {
            $this->addFlash('danger', 'Jeton CSRF invalide, veuillez réessayer.');

            return $this->redirectToRoute('materiel_show', ['id' => $materiel->getId()]);
        }

        if (!$materiel->getEmprunts()->isEmpty()) {
            $this->addFlash('danger', 'Ce matériel possède des emprunts : il ne peut pas être supprimé.');

            return $this->redirectToRoute('materiel_show', ['id' => $materiel->getId()]);
        }

        $entityManager->remove($materiel);
        $entityManager->flush();

        $this->addFlash('success', 'Le matériel a été supprimé.');

        return $this->redirectToRoute('materiel_index');
    }
}
