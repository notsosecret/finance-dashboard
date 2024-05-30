<?php

namespace App\Service;
use DateTime;

class Calculator {
    public function calculateEndDate($monthlySavingsRate, $goalAmount, $yearlyInterestRate): DateTime
    {
        $currentSavings = 0;
        $months = 0;
        $monthlyInterestRate = $yearlyInterestRate / 12 / 100;
        $startDate = new DateTime();

        while ($currentSavings < $goalAmount) {
            $currentSavings += $monthlySavingsRate; // Add monthly savings
            $currentSavings += $currentSavings * $monthlyInterestRate; // Add interest
            $months++;
        }

        // Calculate end date
        $endDate = clone $startDate;
        $endDate->modify("+$months months");

        return $endDate;
    }

    public function generateDataForChart($monthlySavingsRate, $currentNetworth, $goalAmount): array
    {
        $data = [
            'savings' => [$currentNetworth],
            'total' => [$currentNetworth],
            'labels' => [0],
        ];

        $currentSavings = 0;
        $years = 0;
        $yearlyInterestRate = 8 / 100;
        while ($currentSavings < ($goalAmount - $currentNetworth)) {
            $currentSavings += intval($monthlySavingsRate * 12); // Add monthly savings
            $currentSavings += intval($currentSavings * $yearlyInterestRate); // Add interest
            $years++;
            $data['savings'][] = intval($monthlySavingsRate * 12 * $years) + $currentNetworth;
            $data['total'][] = $currentSavings + $currentNetworth;
            $data['labels'][] = $years;
        }

        return $data;
    }

}