<?php

namespace App\Form;

use App\Entity\Movie;
use App\Entity\Review;
use App\Entity\User;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReviewType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('content', TextareaType::class, [
                'label' => 'Votre avis',
                'attr' => ['rows => 3', 'placeholder' => "Qu'avez vous pensé de ce film ?"],
            ])
            ->add('rating', ChoiceType::class,[
                'label' => 'Note sur 10',
                'choices' => [
                    '⭐⭐⭐⭐⭐⭐⭐⭐⭐⭐ (10/10)' => 10,
                    '⭐⭐⭐⭐⭐⭐⭐⭐⭐ (9/10)' => 9,
                    '⭐⭐⭐⭐⭐⭐⭐⭐ (8/10)' => 8,
                    '⭐⭐⭐⭐⭐⭐⭐ (7/10)' => 7,
                    '⭐⭐⭐⭐⭐⭐ (6/10)' => 6,
                    '⭐⭐⭐⭐⭐ (5/10)' => 5,
                    '⭐⭐⭐⭐ (4/10)' => 4,
                    '⭐⭐⭐ (3/10)' => 3,
                    '⭐⭐ (2/10)' => 2,
                    '⭐ (1/10)' => 1,
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Review::class,
        ]);
    }
}
