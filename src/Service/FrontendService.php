<?php

namespace App\Service;

readonly class FrontendService {
    public function formatNumber($number, $round, $multiplier): string
    {
        $originalNumber = $number;
        if ($multiplier){
            $number = $number * $multiplier;
        }
        if ($originalNumber > 100) {
            $returnValue = number_format($number, $round ?? 0, ',', '.');
        } elseif ($originalNumber < 1) {
            $returnValue = number_format($number, $round ?? 2, ',', '.');
        } else {
            $returnValue = number_format($number, $round ?? 2, ',', '.');
        }
        return $returnValue;
    }
}