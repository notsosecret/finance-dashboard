<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

class SavingsRateAllocationSum extends Constraint
{
    public int $limit = 100;
}
