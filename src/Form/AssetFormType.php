<?php

namespace App\Form;

use App\Entity\Asset;
use App\Model\AssetTypeEnum;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AssetFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type', ChoiceType::class, [
                'required' => true,
                'choices' => [
                    'Select type' => '',
                    'Stocks (8%)' => AssetTypeEnum::STOCKS->value,
                    'Commodities (3%)' => AssetTypeEnum::COMMODITIES->value,
                    'Bonds (2%)' => AssetTypeEnum::BONDS->value,
                    'Cash (0%)' => AssetTypeEnum::CASH->value,
                ]
            ])
            ->add('value', MoneyType::class, [
                'attr' => [
                    'placeholder' => 'Amount',
                ],
                'required' => true,
                'currency' => false,
                'divisor' => 100
            ]);

    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Asset::class,
        ]);
    }
}
