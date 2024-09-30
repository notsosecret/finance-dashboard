<?php

namespace App\Twig\Components;

use App\Service\RecommendationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class RecommendationStatus extends AbstractController
{
    use DefaultActionTrait;

    public function __construct(
        private readonly RecommendationService $recommendationsService)
    {
    }

    public function getHighestRecommendationType(): int
    {
        return $this->recommendationsService->getHighestRecommendationType();
    }
}
