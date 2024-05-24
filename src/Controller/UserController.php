<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\Type\UserType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Routing\Attribute\Route;

class UserController extends AbstractController
{
    #[Route("/dashboard/new")]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        // creates a task object and initializes some data for this example
        $user = new User();
        $user->setSavingsRate('100');
        $user->setDesiredIncome('2000');
        $user->setCurrentSavings('10000');

        $form = $this->createForm(UserType::class, $user);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // $form->getData() holds the submitted values
            // but, the original `$task` variable has also been updated
            $user = $form->getData();
            // ... perform some action, such as saving the task to the database
            $userEntity = new User();
            $userEntity->setIdentifier($user->getIdentifier());
            $userEntity->setSavingsRate($user->getSavingsrate());
            $userEntity->setCurrentSavings($user->getCurrentSavings());
            $userEntity->setDesiredIncome($user->getDesiredIncome());

            // tell Doctrine you want to (eventually) save the Product (no queries yet)
            $entityManager->persist($userEntity);
            // actually executes the queries (i.e. the INSERT query)
            $entityManager->flush();


            return $this->redirect('/dashboard');
        }


        return $this->render('user/new.html.twig', [
            'form' => $form,
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}