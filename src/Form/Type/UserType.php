<?php

namespace App\Form\Type;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('identifier', TextType::class, [
                'required' => true,
            ])
            ->add('savingsRate', TextType::class, [
                'required' => true,
            ])
            ->add('desiredIncome', TextType::class, [
                'required' => true,
            ])
            ->add('currentSavings', TextType::class, [
                'required' => true,
            ])
            ->add('submit', SubmitType::class);
    }
}