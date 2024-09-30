<?php

namespace App\Service;

readonly class RecommendationService {
    public function __construct(private UserService $userService, private Calculator $calculator)
    {
    }

    public function getRecommendations(): array
    {
        $recommendations = [];
        $recommendations = $this->getBasicRecommendations($recommendations);
        $recommendations = $this->getAdvancedRecommendations($recommendations);
        return $this->sortRecommendations($recommendations);
    }

    public function getBasicRecommendations($recommendations): array
    {
        $newRecommendations = [
            'salaryNotSet' => ['result' => $this->salaryNotSet(), 'path' => 'app_form_salary'],
            'savingsRateNotSet' => ['result' => $this->savingsRateNotSet(), 'path' => 'app_form_savings_rate'],
            'desiredIncomeNotSet' => ['result' => $this->desiredIncomeNotSet(), 'path' => 'app_form_desired_income'],
            'assetsNotSet' => ['result' => $this->assetsNotSet(), 'path' => 'app_form_assets'],
        ];
        $newRecommendations = $this->addType($newRecommendations, 2);
        return array_merge($recommendations, $newRecommendations);
    }

    public function getAdvancedRecommendations($recommendations): array
    {
        $newRecommendations = [
            'salaryTooLow' => ['result' => $this->salaryTooLow(), 'path' => 'app_form_salary'],
            'savingsRateTooLow' => ['result' => $this->savingsRateTooLow(), 'path' => 'app_form_savings_rate'],
            'yearsToGoalTooBig' => ['result' => $this->yearsToGoalTooBig(), 'path' => 'app_form_desired_income']
        ];
        $newRecommendations = $this->addType($newRecommendations, 1);
        return array_merge($recommendations, $newRecommendations);
    }

    public function addType($recommendations, $type) {
        foreach ($recommendations as &$recommendation) {
            $recommendation['type'] = $type;
        }
        return $recommendations;
    }

    public function sortRecommendations($recommendations): array
    {
        $errorTrue = [];
        $errorFalse = [];
        $warningTrue = [];
        $warningFalse = [];

        // Sort recommendations by 'type' and 'result'
        foreach ($recommendations as $key => $value) {
            if ($value['type'] === 2) {
                if ($value['result'] === true) {
                    $errorTrue[$key] = $value;
                } else {
                    $errorFalse[$key] = $value;
                }
            } elseif ($value['type'] === 1) {
                if ($value['result'] === true) {
                    $warningTrue[$key] = $value;
                } else {
                    $warningFalse[$key] = $value;
                }
            }
        }

        // Combine arrays: error true first, then warning true, then error false, then warning false
        return $errorTrue + $warningTrue + $errorFalse + $warningFalse;
    }

    public function hasRecommendations(): bool
    {
        $recommendations = $this->getRecommendations();
        foreach($recommendations as $error) {
            if ($error['result']) {
                return true;
            }
        }
        return false;
    }

    public function getHighestRecommendationType() {
        $recommendations = $this->getRecommendations();
        $highestType = 0;
        foreach($recommendations as $recommendation) {
            if ($recommendation['result'] && $recommendation['type'] > $highestType) {
                $highestType = $recommendation['type'];
            }
        }
        return $highestType;
    }

    public function assetsNotSet(): bool {
        $assets = $this->userService->getAssets();
        return count($assets) === 0;
    }

    public function salaryNotSet(): bool {
        $user = $this->userService->getUser();
        return !$user->getSalary();
    }

    public function savingsRateNotSet(): bool {
        $user = $this->userService->getUser();
        return !$user->getSavingsRate();
    }

    public function desiredIncomeNotSet(): bool {
        $user = $this->userService->getUser();
        return !$user->getDesiredIncome();
    }

    public function savingsRateTooLow(): bool {
        $adequateSavingsRate = 0.20;
        $user = $this->userService->getUser();
        $salary = $user->getSalary();
        $savingsRate = $user->getSavingsRate();

        if (!$savingsRate || !$salary) {
            return false;
        }

        if ($savingsRate / $salary > $adequateSavingsRate) {
            return false;
        } else {
            return true;
        }
    }

    public function salaryTooLow(): bool {
        $adequateSalary = 450 * 100;
        $user = $this->userService->getUser();
        $salary = $user->getSalary();
        $savingsRate = $user->getSavingsRate();

        if (!$savingsRate || !$salary) {
            return false;
        }

        if ($salary > $adequateSalary) {
            return false;
        } else {
            return true;
        }
    }

    public function yearsToGoalTooBig(): bool {
        $limit = 50;
        $yearsToGoal = $this->calculator->getYearsToGoal();
        return $yearsToGoal > $limit;
    }
}