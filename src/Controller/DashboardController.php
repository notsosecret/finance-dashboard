<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard')]
    public function dashboard(): Response
    {

        return $this->render('dashboard/dashboard.html.twig', [
            'numberOfStarships' => null,
            'myShip' => null,
        ]);
    }

    #[Route('/dashboard/login')]
    public function login(): Response
    {

        return $this->render('dashboard/login.html.twig', [
            'numberOfStarships' => null,
            'myShip' => null,
        ]);
    }
}