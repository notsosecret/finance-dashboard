<?php
namespace App\Controller;

use App\Entity\User;
use App\Form\CurrentNetworthFormType;
use App\Form\DesiredIncomeFormType;
use App\Form\SavingsRateFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class FormController extends AbstractController
{

    #[Route('/savingsRateForm', name: 'app_form_savings_rate')]
    public function savingsRateForm(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        assert($user instanceof User);
        $form = $this->createForm(SavingsRateFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setSavingsRate($form->get('savingsRate')->getData());

            $entityManager->persist($user);
            $entityManager->flush();

            return $this->redirectToRoute('app_dashboard_chart');
        }

        return $this->render('form/savingsRate.html.twig', [
            'form' => $form
        ]);
    }

    #[Route('/desiredIncomeForm', name: 'app_form_desired_income')]
    public function desiredIncomeForm(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        assert($user instanceof User);
        $form = $this->createForm(DesiredIncomeFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setDesiredIncome($form->get('desiredIncome')->getData());

            $entityManager->persist($user);
            $entityManager->flush();

            return $this->redirectToRoute('app_dashboard_chart');
        }

        return $this->render('form/desiredIncome.html.twig', [
            'form' => $form
        ]);
    }

    #[Route('/currentNetworthForm', name: 'app_form_current_networth')]
    public function currentNetworthForm(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        assert($user instanceof User);
        $form = $this->createForm(CurrentNetworthFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setCurrentNetworth($form->get('currentNetworth')->getData());

            $entityManager->persist($user);
            $entityManager->flush();

            return $this->redirectToRoute('app_dashboard_chart');
        }

        return $this->render('form/currentNetworth.html.twig', [
            'form' => $form
        ]);
    }
}