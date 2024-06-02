<?php

namespace App\Service;
use App\Entity\User;
use DateTime;

class Calculator {
    private function getAssetGrowthAdjustmentRateMultiplier(User $user): float
    {
        return 1 + $user->getAssetGrowthAdjustmentRate() / 100;
    }
    private function getSalaryAdjustmentRateMultiplier(User $user): float
    {
        return 1 + $user->getSalaryAdjustmentRate() / 100;
    }
    private function getInflationAdjustmentRateMultiplier(User $user): float
    {
        return 1 + $user->getInflationAdjustmentRate() / 100;
    }
    public function generateDataForChart($monthlySavingsRate, $currentNetworth, $goalAmount, $yearsSinceStarting, $user): array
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

        $savingsRateYearlyIncrease = $this->getSalaryAdjustmentRateMultiplier($user);

        $currentSavings = 0;
        $years = 0;
        $yearlyInterestRate = $this->getAssetGrowthAdjustmentRateMultiplier($user) - $this->getInflationAdjustmentRateMultiplier($user);
        $limitYears = 999;
        while ($currentSavings < ($goalAmount - $currentNetworth)) {
            $currentSavings += intval($monthlySavingsRate * 12 * $savingsRateYearlyIncrease); // Add monthly savings
            $currentSavings += intval($currentSavings * $yearlyInterestRate); // Add interest
            $years++;
            $data['savings'][] = intval($monthlySavingsRate * 12 * $years * $savingsRateYearlyIncrease) + $currentNetworth;
            $data['total'][] = $currentSavings + $currentNetworth;
            $data['labels'][] = $currentYear + $years;
            if ($years > $limitYears) {break;}
        }

        return $data;
    }
}