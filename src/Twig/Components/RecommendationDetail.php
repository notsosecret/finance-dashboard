<?php

namespace App\Twig\Components;

use App\Service\RecommendationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class RecommendationDetail extends AbstractController
{
    use DefaultActionTrait;

    public function __construct(
        private readonly RecommendationService $recommendationsService)
    {
    }

    public function getRecommendations()
    {
        return $this->recommendationsService->getRecommendations();
    }
}
