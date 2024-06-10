<?php
namespace App\Controller;

use App\Entity\User;
use App\Form\AssetGrowthAdjustmentRateFormType;
use App\Form\CurrentNetworthFormType;
use App\Form\DesiredIncomeFormType;
use App\Form\InflationAdjustmentRateFormType;
use App\Form\SafeWithdrawalRateFormType;
use App\Form\SalaryAdjustmentRateFormType;
use App\Form\SalaryFormType;
use App\Form\SavingsRateFormType;
use App\Form\TimeSinceStartFormType;
use DateTimeImmutable;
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

            return $this->redirectToRoute('app_dashboard_overview');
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

            return $this->redirectToRoute('app_dashboard_overview');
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

            return $this->redirectToRoute('app_dashboard_overview');
        }

        return $this->render('form/currentNetworth.html.twig', [
            'form' => $form
        ]);
    }

    #[Route('/assetsForm', name: 'app_form_assets')]
    public function assetsForm(): Response
    {
        return $this->render('form/assets.html.twig');
    }

    #[Route('/timeSinceStartForm', name: 'app_form_start_date')]
    public function timeSinceStartForm(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        assert($user instanceof User);
        $form = $this->createForm(TimeSinceStartFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setTimeSinceStart($form->get('timeSinceStart')->getData());
            $user->setTimeSinceStartSetAt(new DateTimeImmutable);

            $entityManager->persist($user);
            $entityManager->flush();

            return $this->redirectToRoute('app_dashboard_overview');
        }

        return $this->render('form/timeSinceStart.html.twig', [
            'form' => $form
        ]);
    }

    #[Route('/salaryForm', name: 'app_form_salary')]
    public function salaryForm(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        assert($user instanceof User);
        $form = $this->createForm(SalaryFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setSalary($form->get('salary')->getData());

            $entityManager->persist($user);
            $entityManager->flush();

            return $this->redirectToRoute('app_dashboard_overview');
        }

        return $this->render('form/salary.html.twig', [
            'form' => $form
        ]);
    }

    #[Route('/assetGrowthAdjustmentRateForm', name: 'asset_growth_adjustment_rate_form')]
    public function assetGrowthAdjustmentRateForm(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        assert($user instanceof User);
        $form = $this->createForm(AssetGrowthAdjustmentRateFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setAssetGrowthAdjustmentRate($form->get('assetGrowthAdjustmentRate')->getData());

            $entityManager->persist($user);
            $entityManager->flush();

            return $this->redirectToRoute('app_dashboard_overview');
        }

        return $this->render('form/assetGrowthAdjustmentRate.html.twig', [
            'form' => $form
        ]);
    }

    #[Route('/inflationAdjustmentRateForm', name: 'inflation_adjustment_rate_form')]
    public function inflationAdjustmentRateForm(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        assert($user instanceof User);
        $form = $this->createForm(InflationAdjustmentRateFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setInflationAdjustmentRate($form->get('inflationAdjustmentRate')->getData());

            $entityManager->persist($user);
            $entityManager->flush();

            return $this->redirectToRoute('app_dashboard_overview');
        }

        return $this->render('form/inflationAdjustmentRate.html.twig', [
            'form' => $form
        ]);
    }

    #[Route('/salaryAdjustmentRateForm', name: 'salary_adjustment_rate_form')]
    public function salaryAdjustmentRateForm(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        assert($user instanceof User);
        $form = $this->createForm(SalaryAdjustmentRateFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setSalaryAdjustmentRate($form->get('salaryAdjustmentRate')->getData());

            $entityManager->persist($user);
            $entityManager->flush();

            return $this->redirectToRoute('app_dashboard_overview');
        }

        return $this->render('form/salaryAdjustmentRate.html.twig', [
            'form' => $form
        ]);
    }

    #[Route('/safeWithdrawalRateForm', name: 'safe_withdrawal_rate_form')]
    public function safeWithdrawalRateForm(Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        assert($user instanceof User);
        $form = $this->createForm(SafeWithdrawalRateFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->setSafeWithdrawalRate($form->get('safeWithdrawalRate')->getData());

            $entityManager->persist($user);
            $entityManager->flush();

            return $this->redirectToRoute('app_dashboard_overview');
        }

        return $this->render('form/safeWithdrawalRate.html.twig', [
            'form' => $form
        ]);
    }
}