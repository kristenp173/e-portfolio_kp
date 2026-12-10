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
                'titre' => 'Le judo',
                'image' => 'loisir1.jpg',
                'texte' => 'Je fais du judo en club depuis 3 ans sur une fréquence de 3 fois par semaine',
            ],
            [
                'titre' => 'Etre avec mes amis',
                'image' => 'loisir2.jpg',
                'texte' => 'J\'aime passer du bon temps avec mes amis',
            ],
            [
                'titre' => 'Les voyages',
                'image' => 'loisir3.jpg',
                'texte' => 'Mon prochain projet : aller en Corée du Sud à l\'occasion des JMJ',
            ],
        ];
        return $this->render('home/loisirs.html.twig', [
            'loisirs' => $loisirs,
        ]);
    }

}
