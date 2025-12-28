<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CompleteProfileType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('sector', ChoiceType::class, [
                'choices' => [
                    'Tech' => 'tech',
                    'Marketing' => 'marketing',
                    'E-commerce' => 'ecommerce',
                    'Éducation' => 'education',
                    'Autre' => 'other',
                ],
                'label' => 'Secteur d\'activité',
            ])
            ->add('tone', ChoiceType::class, [
                'choices' => [
                    'Fun 😄' => 'fun',
                    'Professionnel 💼' => 'professional',
                    'Inspirant ✨' => 'inspiring',
                    'Sérieux 🧠' => 'serious',
                ],
                'label' => 'Ton de communication pour votre article',
            ]);;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
