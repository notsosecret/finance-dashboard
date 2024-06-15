<?php

namespace App\Service;
use App\Entity\User;
use Symfony\Bundle\SecurityBundle\Security;

readonly class FrontendService {
    public function formatNumber($number, $round): string
    {
        if ($number > 100) {
            return number_format($number, $round ?? 0);
        } elseif ($number < 1) {
            return number_format($number, $round ?? 4);
        } else {
            return number_format($number, $round ?? 2);
        }
    }
}