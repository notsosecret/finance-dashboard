<?php

namespace App\Service;

readonly class RecommendationService
{
    public function __construct(
        private UserService $userService,
        private Calculator $calculator
    ) {}

    const warningType  = 1;
    const errorType  = 2;

    public function getRecommendations(): array
    {
        $recommendations = [];
        $recommendations = $this->getBasicRecommendations($recommendations);
        $recommendations = $this->getAdvancedRecommendations($recommendations);
        return $this->sortRecommendations($recommendations);
    }

    private function getBasicRecommendations(array $recommendations): array
    {
        $newRecommendations = [
            'salaryNotSet' => ['result' => $this->salaryNotSet(), 'path' => 'app_form_salary'],
            'savingsRateNotSet' => ['result' => $this->savingsRateNotSet(), 'path' => 'app_form_savings_rate'],
            'desiredIncomeNotSet' => ['result' => $this->desiredIncomeNotSet(), 'path' => 'app_form_desired_income'],
            'assetsNotSet' => ['result' => $this->assetsNotSet(), 'path' => 'app_form_assets'],
        ];
        return array_merge($recommendations, $this->addType($newRecommendations, self::errorType));
    }

    private function getAdvancedRecommendations(array $recommendations): array
    {
        $newRecommendations = [
            'salaryTooLow' => ['result' => $this->salaryTooLow(), 'path' => 'app_form_salary'],
            'savingsRateTooLow' => ['result' => $this->savingsRateTooLow(), 'path' => 'app_form_savings_rate'],
            'yearsToGoalTooHigh' => ['result' => $this->yearsToGoalTooHigh(), 'path' => 'app_form_desired_income'],
            'opportunityCostsTooHigh' => ['result' => $this->opportunityCostsTooHigh(), 'path' => 'app_form_assets'],
        ];
        return array_merge($recommendations, $this->addType($newRecommendations, self::warningType));
    }

    private function addType(array $recommendations, int $type): array
    {
        foreach ($recommendations as &$recommendation) {
            $recommendation['type'] = $type;
        }
        return $recommendations;
    }

    private function sortRecommendations(array $recommendations): array
    {
        $errorTrue = [];
        $errorFalse = [];
        $warningTrue = [];
        $warningFalse = [];

        foreach ($recommendations as $key => $value) {
            if ($value['type'] === self::errorType) {
                $value['result'] ? $errorTrue[$key] = $value : $errorFalse[$key] = $value;
            } elseif ($value['type'] === self::warningType) {
                $value['result'] ? $warningTrue[$key] = $value : $warningFalse[$key] = $value;
            }
        }

        return array_merge($errorTrue, $warningTrue, $errorFalse, $warningFalse);
    }

    public function hasRecommendations(): bool
    {
        foreach ($this->getRecommendations() as $recommendation) {
            if ($recommendation['result']) {
                return true;
            }
        }
        return false;
    }

    public function getHighestRecommendationType(): int
    {
        $highestType = 0;
        foreach ($this->getRecommendations() as $recommendation) {
            if ($recommendation['result'] && $recommendation['type'] > $highestType) {
                $highestType = $recommendation['type'];
            }
        }
        return $highestType;
    }

    // Recommendation checks
    private function assetsNotSet(): bool
    {
        return count($this->userService->getAssets()) === 0;
    }

    private function salaryNotSet(): bool
    {
        return !$this->userService->getUser()->getSalary();
    }

    private function savingsRateNotSet(): bool
    {
        return !$this->userService->getUser()->getSavingsRate();
    }

    private function desiredIncomeNotSet(): bool
    {
        return !$this->userService->getUser()->getDesiredIncome();
    }

    private function savingsRateTooLow(): bool
    {
        $user = $this->userService->getUser();
        $salary = $user->getSalary();
        $savingsRate = $user->getSavingsRate();

        if (!$salary || !$savingsRate) {
            return false;
        }

        $adequateSavingsRate = 0.20;
        return ($savingsRate / $salary) <= $adequateSavingsRate;
    }

    private function salaryTooLow(): bool
    {
        $user = $this->userService->getUser();
        $salary = $user->getSalary();

        if (!$salary) {
            return false;
        }

        $adequateSalary = 1500 * 100;
        return $salary <= $adequateSalary;
    }

    private function yearsToGoalTooHigh(): bool
    {
        return $this->calculator->getYearsToGoal() >= 50;
    }

    private function opportunityCostsTooHigh(): bool
    {
        $years = $this->calculator->getYearsToGoal();
        $withCash = $this->calculator->calculateEndAmountForYears($years);
        if (!$withCash) {
            return false;
        }

        $overrideCash = $this->calculator->calculateEndAmountForYears($years, true);
        $opportunityCosts = $overrideCash - $withCash;

        $ratio = $opportunityCosts / $withCash;
        return $ratio > 0.15 || $opportunityCosts > 10000;
    }
}
