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
#[Route('/dashboard')]
class DashboardController extends AbstractController
{
    public function __construct(private readonly Calculator $calculator)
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
        $chart = $chartBuilder->createChart(Chart::TYPE_LINE);
        $progressChart = $chartBuilder->createChart(Chart::TYPE_BAR);

        $user = $this->getUser();
        assert($user instanceof User);
        $savingsRate = $user->getSavingsRate();
        $goalAmount = $user->getDesiredIncome() * 12 * 100 / $user->getSafeWithdrawalRate();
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

        $progressLeftColor = [
            'fill' => true,
            'backgroundColor' => 'rgba(237, 100, 166, 1)'
        ];

        $progressDoneColor = [
            'fill' => true,
            'backgroundColor' => 'rgba(34, 197, 94, 1)'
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
            'labels' => ['Progress ' . $progressDone . ' %'],
            'datasets' => [
                [
                    'label' => '%',
                    'data' => [$progressDone]
                ] + $progressDoneColor,
                [
                    'label' => '%',
                    'data' => [$progressLeft]
                ] + $progressLeftColor,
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
                'tooltip' => [
                    'enabled' => false
                ],
            ],
            'scales' => [
                'x' => [
                    'stacked' => true,
                    'ticks' => [
                        'color' => '#fff'
                    ]
                ],
                'y' => [
                    'stacked' => true,
                    'ticks' => [
                        'color' => '#fff'
                    ]
                ]
            ]
        ]);

        $chart->setOptions([
            'color' => '#fff',
            'maintainAspectRatio' => false,
            'animation' => false,
            'scales' => [
                'y' => [
                    'ticks' => [
                        'color' => '#fff'
                    ]
                ],
                'x' => [
                    'ticks' => [
                        'color' => '#fff'
                    ]
                ],
            ],
        ]);

        return $this->render('dashboard/overview.html.twig', [
            'chart' => $chart,
            'progressChart' => $progressChart,
            'yearsToGoal' => count($generatedData['labels']) - $user->getTimeSinceStart() - 1, //for the current year
            'progress' => $progressDone
        ]);
    }
}