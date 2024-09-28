<?php

namespace App\Service;

readonly class FrontendService {
    public function formatNumber(float $number, ?int $round = null, ?float $multiplier = null): string
    {
        // Apply multiplier if provided
        if ($multiplier) {
            $number *= $multiplier;
        }

        // Determine the appropriate rounding based on the original number
        $roundingPrecision = $this->determineRoundingPrecision($number, $round);

        // Format the number using the determined precision
        return number_format($number, $roundingPrecision, ',', '.');
    }

    private function determineRoundingPrecision(float $number, ?int $round): int
    {
        if ($number > 100) {
            return $round ?? 0; // Default to 0 if not specified
        }

        return $round ?? 2; // Default to 2 for numbers less than or equal to 100
    }
}
