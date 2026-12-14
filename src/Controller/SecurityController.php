<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    /**
     * Affiche le formulaire de connexion.
     *
     * Le traitement du POST (vérification email + mot de passe) est intercepté par le firewall ;
     * cette action affiche seulement le formulaire, la dernière erreur et le dernier email saisi.
     *
     * @param AuthenticationUtils $authenticationUtils Fournit la dernière erreur et le dernier identifiant saisi
     *
     * @return Response Page HTML rendue depuis security/login.html.twig
     */
    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();

        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    /**
     * Route de déconnexion.
     *
     * Cette méthode n'est jamais exécutée : la requête est interceptée par la clé « logout »
     * du firewall, qui détruit la session puis redirige.
     *
     * @throws \LogicException Si la méthode est appelée (le firewall est mal configuré)
     */
    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }
}
