<?php

namespace App\Service;

readonly class Calculator {
    public function __construct(private UserService $userService)
    {
    }

    private function getAssetGrowthAdjustmentRateMultiplier(): float
    {
        return 1 + $this->getAssetGrowthAdjustmentRate();
    }

    public function getAssetGrowthAdjustmentRate(): float
    {
        return $this->userService->getWeightedAssetsGrowth() / 100;
    }

    private function getSalaryAdjustmentRateMultiplier(): float
    {
        return 1 + $this->userService->getUser()->getSalaryAdjustmentRate() / 100;
    }
    private function getInflationAdjustmentRateMultiplier(): float
    {
        return 1 + $this->userService->getUser()->getInflationAdjustmentRate() / 100;
    }

    public function getProgress($desiredIncome = null): int|float
    {
        $generatedData = $this->generateDataForChart($desiredIncome);

        $totalYears = count($generatedData['labels'])-1;
        if ($totalYears === 0) {
            $progressDone = 0;
        } else {
            $progressDone = round($this->userService->getTimeSinceStart() / $totalYears * 100);
        }
        return $progressDone;
    }

    public function getYearsToGoal(): ?int
    {
        $generatedData = $this->generateDataForChart();
        return count($generatedData['labels']) - $this->userService->getTimeSinceStart() - 1/* for current year*/;
    }

    public function generateDataForChart($desiredIncome = null): array
    {
        $user = $this->userService->getUser();
        $monthlySavingsRate = $this->userService->getTotalMonthlySavingsRateForAssets() / 100;
        $goalAmount = ($desiredIncome ?? $user->getDesiredIncome()) / 100 * 12 * 100 / $user->getSafeWithdrawalRate();
        $startingAmount = $this->userService->getAssetsValue();
        $yearsSinceStarting = $this->userService->getTimeSinceStart();

        $currentYear = intval(date('Y'));
        for($i = $yearsSinceStarting; $i > 0; $i--) {
            $data['savings'][] = $startingAmount - ($startingAmount / $yearsSinceStarting * $i);
            $data['total'][] =  $startingAmount - ($startingAmount / $yearsSinceStarting * $i);
            $data['labels'][] = $currentYear-$i;
        }

        $data['savings'][] = $startingAmount;
        $data['total'][] =  $startingAmount;
        $data['labels'][] = $currentYear;

        if (!$monthlySavingsRate && ($this->getAssetGrowthAdjustmentRateMultiplier() <= $this->getInflationAdjustmentRateMultiplier())) { return $data; }

        $years = 0;
        $limitYears = 999;
        $currentAmount = 0;
        $startSavings = $startingAmount;
        // TODO: growth rate has to change each year
        $weightedAssetsGrowth = $this->userService->getWeightedAssetsGrowth();
        $weightedAssetsGrowthForSavingsRateAllocation = $this->userService->getWeightedAssetsGrowthForSavingsRateAllocation();
        $modifier = $this->userService->getUser()->getSalaryAdjustmentRate() - $this->userService->getUser()->getInflationAdjustmentRate();

        while ($currentAmount + $startingAmount < $goalAmount) {
            // Calculate the currently set assets
            $startingAmount = $startingAmount * (1 + ($modifier + $weightedAssetsGrowth) / 100);
            // Calculate the future savings rates
            $currentAmount =
                ($currentAmount + $monthlySavingsRate * 12) * (1 + ($modifier + $weightedAssetsGrowthForSavingsRateAllocation) / 100);

            $years++;
            $data['total'][] = $startingAmount + $currentAmount;
            $data['savings'][] = $startSavings + ($monthlySavingsRate * pow(1 + $modifier / 100, $years)) * 12 * $years;
            $data['labels'][] = $currentYear + $years;
            if ($years > $limitYears) {break;}
        }

        return $data;
    }

    public function calculateEndAmountForYears(int $years, bool $overrideCashGrowthRate = false): float
    {
        $user = $this->userService->getUser();
        $monthlySavingsRate = $this->userService->getTotalMonthlySavingsRateForAssets() / 100;
        $startingAmount = $this->userService->getAssetsValue();

        $currentAmount = 0;
        $weightedAssetsGrowth = $this->userService->getWeightedAssetsGrowth($overrideCashGrowthRate);
        $weightedAssetsGrowthForSavingsRateAllocation = $this->userService->getWeightedAssetsGrowthForSavingsRateAllocation();
        $modifier = $user->getSalaryAdjustmentRate() - $user->getInflationAdjustmentRate();

        for ($year = 1; $year <= $years; $year++) {
            // Grow the starting assets
            $startingAmount = $startingAmount * (1 + ($modifier + $weightedAssetsGrowth) / 100);

            // Accumulate savings with growth applied to the savings rate
            $currentAmount = ($currentAmount + $monthlySavingsRate * 12) * (1 + ($modifier + $weightedAssetsGrowthForSavingsRateAllocation) / 100);
        }

        return $startingAmount + $currentAmount;
    }

    public function getOpportunityCostsForYears($years = 1): float|int
    {
        $withCash = $this->calculateEndAmountForYears($years);
        $overrideCash = $this->calculateEndAmountForYears($years, true);

        return $overrideCash - $withCash;
    }

    // by default get the yearly asset increase
    public function getAssetIncrease($divisor = 1, $idle = false): float
    {
        $savingsRateAdjustment = 0;
        if (!$idle) {
            $savingsRateAdjustment = $this->userService->getUser()->getSavingsRate() / 100 * 12 / $divisor;
        }
        return $this->userService->getAssetsValue() * $this->getAssetGrowthAdjustmentRate() / $divisor + $savingsRateAdjustment;
    }

    // by default get the yearly asset increase
    public function getDeltaAssetIncrease($divisor = 1, $idle = false): float
    {
        return $this->getAssetIncrease($divisor, $idle) * $this->getAssetGrowthAdjustmentRate() / $divisor;
    }

    public function getIncomeNotInflationAdjusted(int $income, int $years): float
    {
        return $income * pow($this->getInflationAdjustmentRateMultiplier(), $years);
    }
}