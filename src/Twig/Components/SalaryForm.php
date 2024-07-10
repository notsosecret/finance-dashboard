<?php

namespace App\Twig\Components;

use App\Entity\User;
use App\Form\SalaryFormType;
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
final class SalaryForm extends AbstractController
{
    use ComponentWithFormTrait;
    use DefaultActionTrait;

    #[LiveProp]
    public ?User $user = null;

    public function __construct(private readonly FormService $formService)
    {
    }

    protected function instantiateForm(): FormInterface
    {
        return $this->createForm(SalaryFormType::class, $this->getUser());
    }

    #[LiveAction]
    public function save(): RedirectResponse
    {
        $this->submitForm();
        return $this->redirectToRoute($this->formService->handleFormSave($this->form));
    }
}
