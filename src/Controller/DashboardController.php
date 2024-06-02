<?php
namespace App\Controller;

use App\Entity\User;
use App\Service\Calculator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;

#[IsGranted('ROLE_USER')]
class DashboardController extends AbstractController
{
    public function __construct(private readonly Calculator $calculator)
    {
    }

    #[Route('/dashboard')]
    public function dashboard(): Response
    {
        return $this->render('dashboard/dashboard.html.twig', [

        ]);
    }

    #[Route('/profile')]
    public function profile(): Response
    {
        return $this->render('dashboard/profile.html.twig', [

        ]);
    }

    #[Route('/salary')]
    public function salary(): Response
    {
        return $this->render('dashboard/salary.html.twig', [

        ]);
    }

    #[Route('/overview', name: 'app_dashboard_overview')]
    public function overview(ChartBuilderInterface $chartBuilder): Response
    {
        $chart = $chartBuilder->createChart(Chart::TYPE_LINE);
        $progressChart = $chartBuilder->createChart(Chart::TYPE_BAR);

        $user = $this->getUser();
        assert($user instanceof User);
        $savingsRate = $user->getSavingsRate();
        $goalAmount = $user->getDesiredIncome() * 12 * 100 / 3.5;
        $currentNetworth = $user->getCurrentNetworth();
        $yearsSinceStarting = $user->getTimeSinceStart();

        $generatedData = $this->calculator->generateDataForChart($savingsRate,$currentNetworth, $goalAmount, $yearsSinceStarting);

        $savingsColor = [
            'fill' => true,
            'backgroundColor' => 'rgba(237, 100, 166, 0.25)',
            'borderColor' => 'rgba(237, 100, 166, 1)',
            'pointBackgroundColor' => 'rgba(237, 100, 166, 1)'
        ];

        $totalColor = [
            'fill' => true,
            'backgroundColor' => 'rgba(102, 126, 234, 0.25)',
            'borderColor' => 'rgba(102, 126, 234, 1)',
            'pointBackgroundColor' => 'rgba(102, 126, 234, 1)'
        ];

        $progressColor = [
            'fill' => true,
            'backgroundColor' => 'rgba(60, 179, 113, 0.50)',
            'borderColor' => 'rgba(60, 179, 113, 1)',
            'pointBackgroundColor' => 'rgba(60, 179, 113, 1)'
        ];

        $chart->setData([
            'labels' => $generatedData['labels'],
            'datasets' => [
                [
                    'label' => 'Savings',
                    'data' => $generatedData['savings']
                ] + $savingsColor,
                [
                    'label' => 'Total (Savings + Interest)',
                    'data' => $generatedData['total']
                ] + $totalColor,
            ],
        ]);

        $totalYears = count($generatedData['labels']);
        $progressDone = round($user->getTimeSinceStart() / $totalYears * 100);
        $progressLeft = 100 - $progressDone;

        $progressChart->setData([
            'labels' => ['Progress'],
            'datasets' => [
                [
                    'label' => '%',
                    'data' => [$progressDone]
                ] + $progressColor,
                [
                    'label' => '%',
                    'data' => [$progressLeft]
                ] + $savingsColor,
            ],
        ]);

        $progressChart->setOptions([
            'maintainAspectRatio' => false,
            'animation' => false,
            'indexAxis' => 'y',
            'plugins' => [
                'legend' => [
                    'display' => false
                ],
            ],
            'scales' => [
                'x' => [
                    'stacked' => true,
                ],
                'y' => [
                    'stacked' => true,
                ]
            ]
        ]);

        $chart->setOptions([
            'maintainAspectRatio' => false,
            'animation' => false,
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'gridLines' => [
                        'display' => false
                    ],
                ],
            ],
        ]);

        return $this->render('dashboard/overview.html.twig', [
            'chart' => $chart,
            'progressChart' => $progressChart,
            'yearsToGoal' => count($generatedData['labels']) - $user->getTimeSinceStart(),
        ]);
    }
}