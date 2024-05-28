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

    public function generateDataForChart($monthlySavingsRate, $goalAmount, $yearlyInterestRate): array
    {
        $data = [
            'savings' => [],
            'total' => [],
            'labels' => [],
        ];

        $currentSavings = 0;
        $years = 0;
        $yearlyInterestRate = $yearlyInterestRate / 100;
        while ($currentSavings < $goalAmount) {
            $currentSavings += intval($monthlySavingsRate * 12); // Add monthly savings
            $currentSavings += intval($currentSavings * $yearlyInterestRate); // Add interest
            $years++;
            $data['savings'][] = intval($monthlySavingsRate * 12 * $years);
            $data['total'][] = intval($currentSavings);
            $data['labels'][] = $years;
        }

        return $data;
    }

}