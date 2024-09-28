<?php

namespace App\Form;

use App\Entity\User;
use App\Validator\SavingsRateAllocationSum;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\UX\LiveComponent\Form\Type\LiveCollectionType;

class AssetsFormType extends AbstractType
{

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('asset', LiveCollectionType::class, [
                'label' => false,
                'entry_type' => AssetFormType::class,
                'constraints' => [
                    new SavingsRateAllocationSum()
                ]
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
