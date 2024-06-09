<?php

namespace App\Twig;

use App\Entity\User;
use App\Service\Calculator;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class AppExtension extends AbstractExtension
{
    private Calculator $calculator;

    public function __construct(Calculator $calculator)
    {
        $this->calculator = $calculator;
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('asssetIncreaseFormatted', [$this, 'getAssetIncreaseFormatted']),
            new TwigFunction('asssetIncrease', [$this, 'getAssetIncrease']),
            new TwigFunction('deltaAssetIncreaseFormatted', [$this, 'getDeltaAssetIncreaseFormatted']),
            new TwigFunction('deltaAssetIncrease', [$this, 'getDeltaAssetIncrease']),
            new TwigFunction('progress', [$this, 'getprogress']),
        ];
    }

    public function getProgress($desiredIncome)
    {
        return $this->calculator->getProgress($desiredIncome);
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