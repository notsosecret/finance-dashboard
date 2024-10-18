<?php

namespace App\Service;

use Symfony\Component\Cache\Adapter\FilesystemAdapter;
use Symfony\Contracts\Cache\ItemInterface;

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
        $cache = new FilesystemAdapter();
        $keyParameters = ($desiredIncome ? strval($desiredIncome) : "default");
        $key = $this->userService->generateUserCacheKey("data") . $keyParameters;
        return $cache->get($key, function (ItemInterface $item) use ($desiredIncome): array {
            $item->expiresAfter(1);
            return $this->cachedGenerateDataForChart($desiredIncome);
        });
    }

    public function cachedGenerateDataForChart($desiredIncome = null): array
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

        if (!$monthlySavingsRate && ($this->getAssetGrowthAdjustmentRateMultiplier() <= $this->getInflationAdjustmentRateMultiplier())) {
            return $data;
        }

        $years = 0;
        $limitYears = 999;

        $assets = $this->userService->getAssetsForCalculation();
        $currentAmount = 0;
        while ($currentAmount  < $goalAmount) {
            $this->updateAssetsForYear($assets);
            $currentAmount = $this->calculateTotalAmount($assets);

            $years++;
            $data['total'][] = $currentAmount;
            $data['savings'][] = $startingAmount + ($monthlySavingsRate * pow(1 + $this->getModifier() / 100, $years)) * 12 * $years;
            $data['labels'][] = $currentYear + $years;
            if ($years > $limitYears) {
                break;
            }
        }

        return $data;
    }

    public function calculateEndAmountForYears(int $years, bool $overrideCashGrowthRate = false): float
    {
        $assets = $this->userService->getAssetsForCalculation($overrideCashGrowthRate);
        $currentAmount = 0;
        for ($year = 1; $year <= $years; $year++) {
            $this->updateAssetsForYear($assets);
            $currentAmount = $this->calculateTotalAmount($assets);
        }
        return $currentAmount;
    }

    private function updateAssetsForYear(array &$assets): void
    {
        $modifier = $this->getModifier();
        $savingsRate = $this->userService->getUser()->getSavingsRate();
        foreach ($assets as &$asset) {
            $asset['value'] = $asset['value'] * (1 + ($modifier + $asset['rate']) / 100);
            $asset['value'] += ($savingsRate / 100 * 12 * $asset['savingsRateAllocation'] / 100);
        }
    }

    private function calculateTotalAmount(array $assets): float
    {
        $totalAmount = 0;
        foreach ($assets as $asset) {
            $totalAmount += $asset['value'];
        }
        return $totalAmount;
    }

    public function getModifier(): ?string
    {

        return $this->userService->getUser()->getSalaryAdjustmentRate() - $this->userService->getUser()->getInflationAdjustmentRate();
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