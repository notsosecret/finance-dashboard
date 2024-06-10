<?php

namespace App\Twig\Components;

use App\Entity\Asset;
use App\Entity\User;
use App\Form\AssetsFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveAction;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;
use Symfony\UX\LiveComponent\LiveCollectionTrait;

#[AsLiveComponent]
final class Assets extends AbstractController
{
    use LiveCollectionTrait;
    use DefaultActionTrait;

    #[LiveProp]
    public ?User $user = null;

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

        $this->addFlash('success', 'Assets saved!');

        return $this->redirectToRoute('app_dashboard_overview', [
            'id' => 'id',
        ]);
    }
}
