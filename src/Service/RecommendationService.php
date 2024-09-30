<?php

namespace App\Service;

readonly class RecommendationService
{
    public function __construct(
        private UserService $userService,
        private Calculator $calculator
    ) {}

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
        return array_merge($recommendations, $this->addType($newRecommendations, 2));
    }

    private function getAdvancedRecommendations(array $recommendations): array
    {
        $newRecommendations = [
            'salaryTooLow' => ['result' => $this->salaryTooLow(), 'path' => 'app_form_salary'],
            'savingsRateTooLow' => ['result' => $this->savingsRateTooLow(), 'path' => 'app_form_savings_rate'],
            'yearsToGoalTooBig' => ['result' => $this->yearsToGoalTooBig(), 'path' => 'app_form_desired_income'],
        ];
        return array_merge($recommendations, $this->addType($newRecommendations, 1));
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
            if ($value['type'] === 2) {
                $value['result'] ? $errorTrue[$key] = $value : $errorFalse[$key] = $value;
            } elseif ($value['type'] === 1) {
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

        $adequateSalary = 450 * 100;
        return $salary <= $adequateSalary;
    }

    private function yearsToGoalTooBig(): bool
    {
        return $this->calculator->getYearsToGoal() >= 50;
    }
}
