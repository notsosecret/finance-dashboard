<?php

namespace App\Twig\Components;

use App\Entity\User;
use App\Form\AssetsFormType;
use App\Service\RedirectService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;
use Symfony\UX\LiveComponent\LiveCollectionTrait;

#[AsLiveComponent]
final class AssetsForm extends AbstractController
{
    use LiveCollectionTrait;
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
        return $this->createForm(AssetsFormType::class, $this->getUser());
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
