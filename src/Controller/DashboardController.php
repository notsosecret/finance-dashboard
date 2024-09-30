<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
#[Route('/dashboard')]
class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard_dashboard')]
    public function dashboard(): Response
    {
        return $this->render('dashboard/dashboard.html.twig');
    }

    #[Route('/profile', name: 'app_dashboard_profile')]
    public function profile(): Response
    {
        return $this->render('dashboard/profile.html.twig');
    }

    #[Route('/salary', name: 'app_dashboard_salary')]
    public function salary(): Response
    {
        return $this->render('dashboard/salary.html.twig');
    }

    #[Route('/assets', name: 'app_dashboard_assets')]
    public function assets(): Response
    {
        return $this->render('dashboard/assets.html.twig');
    }

    #[Route('/recommendations', name: 'app_dashboard_recommendations')]
    public function recommendations(): Response
    {
        return $this->render('dashboard/recommendations.html.twig');
    }

    #[Route('/overview', name: 'app_dashboard_overview')]
    public function overview(): Response
    {
        if(!$this->getUser()->isWizardCompleted()) {
            return $this->redirectToRoute('app_wizard_start');
        }
        return $this->render('dashboard/overview.html.twig');
    }
}