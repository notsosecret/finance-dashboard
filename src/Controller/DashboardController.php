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

    #[Route('/chart', name: 'app_dashboard_chart')]
    public function chart(ChartBuilderInterface $chartBuilder): Response
    {
        $chart = $chartBuilder->createChart(Chart::TYPE_LINE);

        $user = $this->getUser();
        assert($user instanceof User);
        $savingsRate = $user->getSavingsRate();
        $goalAmount = $user->getDesiredIncome() * 12 * 100 / 3;
        $currentNetworth = $user->getCurrentNetworth();

        $generatedData = $this->calculator->generateDataForChart($savingsRate,$currentNetworth, $goalAmount);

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

        $chart->setData([
            'labels' => $generatedData['labels'],
            'datasets' => [
                [
                    'label' => 'Savings',
                    'data' => $generatedData['savings']
                ] + $savingsColor,
                [
                    'label' => 'Total',
                    'data' => $generatedData['total']
                ] + $totalColor,
            ],
        ]);

        $chart->setOptions([
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'gridLines' => [
                        'display' => false
                    ],
                ],
            ],
        ]);

        return $this->render('dashboard/chart.html.twig', [
            'chart' => $chart,
        ]);
    }
}