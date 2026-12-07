<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }

    #[Route('/loisirs', name: 'app_loisirs')]
    public function loisir(): Response
    {
        $loisirs = [
            [
                'titre' => 'La photographie',
                'image' => 'loisir1.jpg',
                'texte' => 'Je photographie des paysages depuis 3 ans.',
            ],
            [
                'titre' => 'Le volley-ball',
                'image' => 'loisir2.jpg',
                'texte' => 'Je joue en club le mercredi soir.',
            ],
            [
                'titre' => 'Les voyages',
                'image' => 'loisir3.jpg',
                'texte' => 'Mon prochain projet : découvrir le Japon.',
            ],
        ];
        return $this->render('home/loisirs.html.twig', [
            'loisirs' => $loisirs,
        ]);
    }

}
