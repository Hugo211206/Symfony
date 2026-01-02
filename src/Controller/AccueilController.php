<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AccueilController extends AbstractController
{
    #[Route('/accueil', name: 'app_accueil')]
public function index(): Response
{
    $user = $this->getUser();

    return $this->render('accueil/index.html.twig', [
        'titre' => "Bienvenue sur mon Blog",
        'user' => $user,
        'date' => new \DateTime(),
    ]);
}
}
