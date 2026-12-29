<?php

namespace App\Form;

use App\Entity\Categorie;
use App\Entity\Materiel;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MaterielType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        // Sans type précisé (null), Symfony le déduit de l'entité
        $builder
            ->add('reference', null, ['label' => 'Référence'])
            ->add('nom')
            ->add('description')
            ->add('dateAchat', null, ['label' => "Date d'achat"])
            ->add('valeur', null, ['label' => 'Valeur (€)'])
            ->add('etat', ChoiceType::class, ['label' => 'État', 'choices' => Materiel::ETATS])
            ->add('categorie', EntityType::class, [
                'label' => 'Catégorie',
                'class' => Categorie::class,
                'choice_label' => 'libelle',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Materiel::class,
        ]);
    }
}
