<?php

namespace App\Form;

use App\Entity\Asset;
use App\Model\AssetTypeEnum;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Contracts\Translation\TranslatorInterface;

class AssetFormType extends AbstractType
{
    public function __construct(private readonly TranslatorInterface $translator)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('type', ChoiceType::class, [
                'required' => true,
                'choices' => [
                    $this->translator->trans('Select type') => '',
                    $this->translator->trans('Stocks').' (8%)' => AssetTypeEnum::STOCKS->value,
                    $this->translator->trans('Commodities').' (3%)' => AssetTypeEnum::COMMODITIES->value,
                    $this->translator->trans('Bonds').' (2%)' => AssetTypeEnum::BONDS->value,
                    $this->translator->trans('Cash').' (0%)' => AssetTypeEnum::CASH->value,
                ]
            ])
            ->add('value', MoneyType::class, [
                'attr' => [
                    'placeholder' => 'Value',
                ],
                'required' => true,
                'currency' => false,
                'divisor' => 100
            ])
            ->add('savingsRateAllocation', NumberType::class, [
                'required' => true,
                'empty_data' => 100,
                'label' => $this->translator->trans('form.asset.savingsRateAllocation.label'),
                'attr' => [
                    'placeholder' => $this->translator->trans('form.asset.savingsRateAllocation.placeholder'),
                ]
            ])
            ->add('growthRate', NumberType::class, [
                'required' => false,
                'label' => $this->translator->trans('form.asset.growthRate.label'),
                'attr' => [
                    'placeholder' => $this->translator->trans('form.asset.growthRate.placeholder'),
                ]
            ]);

    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Asset::class,
        ]);
    }
}
