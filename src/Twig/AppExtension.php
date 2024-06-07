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
            new TwigFunction('asssetIncrease', [$this, 'getAssetIncrease']),
            new TwigFunction('deltaAssetIncrease', [$this, 'getDeltaAssetIncrease']),
        ];
    }

    public function getAssetIncrease($divisor = null, $idle = null, $round = null): string
    {
        return $this->calculator->getFormattedAssetIncrease($divisor, $idle, $round);
    }

    public function getDeltaAssetIncrease($divisor = null, $idle = null, $round = null): string
    {
        return $this->calculator->getFormattedDeltaAssetIncrease($divisor, $idle, $round);
    }
}