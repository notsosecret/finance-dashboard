<?php

namespace App\Service;

use App\ValueObject\FieldValueObject;
use IntlDateFormatter;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

readonly class FieldService {

    public function __construct(private RouterInterface $router, private UserService $userService, private TranslatorInterface $translator, private Calculator $calculator)
    {
    }

    public function getDateFormat(): IntlDateFormatter
    {
        return new IntlDateFormatter('de', IntlDateFormatter::NONE,
            IntlDateFormatter::NONE, NULL, NULL, "MMMM Y");
    }

    private function generateFieldConfig(array $config): array
    {
        $fields = [];
        foreach ($config as $fieldConfig) {
            $fields[] = (new FieldValueObject())
                ->setLabel($fieldConfig['label'] ?? null)
                ->setHref($fieldConfig['href'] ?? null)
                ->setValue($fieldConfig['value'] ?? null)
                ->setTooltip($fieldConfig['tooltip'] ?? null)
                ->setValueLabel($fieldConfig['valueLabel'] ?? null)
                ->setClass($fieldConfig['class'] ?? null);
        }
        return $fields;
    }

    public function getSalaryFields(): array
    {
        $userSalary = $this->userService->getUser()->getSalary() / 100;
        $config = [
            [
                'label' => $this->translator->trans('Current salary'),
                'href' => $this->router->generate('app_form_salary'),
                'value' => $userSalary,
                'valueLabel' => '€'
            ],
            [
                'label' => $this->translator->trans('Part time salary') . ' (80%)',
                'value' => $userSalary * 0.80,
                'valueLabel' => '€'
            ],
            [
                'label' => $this->translator->trans('Part time salary') . ' (60%)',
                'value' => $userSalary * 0.60,
                'valueLabel' => '€'
            ]
        ];
        return $this->generateFieldConfig($config);
    }

    public function getConfigurationFields(): array
    {
        $user = $this->userService->getUser();
        $config = [
            [
                'label' => $this->translator->trans('Total assets'),
                'href' => $this->router->generate('app_form_assets'),
                'value' => $this->userService->getAssetsValue(),
                'valueLabel' => '€',
                'tooltip' => $this->translator->trans('tooltip.assets'),
            ],
            [
                'label' => $this->translator->trans('Investing since'),
                'href' => $this->router->generate('app_form_start_date'),
                'value' => datefmt_format($this->getDateFormat(), $user->getStartDate()),
                'tooltip' => $this->translator->trans('tooltip.startDate'),
            ],
            [
                'label' => $this->translator->trans('Current salary'),
                'href' => $this->router->generate('app_form_salary'),
                'value' => ($user->getSalary() / 100),
                'valueLabel' => '€',
                'tooltip' => $this->translator->trans('tooltip.salary'),
            ],
            [
                'label' => $this->translator->trans('Current savings rate'),
                'href' => $this->router->generate('app_form_savings_rate'),
                'value' => ($user->getSavingsRate() / 100),
                'valueLabel' => '€',
                'tooltip' => $this->translator->trans('tooltip.savingsRate'),
            ],
            [
                'label' => $this->translator->trans('Desired income'),
                'href' => $this->router->generate('app_form_desired_income'),
                'value' => ($user->getDesiredIncome() / 100),
                'valueLabel' => '€',
                'tooltip' => $this->translator->trans('tooltip.desiredIncome'),
            ]
        ];

        $config = $this->addDesiredIncomeFields($config, $user->getDesiredIncome(), $this->calculator->getYearsToGoal());
        return $this->generateFieldConfig($config);
    }

    private function addDesiredIncomeFields(array $config, $desiredIncome, $yearsToGoal): array
    {
        if ($desiredIncome && $yearsToGoal) {
            $config[] = [
                'label' => $this->translator->trans('Desired income not inflation adjusted'),
                'value' => round($this->calculator->getIncomeNotInflationAdjusted($desiredIncome, $yearsToGoal) / 100),
                'valueLabel' => '€',
                'tooltip' => $this->translator->trans('tooltip.desiredIncomeNotInflationAdjusted'),
                'class' => 'disabled'
            ];
        }
        return $config;
    }

    public function getCalculatedValues(): array
    {
        $config = [];
        if ($this->userService->getAssetsValue()) {
            $config = $this->addAssetFields($config);
        }

        if ($this->userService->getOpportunityCosts()) {
            $config = $this->addOpportunityCostFields($config);
        }

        if ($this->calculator->getOpportunityCostsForYears($this->calculator->getYearsToGoal())) {
            $config = $this->addOpportunityCostForYearsFields($config);
        }

        $config = $this->addGoalFields($config);
        return $this->generateFieldConfig($config);
    }

    private function addAssetFields(array $config): array
    {
        $user = $this->userService->getUser();
        return array_merge($config, [
            [
                'label' => $this->translator->trans('Current income'),
                'value' => round($this->userService->getAssetsValue() / 100 / 12 * $user->getSafeWithdrawalRate()), // TODO this does not account for cash assets
                'valueLabel' => '€',
                'tooltip' => $this->translator->trans('tooltip.currentIncome')
            ],
            [
                'label' => $this->translator->trans('Weighted asset growth'),
                'value' => round($this->userService->getWeightedAssetsGrowth(), 2) . ' %',
                'tooltip' => $this->translator->trans('tooltip.weightedAssetGrowth')
            ]
        ]);
    }

    private function addOpportunityCostFields(array $config): array
    {
        return array_merge($config, [
            [
                'label' => $this->translator->trans('Monthly opportunity costs'),
                'value' => round($this->userService->getOpportunityCosts(12) / 100, 2),
                'valueLabel' => '€',
                'tooltip' => $this->translator->trans('tooltip.monthlyOpportunityCosts')
            ]
        ]);
    }

    private function addOpportunityCostForYearsFields(array $config): array
    {
        return array_merge($config, [
            [
                'label' => $this->translator->trans('Opportunity costs until goal'),
                'value' => round($this->calculator->getOpportunityCostsForYears($this->calculator->getYearsToGoal())),
                'valueLabel' => '€',
                'tooltip' => $this->translator->trans('tooltip.opportunityCostsUntilGoal')
            ]
        ]);
    }

    private function addGoalFields(array $config): array
    {
        if (!$this->calculator->getYearsToGoal()) {
            return $config;
        }

        $futureDate = (new \DateTime())->modify('+' . $this->calculator->getYearsToGoal() . ' years');

        return array_merge($config, [
            [
                'label' => $this->translator->trans('Years to goal'),
                'value' => $this->calculator->getYearsToGoal(),
                'valueLabel' => $this->translator->trans('years'),
                'tooltip' => $this->translator->trans('tooltip.yearsToGoal')
            ],
            [
                'label' => $this->translator->trans('Date at goal'),
                'value' => datefmt_format($this->getDateFormat(), $futureDate),
                'tooltip' => $this->translator->trans('tooltip.dateAtGoal')
            ],
            [
                'label' => $this->translator->trans('Progress'),
                'value' => $this->calculator->getProgress() === 0 ? 100 : $this->calculator->getProgress(),
                'valueLabel' => '%',
                'tooltip' => $this->translator->trans('tooltip.progress')
            ]
        ]);
    }

    public function getCalculationValues(): array
    {
        $user = $this->userService->getUser();
        $config = [
            [
                'label' => $this->translator->trans('Salary increase'),
                'href' => $this->router->generate('app_form_salary_adjustment_rate'),
                'value' => $user->getSalaryAdjustmentRate(),
                'valueLabel' => '%'
            ],
            [
                'label' => $this->translator->trans('Inflation rate'),
                'href' => $this->router->generate('app_form_inflation_adjustment_rate'),
                'value' => $user->getInflationAdjustmentRate(),
                'valueLabel' => '%'
            ],
            [
                'label' => $this->translator->trans('Safe withdrawal rate'),
                'href' => $this->router->generate('app_form_safe_withdrawal_rate'),
                'value' => $user->getSafeWithdrawalRate(),
                'valueLabel' => '%'
            ],
            [
                'label' => $this->translator->trans('Wizard Start'),
                'href' => $this->router->generate('app_wizard_start'),
                'value' => $this->translator->trans('Start')
            ]
        ];

        return $this->generateFieldConfig($config);
    }
}