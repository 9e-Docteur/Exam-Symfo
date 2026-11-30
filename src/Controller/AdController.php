<?php

namespace App\Controller;

use App\Entity\CarEntity;
use App\Repository\CarEntityRepository;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AdController extends AbstractController
{
    #[Route('/ads', name: 'ads_index')]
    public function index(CarEntityRepository $repo): Response
    {
        $ads = $repo->fetchAll();
        return $this->render('ad/index.html.twig', [
            'controller_name' => 'AdController',
            'ads' => $ads
        ]);
    }



    #[Route('/ads/{slug}', name: "ads_show")]
    public function show(
        #[MapEntity(mapping: ['slug' => 'slug'])] CarEntity $ad): Response
     {
        return $this->render("ad/show.html.twig", [
            'ad' => $ad
        ]);

    }
}