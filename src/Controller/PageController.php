<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PageController extends AbstractController
{
    #[Route('/a-propos', name: 'page_apropos')]
    public function a_propos(): Response
    {
        return new Response ('Page à propos');
    }

    #[Route('/contact', name: 'page_contact')]
    public function contact(): Response
    {
        return $this->render('page/contact.html.twig', []);
    }

    #[Route('/services', name: 'page_services')]
    public function services(): JsonResponse
    {
        return $this->json([
            'Services'
        ]);
    }

    
}
