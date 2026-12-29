<?php

namespace App\Controller;

use App\Entity\Emprunt;
use App\Form\EmpruntType;
use App\Repository\EmpruntRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EmpruntController extends AbstractController
{
    #[Route('/emprunts/retards', name: 'emprunt_retards', methods: ['GET'])]
    public function retards(EmpruntRepository $empruntRepository): Response
    {
        return $this->render('emprunt/retards.html.twig', [
            'emprunts' => $empruntRepository->findRetards(),
        ]);
    }

    #[Route('/emprunts', name: 'emprunt_index', methods: ['GET'])]
    public function index(EmpruntRepository $empruntRepository): Response
    {
        return $this->render('emprunt/index.html.twig', [
            'emprunts' => $empruntRepository->findBy([], ['dateEmprunt' => 'DESC']),
        ]);
    }

    #[Route('/emprunts/nouveau', name: 'emprunt_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $emprunt = new Emprunt();
        $emprunt->setDateEmprunt(new \DateTimeImmutable('today'));

        $form = $this->createForm(EmpruntType::class, $emprunt);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($emprunt);
            $entityManager->flush();

            $this->addFlash('success', "L'emprunt a été enregistré.");

            return $this->redirectToRoute('emprunt_index');
        }

        return $this->render('formulaire.html.twig', [
            'titre' => 'Enregistrer un emprunt',
            'form' => $form,
        ]);
    }

    #[Route('/emprunts/{id}/retour', name: 'emprunt_retour', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function retour(Request $request, Emprunt $emprunt, EntityManagerInterface $entityManager): Response
    {
        if (!$this->isCsrfTokenValid('retour'.$emprunt->getId(), $request->request->get('_token'))) {
            $this->addFlash('danger', 'Jeton CSRF invalide, veuillez réessayer.');
        } elseif (null !== $emprunt->getDateRetour()) {
            $this->addFlash('danger', 'Ce matériel a déjà été rendu.');
        } else {
            $emprunt->setDateRetour(new \DateTimeImmutable('today'));
            $entityManager->flush();

            $this->addFlash('success', 'Le retour a été enregistré.');
        }

        return $this->redirectToRoute('emprunt_index');
    }
}
