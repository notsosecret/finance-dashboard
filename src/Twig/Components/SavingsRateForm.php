<?php

namespace App\Twig\Components;

use App\Entity\User;
use App\Form\SavingsRateFormType;
use App\Service\RedirectService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\ComponentWithFormTrait;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class SavingsRateForm extends AbstractController
{
    use ComponentWithFormTrait;
    use DefaultActionTrait;

    #[LiveProp]
    public ?User $user = null;

    #[LiveProp]
    public ?string $nextStep = '';

    public function __construct(private readonly RedirectService $redirectService)
    {
    }

    protected function instantiateForm(): FormInterface
    {
        return $this->createForm(SavingsRateFormType::class, $this->getUser());
    }

    #[LiveAction]
    public function save(EntityManagerInterface $entityManager): \Symfony\Component\HttpFoundation\RedirectResponse
    {
        // Submit the form! If validation fails, an exception is thrown
        // and the component is automatically re-rendered with the errors
        $this->submitForm();

        $user = $this->getForm()->getData();
        $entityManager->persist($user);
        $entityManager->flush();

        $route = $this->redirectService->getNextStepRoute($this->nextStep) ?? 'app_dashboard_overview';
        return $this->redirectToRoute($route);
    }
}
