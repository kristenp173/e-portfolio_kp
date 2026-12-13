<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class InscriptionController extends AbstractController
{
    #[Route('/inscription', name: 'app_inscription', methods: ['GET', 'POST'])]
    public function index(Request $request): Response
    {
        if ($request->isMethod('POST')) {
            if (!$this->isCsrfTokenValid('inscription', $request->request->get('_token'))) {
                $this->addFlash('danger', 'Formulaire expiré, recommencez.');
                return $this->redirectToRoute('app_inscription');
            }

            $nom   = trim($request->request->get('nom', ''));
            $email = trim($request->request->get('email', ''));

            if ($nom === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->addFlash('danger', 'Merci d\'indiquer votre nom et une adresse email valide.');
            } else {
                $request->getSession()->set('cv_autorise', true);
                $this->addFlash('success', 'Merci ' . $nom . ' ! Vous pouvez maintenant télécharger mon CV.');
            }
            return $this->redirectToRoute('app_inscription');
        }

        return $this->render('inscription/index.html.twig', [
            'cv_autorise' => $request->getSession()->get('cv_autorise', false),
        ]);
    }

    #[Route('/cv/telecharger/{format}', name: 'app_cv_telecharger', requirements: ['format' => 'pdf|docx'])]
    public function telecharger(string $format, Request $request): Response
    {
        if (!$request->getSession()->get('cv_autorise')) {
            $this->addFlash('warning', 'Inscrivez-vous d\'abord pour télécharger mon CV.');
            return $this->redirectToRoute('app_inscription');
        }

        $fichier = $this->getParameter('kernel.project_dir') . '/documents/CV_Kristen_PERREY.' . $format;
        return $this->file($fichier);
    }
}
