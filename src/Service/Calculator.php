<?php

namespace App\Service;
use App\Entity\User;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\User\UserInterface;

readonly class Calculator {
    public function __construct(private Security $security, private UserService $userService)
    {
    }

    public function getUser(): UserInterface|User
    {
        return $this->security->getUser();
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
        return 1 + $this->getUser()->getSalaryAdjustmentRate() / 100;
    }
    private function getInflationAdjustmentRateMultiplier(): float
    {
        return 1 + $this->getUser()->getInflationAdjustmentRate() / 100;
    }

    public function getProgress($desiredIncome = null): float
    {
        $user = $this->getUser();
        $generatedData = $this->generateDataForChart($user, $desiredIncome);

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
        $user = $this->getUser();
        $generatedData = $this->generateDataForChart($user);
        return count($generatedData['labels']) - $this->userService->getTimeSinceStart() - 1/* for current year*/;
    }

    public function generateDataForChart($user, $desiredIncome = null): array
    {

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

        if (!$monthlySavingsRate && ($this->getAssetGrowthAdjustmentRateMultiplier() <= $this->getInflationAdjustmentRateMultiplier())) { return $data; };

        $years = 0;
        $limitYears = 999;
        $currentAmount = 0;
        $startSavings = $startingAmount;
        $weightedAssetsGrowth = $this->userService->getWeightedAssetsGrowth();
        $weightedAssetsGrowthForSavingsRateAllocation = $this->userService->getWeightedAssetsGrowthForSavingsRateAllocation();
        $modifier = $this->getUser()->getSalaryAdjustmentRate() - $this->getUser()->getInflationAdjustmentRate();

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


    // by default get the yearly asset increase
    public function getAssetIncrease($divisor = 1, $idle = false): float
    {
        $savingsRateAdjustment = 0;
        if (!$idle) {
            $savingsRateAdjustment = $this->getUser()->getSavingsRate() / 100 * 12 / $divisor;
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