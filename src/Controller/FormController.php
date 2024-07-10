<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
class FormController extends AbstractController
{

    #[Route('/savingsRateForm', name: 'app_form_savings_rate')]
    public function savingsRateForm(): Response
    {
        return $this->render('form/savingsRate.html.twig');
    }

    #[Route('/desiredIncomeForm', name: 'app_form_desired_income')]
    public function desiredIncomeForm(): Response
    {
        return $this->render('form/desiredIncome.html.twig');
    }

    #[Route('/assetsForm', name: 'app_form_assets')]
    public function assetsForm(): Response
    {
        return $this->render('form/assets.html.twig');
    }

    #[Route('/startDateForm', name: 'app_form_start_date')]
    public function startDateForm(): Response
    {
        return $this->render('form/startDate.html.twig');
    }

    #[Route('/salaryForm', name: 'app_form_salary')]
    public function salaryForm(): Response
    {
        return $this->render('form/salary.html.twig');
    }

    #[Route('/inflationAdjustmentRateForm', name: 'app_form_inflation_adjustment_rate')]
    public function inflationAdjustmentRateForm(): Response
    {
        return $this->render('form/inflationAdjustmentRate.html.twig');
    }

    #[Route('/salaryAdjustmentRateForm', name: 'app_form_salary_adjustment_rate')]
    public function salaryAdjustmentRateForm(): Response
    {
        return $this->render('form/salaryAdjustmentRate.html.twig');
    }

    #[Route('/safeWithdrawalRateForm', name: 'app_form_safe_withdrawal_rate')]
    public function safeWithdrawalRateForm(): Response
    {
        return $this->render('form/safeWithdrawalRate.html.twig');
    }
}