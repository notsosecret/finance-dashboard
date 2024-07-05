<?php

namespace App\Twig;

use App\Service\Calculator;
use App\Service\FrontendService;
use App\Service\UserService;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class AppExtension extends AbstractExtension
{
    private Calculator $calculator;
    private UserService $userService;
    private FrontendService $frontendService;

    public function __construct(Calculator $calculator, UserService $userService, FrontendService $frontendService)
    {
        $this->calculator = $calculator;
        $this->userService = $userService;
        $this->frontendService = $frontendService;
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('assetIncrease', [$this, 'getAssetIncrease']),
            new TwigFunction('deltaAssetIncrease', [$this, 'getDeltaAssetIncrease']),
            new TwigFunction('formatNumber', [$this, 'getFormatNumber']),
            new TwigFunction('progress', [$this, 'getProgress']),
            new TwigFunction('yearsToGoal', [$this, 'getYearsToGoal']),
            new TwigFunction('assetsValue', [$this, 'getAssetsValue']),
            new TwigFunction('weightedAssetsGrowth', [$this, 'getWeightedAssetsGrowth']),
            new TwigFunction('opportunityCosts', [$this, 'getOpportunityCosts']),
            new TwigFunction('opportunityCostsForYears', [$this, 'getOpportunityCostsForYears']),
        ];
    }

    public function getProgress($desiredIncome = null)
    {
        return $this->calculator->getProgress($desiredIncome);
    }

    public function getYearsToGoal()
    {
        return $this->calculator->getYearsToGoal();
    }

    public function getOpportunityCosts($divisor = 1): float|int
    {
        return $this->userService->getOpportunityCosts($divisor);
    }

    public function getOpportunityCostsForYears($years = 1): float|int
    {
        return $this->userService->getOpportunityCostsForYears($years);
    }

    public function getAssetsValue()
    {
        return $this->userService->getAssetsValue();
    }

    public function getWeightedAssetsGrowth()
    {
        return $this->userService->getWeightedAssetsGrowth();
    }

    public function getAssetIncreaseFormatted($divisor = null, $idle = null, $round = null): string
    {
        return $this->calculator->getFormattedAssetIncrease($divisor, $idle, $round);
    }

    public function getDeltaAssetIncreaseFormatted($divisor = null, $idle = null, $round = null): string
    {
        return $this->calculator->getFormattedDeltaAssetIncrease($divisor, $idle, $round);
    }
    public function getAssetIncrease($divisor = null, $idle = null): string
    {
        return $this->calculator->getAssetIncrease($divisor, $idle);
    }

    public function getDeltaAssetIncrease($divisor = null, $idle = null): string
    {
        return $this->calculator->getDeltaAssetIncrease($divisor, $idle);
    }

    public function getFormatNumber($number = null, $round = null, $multiplier = null): string
    {
        return $this->frontendService->formatNumber($number, $round, $multiplier);
    }
}