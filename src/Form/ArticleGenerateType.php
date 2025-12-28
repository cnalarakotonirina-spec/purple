<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ArticleGenerateType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('subject', TextareaType::class, [
                'label' => 'Sujet / Idée / Article source',
                'attr' => [
                    'rows' => 6,
                    'placeholder' => 'Ex : L’impact de l’IA dans le marketing digital',
                ],
            ])
            ->add('maxLength', IntegerType::class, [
                'label' => 'Longueur maximale (mots)',
                'attr' => [
                    'min' => 10,
                    'placeholder' => 1200,
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([]);
    }
}
