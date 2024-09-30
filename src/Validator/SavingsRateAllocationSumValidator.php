<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Contracts\Translation\TranslatorInterface;

class SavingsRateAllocationSumValidator extends ConstraintValidator
{
    public function __construct(private readonly TranslatorInterface $translator)
    {
    }

    public function validate(mixed $value, Constraint $constraint): void
    {
        /* @var $constraint SavingsRateAllocationSum */

        $totalSum = 0;
        if (count($value) === 0) {
            // allow empty assets
            return;
        }

        // Loop through each form field in the collection
        foreach ($value as $formField) {
            $data = $formField->getSavingsRateAllocation();
            if (is_numeric($data)) {
                $totalSum += $data;
            }
        }

        if ($totalSum !== $constraint->limit) {
            $this->context->buildViolation($this->translator->trans('form.constraint.savingsRateAllocationSum.label'))
                ->setParameter('{{ limit }}', $constraint->limit)
                ->setParameter('{{ fieldName }}', $this->translator->trans('form.asset.savingsRateAllocation.label'))
                ->addViolation();
        }
    }
}
