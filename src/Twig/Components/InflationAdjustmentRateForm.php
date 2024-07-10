<?php

namespace App\Twig\Components;

use App\Entity\User;
use App\Form\InflationAdjustmentRateFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\ComponentWithFormTrait;
use Symfony\UX\LiveComponent\DefaultActionTrait;

#[AsLiveComponent]
final class InflationAdjustmentRateForm extends AbstractController
{
    use ComponentWithFormTrait;
    use DefaultActionTrait;

    #[LiveProp]
    public ?User $user = null;

    protected function instantiateForm(): FormInterface
    {
        return $this->createForm(InflationAdjustmentRateFormType::class, $this->getUser());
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

        return $this->redirectToRoute('app_dashboard_overview');
    }
}
