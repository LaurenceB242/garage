<?php

namespace App\Controller;
use App\Entity\Voiture;
use App\Repository\VoitureRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(VoitureRepository $voitureRepository): Response
    {
        return $this->render('home/index.html.twig', [
            'dernieresVoitures' => $voitureRepository->findBy([], ['id' => 'DESC'], 4),
        ]);
    }

    #[Route('/catalogue', name: 'catalogue')]
    public function catalogue(VoitureRepository $voitureRepository): Response
    {
        return $this->render('home/catalogue.html.twig', [
            'voitures' => $voitureRepository->findAll(),
        ]);
    }

    #[Route('/voiture/{id}', name: 'voiture_show', requirements: ['id' => '\d+'])]
    public function show(Voiture $voiture): Response
    {
    return $this->render('home/voiture.html.twig', [
        'voiture' => $voiture,
    ]);
}
}