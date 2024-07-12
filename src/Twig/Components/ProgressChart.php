<?php

namespace App\Twig\Components;

use App\Service\ChartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class ProgressChart extends AbstractController
{
    use DefaultActionTrait;

    public function __construct(
        private readonly ChartService $chartService,
        private readonly ChartBuilderInterface $chartBuilder
    )
    {
    }

    #[LiveAction]
    public function getChart(): Chart
    {
        return $this->chartService->generateProgressChart($this->chartBuilder);
    }


}
