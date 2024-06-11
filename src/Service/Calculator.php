<?php

namespace App\Service;
use App\Entity\User;
use App\Repository\AssetRepository;
use App\Service\UserService;
use Symfony\Bundle\SecurityBundle\Security;

readonly class Calculator {
    public function __construct(private Security $security, private AssetRepository $assetRepository, private UserService $userService)
    {
    }

    public function getUser(): User {
        return $this->security->getUser();
    }

    private function getAssetGrowthAdjustmentRateMultiplier(): float
    {
        return 1 + $this->getUser()->getAssetGrowthAdjustmentRate() / 100;
    }

    private function getAssetGrowthAdjustmentRate(): float
    {
        return $this->getUser()->getAssetGrowthAdjustmentRate() / 100;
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

        $totalYears = count($generatedData['labels']);
        $progressDone = round($user->getTimeSinceStart() / $totalYears * 100);
        return $progressDone;
    }

    public function getYearsToGoal(): ?int
    {
        $user = $this->getUser();
        $generatedData = $this->generateDataForChart($user);
        return count($generatedData['labels']) - $user->getTimeSinceStart() - 1; //for the current year
    }

    public function generateDataForChart($user, $desiredIncome = null): array
    {

        $monthlySavingsRate = $user->getSavingsRate();
        $goalAmount = ($desiredIncome ?? $user->getDesiredIncome()) * 12 * 100 / $user->getSafeWithdrawalRate();
        $assetsValue = $this->userService->getAssetsValue();
        $yearsSinceStarting = $user->getTimeSinceStart();

        $currentYear = intval(date('Y'));
        for($i = $yearsSinceStarting; $i > 0; $i--) {
            $data['savings'][] = $assetsValue - ($assetsValue / $yearsSinceStarting * $i);
            $data['total'][] =  $assetsValue - ($assetsValue / $yearsSinceStarting * $i);
            $data['labels'][] = $currentYear-$i;
        }

        $data['savings'][] = $assetsValue;
        $data['total'][] =  $assetsValue;
        $data['labels'][] = $currentYear;

        if (!$monthlySavingsRate && ($this->getAssetGrowthAdjustmentRateMultiplier() <= $this->getInflationAdjustmentRateMultiplier())) { return $data; };

        $savingsRateYearlyIncrease = $this->getSalaryAdjustmentRateMultiplier();

        $currentSavings = 0;
        $years = 0;
        $yearlyInterestRate = $this->getAssetGrowthAdjustmentRateMultiplier() - $this->getInflationAdjustmentRateMultiplier();
        $limitYears = 999;
        $startingAssets = $assetsValue;
        while ($currentSavings < ($goalAmount - $assetsValue)) {
            $currentSavings += intval($monthlySavingsRate * 12 * $savingsRateYearlyIncrease); // Add monthly savings
            $currentSavings += intval($currentSavings * $yearlyInterestRate); // Add interest
            $assetsValue = intval($assetsValue * (1 + $yearlyInterestRate));
            $years++;
            $data['savings'][] = intval($monthlySavingsRate * 12 * $years * $savingsRateYearlyIncrease) + $startingAssets;
            $data['total'][] = $currentSavings + $assetsValue;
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
            $savingsRateAdjustment = $this->getUser()->getSavingsRate() * 12 / $divisor;
        }
        return $this->userService->getAssetsValue() * $this->getAssetGrowthAdjustmentRate() / $divisor + $savingsRateAdjustment;
    }

    // by default get the yearly asset increase
    public function getDeltaAssetIncrease($divisor = 1, $idle = false): float
    {
        return $this->getAssetIncrease($divisor, $idle) * $this->getAssetGrowthAdjustmentRate() / $divisor;
    }

    // by default get the yearly asset increase
    public function getFormattedAssetIncrease($divisor = 1, $idle = false, $round = 0): string
    {
        $result = $this->getAssetIncrease($divisor, $idle);
        return $this->handleNumberFormat($result, $round);
    }

    // by default get the yearly asset increase
    public function getFormattedDeltaAssetIncrease($divisor = 1, $idle = false, $round = null): string
    {
        $result = $this->getDeltaAssetIncrease($divisor, $idle);
        return $this->handleNumberFormat($result, $round);
    }

    public function handleNumberFormat($result, $round): string
    {
        if ($result > 100) {
            return number_format($result, $round ?? 0);
        } elseif ($result < 1) {
            return number_format($result, $round ?? 4);
        } else {
            return number_format($result, $round ?? 2);
        }
    }
}