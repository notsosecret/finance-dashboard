<?php

namespace App\Service;
use App\Entity\User;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;

readonly class ChartService {

    public function __construct(
        private Security   $security,
        private Calculator $calculator,
        private UserService $userService,
        private TranslatorInterface $translator
    )
    {
    }

    public function getUser(): UserInterface|User
    {
        return $this->security->getUser();
    }

    public function generateProgressChart(ChartBuilderInterface $chartBuilder): Chart
    {
        $progressChart = $chartBuilder->createChart(Chart::TYPE_BAR);

        $progressLeftColor = [
            'fill' => true,
            'backgroundColor' => 'rgba(237, 100, 166, 1)'
        ];

        $progressDoneColor = [
            'fill' => true,
            'backgroundColor' => 'rgba(34, 197, 94, 1)'
        ];
        $user = $this->getUser();
        $generatedData = $this->calculator->generateDataForChart($user);

        $totalYears = count($generatedData['labels'])-1;
        if ($totalYears === 0) {
            $progressDone = 0;
        } else {
            $progressDone = round($this->userService->getTimeSinceStart() / $totalYears * 100);
        }
        $progressLeft = 100 - $progressDone;

        $progressChart->setData([
            'labels' => [$this->translator->trans('Progress') . ' ' . $progressDone . ' %'],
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
            'animation' => true,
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

        return $progressChart;
    }

    public function generateOverviewChart(ChartBuilderInterface $chartBuilder): Chart
    {

        $overviewChart = $chartBuilder->createChart(Chart::TYPE_LINE);

        $user = $this->getUser();

        $generatedData = $this->calculator->generateDataForChart($user);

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

        $overviewChart->setData([
            'labels' => $generatedData['labels'],
            'datasets' => [
                [
                    'label' => $this->translator->trans('Savings'),
                    'data' => $generatedData['savings']
                ] + $savingsColor,
                [
                    'label' => $this->translator->trans('Total (Savings + Interest)'),
                    'data' => $generatedData['total']
                ] + $totalColor,
            ],
        ]);

        $overviewChart->setOptions([
            'color' => '#fff',
            'maintainAspectRatio' => false,
            'animation' => true,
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

        return $overviewChart;
    }
}