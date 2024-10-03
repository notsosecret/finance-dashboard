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

        $assets = [];
        foreach ($this->userService->getAssets() as $asset) {
            $assets[] = ['value' => $asset->getValue() / 100, 'rate' => $this->userService->matchAssetTypeToGrowth($asset), 'savingsRateAllocation' => $asset->getSavingsRateAllocation()];
        }
        $modifier = $this->userService->getUser()->getSalaryAdjustmentRate() - $this->userService->getUser()->getInflationAdjustmentRate();

        $currentAmount = 0;
        while ($currentAmount  < $goalAmount) {
            $currentAmount = 0;
            foreach($assets as &$asset) {
                $asset['value'] = $asset['value'] * (1 + ($modifier + $asset['rate']) / 100);
                $asset['value'] = $asset['value'] + ($user->getSavingsRate() / 100 * 12 * $asset['savingsRateAllocation'] / 100);
                $currentAmount = $currentAmount + $asset['value'];
            }

            $years++;
            $data['total'][] = $currentAmount;
            $data['savings'][] = $startingAmount + ($monthlySavingsRate * pow(1 + $modifier / 100, $years)) * 12 * $years;
            $data['labels'][] = $currentYear + $years;
            if ($years > $limitYears) {break;}
        }

        return $data;
    }

    public function calculateEndAmountForYears(int $years, bool $overrideCashGrowthRate = false): float
    {
        $user = $this->userService->getUser();
        $startingAmount = $this->userService->getAssetsValue();

        $assets = [];
        foreach ($this->userService->getAssets() as $asset) {
            $assets[] = ['value' => $asset->getValue() / 100, 'rate' => $this->userService->matchAssetTypeToGrowth($asset, $overrideCashGrowthRate), 'savingsRateAllocation' => $asset->getSavingsRateAllocation()];
        }
        $modifier = $user->getSalaryAdjustmentRate() - $user->getInflationAdjustmentRate();

        $currentAmount = 0;
        for ($year = 1; $year <= $years; $year++) {
            $currentAmount = 0;
            foreach($assets as &$asset) {
                $asset['value'] = $asset['value'] * (1 + ($modifier + $asset['rate']) / 100);
                $asset['value'] = $asset['value'] + ($user->getSavingsRate() / 100 * 12 * $asset['savingsRateAllocation'] / 100);
                $currentAmount = $currentAmount + $asset['value'];
            }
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