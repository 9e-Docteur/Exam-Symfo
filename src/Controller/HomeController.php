<?php

namespace App\Controller;

use App\Repository\CarEntityRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    /**
     * Affiche la page d'acceuil
     * @param CarEntityRepository $carRepository (Repo des voitures)
     * @return void Response page HTML rendu par twig (home/index.html.twig)
     */
    #[Route('/', name: 'homepage')]
    public function index(CarEntityRepository $carRepository): Response
    {
        return $this->render('home/index.html.twig', [
            'ads' => $carRepository->findAll()
        ]);
    }
}
