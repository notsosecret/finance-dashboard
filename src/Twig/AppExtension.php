<?php

namespace App\Twig;

use App\Service\Calculator;
use App\Service\UserService;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class AppExtension extends AbstractExtension
{
    private Calculator $calculator;
    private UserService $userService;

    public function __construct(Calculator $calculator, UserService $userService)
    {
        $this->calculator = $calculator;
        $this->userService = $userService;
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('asssetIncreaseFormatted', [$this, 'getAssetIncreaseFormatted']),
            new TwigFunction('asssetIncrease', [$this, 'getAssetIncrease']),
            new TwigFunction('deltaAssetIncreaseFormatted', [$this, 'getDeltaAssetIncreaseFormatted']),
            new TwigFunction('deltaAssetIncrease', [$this, 'getDeltaAssetIncrease']),
            new TwigFunction('progress', [$this, 'getProgress']),
            new TwigFunction('assetsValue', [$this, 'getAssetsValue']),
        ];
    }

    public function getProgress($desiredIncome)
    {
        return $this->calculator->getProgress($desiredIncome);
    }

    public function getAssetsValue()
    {
        return $this->userService->getAssetsValue();
    }

    public function getAssetIncreaseFormatted($divisor = null, $idle = null, $round = null): string
    {
        return $this->calculator->getFormattedAssetIncrease($divisor, $idle, $round);
    }

    public function getDeltaAssetIncreaseFormatted($divisor = null, $idle = null, $round = null): string
    {
        return $this->calculator->getFormattedDeltaAssetIncrease($divisor, $idle, $round);
    }
    public function getAssetIncrease($divisor = null, $idle = null, $round = null): string
    {
        return $this->calculator->getAssetIncrease($divisor, $idle, $round);
    }

    public function getDeltaAssetIncrease($divisor = null, $idle = null, $round = null): string
    {
        return $this->calculator->getDeltaAssetIncrease($divisor, $idle, $round);
    }
}