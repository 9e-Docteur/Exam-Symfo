<?php

namespace App\Controller;

use App\Entity\CarEntity;
use App\Entity\CarGallery;
use App\Form\CarType;
use App\Repository\CarEntityRepository;
use App\Service\FileUploader;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\String\Slugger\SluggerInterface;

final class AdController extends AbstractController
{
    #[Route('/ads', name: 'ads_index')]
    public function index(CarEntityRepository $repo): Response
    {
        $ads = $repo->findAll();
        return $this->render('ad/index.html.twig', [
            'controller_name' => 'AdController',
            'ads' => $ads
        ]);
    }

    #[Route('/ads/new', name: "ads_new")]
    #[IsGranted('ROLE_ADMIN')]
    public function new(Request $request, EntityManagerInterface $em, SluggerInterface $slugger, FileUploader $uploader): Response
    {
        $car = new CarEntity();
        $form = $this->createForm(CarType::class, $car);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $car->setSlug($slugger->slug($car->getMarque() . ' ' . $car->getModele() . ' ' . uniqid())->lower());

            // Cover
            $coverFile = $form->get('coverFile')->getData();
            $car->setCover($uploader->upload($coverFile));

            // Galerie
            foreach ($form->get('galleryFiles')->getData() as $file) {
                $image = new CarGallery();
                $image->setFilename($uploader->upload($file));
                $car->addImage($image);
                $em->persist($image);
            }

            $em->persist($car);
            $em->flush();

            $this->addFlash('success', "Annonce publié !");

            return $this->redirectToRoute('ads_show', ['slug' => $car->getSlug()]);
        }



        return $this->render('ad/new.html.twig', [
            'form' => $form
        ]);
    }



    #[Route('/ads/{slug}', name: "ads_show")]
    public function show(
        #[MapEntity(mapping: ['slug' => 'slug'])] CarEntity $ad
    ): Response {
        return $this->render("ad/show.html.twig", [
            'ad' => $ad
        ]);
    }

    #[Route('/ads/{slug}/edit', name: "ads_edit")]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(
        #[MapEntity(mapping: ['slug' => 'slug'])] CarEntity $ad,
        Request $request,
        EntityManagerInterface $em,
        SluggerInterface $slugger,
        FileUploader $uploader
    ): Response {
        $form = $this->createForm(CarType::class, $ad, [
            'is_edit' => true
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $ad->setSlug($slugger->slug($ad->getMarque() . ' ' . $ad->getModele() . ' ' . uniqid())->lower());

            // Cover
            $coverFile = $form->get('coverFile')->getData();

            if ($form->get('deleteCover')->getData() || $coverFile) {
                $uploader->remove($ad->getCover());
            }

            if ($coverFile) {
                $ad->setCover($uploader->upload($coverFile));
            }

            // Galerie : suppression des images cochées
            foreach ($form->get('deleteImages')->getData() as $image) {
                $uploader->remove($image->getFilename());
                $ad->removeImage($image);
            }

            // Galerie
            foreach ($form->get('galleryFiles')->getData() as $file) {
                $image = new CarGallery();
                $image->setFilename($uploader->upload($file));
                $ad->addImage($image);
                $em->persist($image);
            }

            $em->flush();

            return $this->redirectToRoute('ads_show', ['slug' => $ad->getSlug()]);
        }

        return $this->render('ad/edit.html.twig', [
            'form' => $form,
            'ad' => $ad
        ]);
    }

    #[Route('/ads/{slug}/delete', name: "ads_delete")]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(
        #[MapEntity(mapping: ['slug' => 'slug'])] CarEntity $ad,
        EntityManagerInterface $em
    ): Response {
        $em->remove($ad);
        $em->flush();
        $this->addFlash('success', 'Annonce supprimée !');

        return $this->redirectToRoute('ads_index');
    }
}
