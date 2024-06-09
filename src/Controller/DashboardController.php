<?php
namespace App\Controller;

use App\Entity\User;
use App\Service\Calculator;
use App\Service\ChartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;

#[IsGranted('ROLE_USER')]
#[Route('/dashboard')]
class DashboardController extends AbstractController
{
    public function __construct(private readonly Calculator $calculator, private readonly ChartService $chartService)
    {
    }

    #[Route('/dashboard', name: 'app_dashboard_dashboard')]
    public function dashboard(): Response
    {
        return $this->render('dashboard/dashboard.html.twig', [

        ]);
    }

    #[Route('/profile', name: 'app_dashboard_profile')]
    public function profile(): Response
    {
        return $this->render('dashboard/profile.html.twig', [

        ]);
    }

    #[Route('/salary', name: 'app_dashboard_salary')]
    public function salary(): Response
    {
        return $this->render('dashboard/salary.html.twig', [

        ]);
    }

    #[Route('/assets', name: 'app_dashboard_assets')]
    public function assets(): Response
    {
        return $this->render('dashboard/assets.html.twig', [

        ]);
    }

    #[Route('/overview', name: 'app_dashboard_overview')]
    public function overview(ChartBuilderInterface $chartBuilder): Response
    {
        $user = $this->getUser();
        assert($user instanceof User);

        $chart = $this->chartService->generateChart($chartBuilder);
        $progressChart = $this->chartService->generateProgressChart($chartBuilder);

        return $this->render('dashboard/overview.html.twig', [
            'chart' => $chart,
            'progressChart' => $progressChart,
            'yearsToGoal' => $this->calculator->getYearsToGoal(),
            'progress' => $this->calculator->getProgress()
        ]);
    }
}