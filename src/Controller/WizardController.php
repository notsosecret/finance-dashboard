<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
#[Route('/setup')]
class WizardController extends AbstractController
{
    #[Route('/start', name: 'app_wizard_start')]
    public function start(): Response
    {
        return $this->render('wizard/start.html.twig');
    }
    #[Route('/1', name: 'app_wizard_one')]
    public function one(): Response
    {
        return $this->render('wizard/one.html.twig');
    }
    #[Route('/2', name: 'app_wizard_two')]
    public function two(): Response
    {
        return $this->render('wizard/two.html.twig');
    }
    #[Route('/3', name: 'app_wizard_three')]
    public function three(): Response
    {
        return $this->render('wizard/three.html.twig');
    }
    #[Route('/4', name: 'app_wizard_four')]
    public function four(): Response
    {
        return $this->render('wizard/four.html.twig');
    }

}