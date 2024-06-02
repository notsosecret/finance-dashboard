<?php

namespace App\Service;
use DateTime;

class Calculator {
    public function generateDataForChart($monthlySavingsRate, $currentNetworth, $goalAmount, $yearsSinceStarting): array
    {
        $currentYear = intval(date('Y'));
        for($i = $yearsSinceStarting; $i > 0; $i--) {
            $data['savings'][] = $currentNetworth - ($currentNetworth / $yearsSinceStarting * $i);
            $data['total'][] =  $currentNetworth - ($currentNetworth / $yearsSinceStarting * $i);
            $data['labels'][] = $currentYear-$i;
        }

        $data['savings'][] = $currentNetworth;
        $data['total'][] =  $currentNetworth;
        $data['labels'][] = $currentYear;

        if (!$monthlySavingsRate) { return $data; };

        $savingsRateYearlyIncrease = 1.05;

        $currentSavings = 0;
        $years = 0;
        $yearlyInterestRate = 7 / 100;
        while ($currentSavings < ($goalAmount - $currentNetworth)) {
            $currentSavings += intval($monthlySavingsRate * 12 * $savingsRateYearlyIncrease); // Add monthly savings
            $currentSavings += intval($currentSavings * $yearlyInterestRate); // Add interest
            $years++;
            $data['savings'][] = intval($monthlySavingsRate * 12 * $years * $savingsRateYearlyIncrease) + $currentNetworth;
            $data['total'][] = $currentSavings + $currentNetworth;
            $data['labels'][] = $currentYear + $years;
        }

        return $data;
    }

    public function getProgress() {

    }

}