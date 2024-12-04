<?php

namespace App\Service;

use Symfony\Contracts\Translation\TranslatorInterface;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;

readonly class ChartService
{
    public function __construct(
        private Calculator $calculator,
        private TranslatorInterface $translator
    ) {}

    public function generateProgressChart(ChartBuilderInterface $chartBuilder): Chart
    {
        $progressChart = $chartBuilder->createChart(Chart::TYPE_BAR);

        // Get the progress values
        $progressDone = $this->calculator->getProgress();
        $progressLeft = 100 - $progressDone;

        // Set data for the progress chart
        $progressChart->setData([
            'labels' => [$this->translator->trans('Progress') . ' ' . $progressDone . ' %'],
            'datasets' => [
                $this->createDataset('%', [$progressDone], 'rgba(34, 197, 94, 1)', true, 'rgba(34, 197, 94, 1)'),
                $this->createDataset('%', [$progressLeft], 'rgba(237, 100, 166, 1)', true, 'rgba(237, 100, 166, 1)'),
            ],
        ]);

        // Set options for the progress chart
        $progressChart->setOptions($this->getProgressChartOptions());

        return $progressChart;
    }

    public function generateOverviewChart(ChartBuilderInterface $chartBuilder): Chart
    {
        $overviewChart = $chartBuilder->createChart(Chart::TYPE_LINE);
        $generatedData = $this->calculator->generateDataForChart();

        // Set data for the overview chart
        $overviewChart->setData([
            'labels' => $generatedData['labels'],
            'datasets' => [
                $this->createDataset($this->translator->trans('Savings'), $generatedData['savings'], 'rgba(237, 100, 166, 1)', true, 'rgba(237, 100, 166, 0.25)'),
                $this->createDataset($this->translator->trans('Total (Savings + Interest)'), $generatedData['total'], 'rgba(102, 126, 234, 1)', true, 'rgba(102, 126, 234, 0.25)'),
            ],
        ]);

        // Set options for the overview chart
        $overviewChart->setOptions($this->getOverviewChartOptions());

        return $overviewChart;
    }

    private function createDataset(string $label, array $data, string $borderColor, bool $fill = false, string $backgroundColor = null): array
    {
        return [
            'label' => $label,
            'data' => $data,
            'borderColor' => $borderColor,
            'fill' => $fill,
            'backgroundColor' => $backgroundColor,
        ];
    }

    private function getProgressChartOptions(): array
    {
        return [
            'maintainAspectRatio' => false,
            'animation' => false,
            'indexAxis' => 'y',
            'plugins' => [
                'legend' => ['display' => false],
                'tooltip' => ['enabled' => false],
            ],
            'scales' => [
                'x' => [
                    'stacked' => true,
                    'ticks' => ['color' => '#fff'],
                ],
                'y' => [
                    'stacked' => true,
                    'ticks' => ['color' => '#fff'],
                ],
            ],
        ];
    }

    private function getOverviewChartOptions(): array
    {
        return [
            'color' => '#fff',
            'maintainAspectRatio' => false,
            'animation' => false,
            'scales' => [
                'y' => [
                    'ticks' => ['color' => '#fff'],
                ],
                'x' => [
                    'ticks' => ['color' => '#fff'],
                ],
            ],
        ];
    }
}
