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

    public function generateFields($config): array
    {
        $fields = [];
        foreach($config as $fieldConfig) {
            $field = new FieldValueObject();
            $field->setLabel($fieldConfig['label'] ?? null);
            $field->setHref($fieldConfig['href'] ?? null);
            $field->setValue($fieldConfig['value'] ?? null);
            $field->setTooltip($fieldConfig['tooltip'] ?? null);
            $field->setValueLabel($fieldConfig['valueLabel'] ?? null);
            $field->setClass($fieldConfig['class'] ?? null);
            $fields[] = $field;
        }
        return $fields;
    }

    public function getSalaryFields(): array
    {
        $config = [
            [
                'label' => $this->translator->trans('Current salary'),
                'href' => $this->router->generate('app_form_salary'),
                'value' => ($this->userService->getUser()->getSalary() / 100),
                'valueLabel' => '€'
            ],
            [
                'label' => $this->translator->trans('Part time salary') . ' (80%)',
                'value' => (($this->userService->getUser()->getSalary() / 100) * 0.80),
                'valueLabel' => '€'
            ],
            [
                'label' => $this->translator->trans('Part time salary') . ' (60%)',
                'value' => (($this->userService->getUser()->getSalary() / 100) * 0.60),
                'valueLabel' => '€'
            ]
        ];
        return $this->generateFields($config);
    }

    public function getConfigurationFields(): array
    {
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
                'value' => datefmt_format($this->getDateFormat(), $this->userService->getUser()->getStartDate()),
                'tooltip' => $this->translator->trans('tooltip.startDate'),
            ],
            [
                'label' => $this->translator->trans('Current salary'),
                'href' => $this->router->generate('app_form_salary'),
                'value' => ($this->userService->getUser()->getSalary() / 100),
                'valueLabel' => '€',
                'tooltip' => $this->translator->trans('tooltip.salary'),
            ],
            [
                'label' => $this->translator->trans('Current savings rate'),
                'href' => $this->router->generate('app_form_savings_rate'),
                'value' => ($this->userService->getUser()->getSavingsRate() / 100),
                'valueLabel' => '€',
                'tooltip' => $this->translator->trans('tooltip.savingsRate'),
            ],
            [
                'label' => $this->translator->trans('Desired income'),
                'href' => $this->router->generate('app_form_desired_income'),
                'value' => ($this->userService->getUser()->getDesiredIncome() / 100),
                'valueLabel' => '€',
                'tooltip' => $this->translator->trans('tooltip.desiredIncome'),
            ]
        ];

        $desiredIncome = $this->userService->getUser()->getDesiredIncome();
        $yearsToGoal = $this->calculator->getYearsToGoal();
        if ($desiredIncome && $yearsToGoal) {
            $config = array_merge($config, [

                [
                    'label' => $this->translator->trans('Desired income not inflation adjusted'),
                    'value' => round($this->calculator->getIncomeNotInflationAdjusted($desiredIncome, $yearsToGoal) / 100),
                    'valueLabel' => '€',
                    'tooltip' => $this->translator->trans('tooltip.desiredIncomeNotInflationAdjusted'),
                    'class' => 'disabled'
                ]
            ]);
        }
        return $this->generateFields($config);
    }

    public function getCalculatedValues(): array
    {
        $config = [];
        if ($this->userService->getAssetsValue()) {
            $config = array_merge($config, [
                [
                    'label' => $this->translator->trans('Current income'),
                    'value' => round(($this->userService->getAssetsValue() / 100 / 12 * $this->userService->getUser()->getSafeWithdrawalRate())) . ' €',
                    'tooltip' => $this->translator->trans('tooltip.currentIncome')
                ],
                [
                    'label' => $this->translator->trans('Weighted asset growth'),
                    'value' => round($this->userService->getWeightedAssetsGrowth(), 2) . ' %',
                    'tooltip' => $this->translator->trans('tooltip.weightedAssetGrowth')
                ]
            ]);
        }

        if ($this->userService->getOpportunityCosts()) {
            $config = array_merge($config, [
                [
                    'label' => $this->translator->trans('Monthly opportunity costs'),
                    'value' => round($this->userService->getOpportunityCosts(12) / 100, 2),
                    'valueLabel' => '€',
                    'tooltip' => $this->translator->trans('tooltip.monthlyOpportunityCosts')
                ],
                [
                    'label' => $this->translator->trans('Opportunity costs until goal'),
                    'value' => round($this->userService->getOpportunityCostsForYears($this->calculator->getYearsToGoal()) / 100),
                    'valueLabel' => '€',
                    'tooltip' => $this->translator->trans('tooltip.opportunityCostsUntilGoal')
                ]
            ]);
        }

        if ($this->calculator->getYearsToGoal()) {
            $currentDate = new \DateTime();
            $futureDate = (clone $currentDate)->modify('+' . $this->calculator->getYearsToGoal() . ' years');

            $config = array_merge($config, [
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
                    'value' => ($this->calculator->getYearsToGoal() === 0 ? 100 : $this->calculator->getProgress()),
                    'valueLabel' => '%',
                    'tooltip' => $this->translator->trans('tooltip.progress')
                ]
            ]);
        }
        return $this->generateFields($config);
    }

    public function getCalculationValues(): array
    {
        $config = [
            [
                'label' => $this->translator->trans('Salary increase'),
                'href' => $this->router->generate('app_form_salary_adjustment_rate'),
                'value' => $this->userService->getUser()->getSalaryAdjustmentRate(),
                'valueLabel' => '%'
            ],
            [
                'label' => $this->translator->trans('Inflation rate'),
                'href' => $this->router->generate('app_form_inflation_adjustment_rate'),
                'value' => $this->userService->getUser()->getInflationAdjustmentRate(),
                'valueLabel' => '%'
            ],
            [
                'label' => $this->translator->trans('Safe withdrawal rate'),
                'href' => $this->router->generate('app_form_safe_withdrawal_rate'),
                'value' => $this->userService->getUser()->getSafeWithdrawalRate(),
                'valueLabel' => '%'
            ],
            [
                'label' => $this->translator->trans('Wizard Start'),
                'href' => $this->router->generate('app_wizard_start'),
                'value' => $this->translator->trans('Start')
            ],
        ];
        return $this->generateFields($config);
    }
}