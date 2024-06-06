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

    public function getAssetIncrease($divisor = 1, $idle = false): float|int
    {
        return $this->calculator->getAssetIncrease($divisor, $idle);
    }

    public function getDeltaAssetIncrease($divisor = 1, $idle = false): float|int
    {
        return $this->calculator->getDeltaAssetIncrease($divisor, $idle);
    }
}