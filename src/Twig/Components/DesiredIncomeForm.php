<?php

namespace App\Twig\Components;

use App\Entity\User;
use App\Form\DesiredIncomeFormType;
use App\Service\FormService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\ComponentWithFormTrait;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class DesiredIncomeForm extends AbstractController
{
    use ComponentWithFormTrait;
    use DefaultActionTrait;

    // writable for javascript
    #[LiveProp(writable: true)]
    public ?User $user = null;

    #[LiveProp]
    public ?string $nextStep = '';

    public function __construct(private readonly FormService $formService)
    {
    }

    protected function instantiateForm(): FormInterface
    {
        return $this->createForm(DesiredIncomeFormType::class, $this->getUser());
    }

    #[LiveAction]
    public function save(): RedirectResponse
    {
        $this->submitForm();
        return $this->redirectToRoute($this->formService->handleFormSave($this->form, $this->nextStep));
    }
}
