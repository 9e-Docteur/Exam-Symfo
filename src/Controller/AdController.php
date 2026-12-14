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
    /**
     * Affichage de la page vente
     * @param CarEntityRepository $repo Repo pour récupérer les annonces
     * @return Response Rendu HTML de la page Twig (ad/index.html.twig)
     */
    #[Route('/ads', name: 'ads_index')]
    public function index(CarEntityRepository $repo): Response
    {
        $ads = $repo->findAll();
        return $this->render('ad/index.html.twig', [
            'controller_name' => 'AdController',
            'ads' => $ads
        ]);
    }

    /**
     * Affiche et traite le formulaire d'ajout d'une voiture. Protéger pour que seul les admins ont accès grâce à IsGranted
     * @param Request $request Requête HTTP contenant les données du formulaire
     * @param EntityManagerInterface $em sert à enregistrer l'annonce et ses images
     * @param SluggerInterface $slugger Génère un slug lisilble pour l'URL à partir de la marque et du modèle et un uniqid pour éviter les doublons
     * @param FileUploader $uploader Déplace les fichiers uploadés dans le dossier public/uploads/cars et convertit les fichiers HEIC en JPEG si nécéssaire
     * @return Response Formulaire traité et redirection vers la page de l'annonce si succès, sinon affichage du formulaire avec erreurs
     */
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

    /**
     * Affiche la fiche détaillé d'une voiture avec sa galerie d'images
     * La voiture est retrouvée automatiquement grâce au slug de l'URL (404 si le slug n'existe pas)
     * @param CarEntity $ad Voiture correspondant au slug fourni par #[MapEntity]
     * @return Response Page HTML de l'annonce (ad/show.html.twig)
     */
    #[Route('/ads/{slug}', name: "ads_show")]
    public function show(
        #[MapEntity(mapping: ['slug' => 'slug'])] CarEntity $ad
    ): Response {
        return $this->render("ad/show.html.twig", [
            'ad' => $ad
        ]);
    }

    /**
     * Affiche et traite le formulaire de modif d'une voiture (protégé pour admin avec isGranted)
     *
     * Cover remplacé uniquement si un fichier a été envoyé pour le cover. L'ancien est supprimer. Images de galerie cochées sont supprimées, nouvelles ajoutées;
     * @param CarEntity $ad Voiture correspondant au slug fourni par #[MapEntity]
     * @param Request $request Requête HTTP contenant les données du formulaire
     * @param EntityManagerInterface $em Sert à enregistrer les modifications de l'annonce et ses images
     * @param FileUploader $uploader Upload des nouvelles images et suppression des anciennes si nécessaire
     * @return Response Redirection vers la page de l'annonce si succès, sinon affichage du formulaire avec erreurs
     */
    #[Route('/ads/{slug}/edit', name: "ads_edit")]
    #[IsGranted('ROLE_ADMIN')]
    public function edit(
        #[MapEntity(mapping: ['slug' => 'slug'])] CarEntity $ad,
        Request $request,
        EntityManagerInterface $em,
        FileUploader $uploader
    ): Response {
        $form = $this->createForm(CarType::class, $ad, [
            'is_edit' => true
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // Cover : remplacée seulement si un nouveau fichier est envoyé
            $coverFile = $form->get('coverFile')->getData();
            if ($coverFile) {
                $oldCover = $ad->getCover();
                $ad->setCover($uploader->upload($coverFile));
                $uploader->remove($oldCover); // supprime l'ancien fichier après le nouvel upload réussi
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

            $this->addFlash('success', 'Annonce modifiée !');


            return $this->redirectToRoute('ads_show', ['slug' => $ad->getSlug()]);
        }

        return $this->render('ad/edit.html.twig', [
            'form' => $form,
            'ad' => $ad
        ]);
    }

    /**
     * Supprime une annonce, sa galerie et ses fichiers images (admin uniquement).
     *
     * @param CarEntity $ad Annonce trouvée via son slug (404 si inexistante)
     * @param Request $request Requête POST contenant le jeton CSRF
     * @param EntityManagerInterface $em Sert à supprimer l'annonce en base
     * @param FileUploader $uploader Sert à supprimer les fichiers du disque
     *
     * @return Response Redirection vers la liste des annonces
     */
    #[Route('/ads/{slug}/delete', name: "ads_delete")]
    #[IsGranted('ROLE_ADMIN')]
    public function delete(
        #[MapEntity(mapping: ['slug' => 'slug'])] CarEntity $ad,
        EntityManagerInterface $em,
        FileUploader $uploader
    ): Response {
        $em->remove($ad);
        $em->flush();

        $uploader->remove($ad->getCover());
        foreach ($ad->getImages() as $image) {
            $uploader->remove($image->getFilename());
        }

        $this->addFlash('success', 'Annonce supprimée !');

        return $this->redirectToRoute('ads_index');
    }
}
