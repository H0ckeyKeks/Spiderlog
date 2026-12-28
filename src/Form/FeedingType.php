<?php

namespace App\Form;

use App\Entity\Feedings;
use App\Entity\Food;
use App\Entity\Spider;
use App\Repository\FoodRepository;
use App\Repository\SpiderRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FeedingType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        if ($options['with_spider'])
        {
            $builder
                ->add('spider', EntityType::class, [
                    'class' => Spider::class,
                    'label' => 'Spinne',
                    'choice_label' => 'name',
                    'query_builder' => fn (SpiderRepository $repo) => $repo->createQueryBuilder('spider')
                        ->where('spider.archivedAt IS NULL')
                        ->orderBy('spider.name', 'ASC'),
                ]);
        }
        $builder
            ->add('date', null, [
                'widget' => 'single_text',
                'label' => 'Datum',
            ])
            ->add('quantity', null, [
                'label' => 'Anzahl',
            ])
            ->add('food', EntityType::class, [
                'class' => Food::class,
                'label' => 'Futtertier',
                'choice_label' => fn (Food $food) => $food->getFoodSpecies()->getName() . ' (' . $food->getFoodSize()->getSize() . ')',
                'query_builder' => fn (FoodRepository $repo) => $repo->createQueryBuilder('food')
                    ->join('food.foodSpecies', 'species')
                    ->join('food.foodSize', 'size')
                    ->orderBy('species.name', 'ASC')
                    ->addOrderBy('size.id', 'ASC'),
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Feedings::class,
            'with_spider' => false,
        ]);

        $resolver->setAllowedTypes('with_spider', ['bool']);
    }
}
