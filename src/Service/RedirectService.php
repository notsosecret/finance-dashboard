<?php

namespace App\Service;

readonly class RedirectService {
    public function getNextStepRoute(string $nextStep = null): ?string
    {

        if ($nextStep) {
            return 'app_wizard_' . $nextStep;
        }
        return null;
    }
}