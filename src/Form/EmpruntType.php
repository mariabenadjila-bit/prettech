<?php

namespace App\Form;

use App\Entity\Emprunt;
use App\Entity\Emprunteur;
use App\Entity\Materiel;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EmpruntType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        // Sans type précisé (null), Symfony le déduit de l'entité
        $builder
            ->add('materiel', EntityType::class, [
                'label' => 'Matériel',
                'class' => Materiel::class,
                'choice_label' => 'nom',
            ])
            ->add('emprunteur', EntityType::class, [
                'class' => Emprunteur::class,
                'choice_label' => 'email',
            ])
            ->add('dateEmprunt', null, ['label' => "Date d'emprunt"])
            ->add('dateRetourPrevue', null, ['label' => 'Date de retour prévue'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Emprunt::class,
        ]);
    }
}
