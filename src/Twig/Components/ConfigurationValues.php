<?php

namespace App\Twig\Components;

use App\Service\FieldService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class ConfigurationValues extends AbstractController
{
    use DefaultActionTrait;

    public function __construct(private readonly FieldService $fieldService
    )
    {
    }

    #[LiveAction]
    public function getFields(): array
    {
        return $this->fieldService->getConfigurationFields();
    }


}
