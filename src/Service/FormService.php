<?php

namespace App\Service;

use Doctrine\ORM\EntityManagerInterface;

readonly class FormService {
    public function __construct(private EntityManagerInterface $entityManager, private RedirectService $redirectService)
    {
    }

    public function handleFormSave($form, $nextStep = null, $setWizardCompleted = false): string
    {
        $user = $form->getData();
        if($setWizardCompleted) {
            $user->setWizardCompleted(true);
        }

        $this->entityManager->persist($user);
        $this->entityManager->flush();

        return $this->redirectService->getNextStepRoute($nextStep) ?? 'app_dashboard_overview';
    }
}