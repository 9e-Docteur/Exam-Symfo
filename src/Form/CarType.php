<?php

namespace App\Form;

use App\Entity\CarEntity;
use App\Entity\CarGallery;
use App\Enum\Carburant;
use App\Enum\Trans;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;


class CarType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $isEdit = $options['is_edit'] ?? false;

        $coverConstraints = [new Assert\Image(maxSize: '10M')];
        if (!$isEdit) {
            $coverConstraints[] = new Assert\NotNull(message: 'L\'image de couverture est obligatoire.');
        }

        $builder
            ->add('marque', TextType::class, ['label' => "Marque"])
            ->add('modele', TextType::class, ['label' => 'Modèle'])
            ->add('km', IntegerType::class, ['label' => 'Kilométrage'])
            ->add('price', MoneyType::class, ['label' => 'Prix', 'currency' => 'EUR'])
            ->add('nb_owners', IntegerType::class, ['label' => 'Nombre de propriétaires'])
            ->add('cyl', IntegerType::class, ['label' => 'Cylindrée (cm³)'])
            ->add('puissance', IntegerType::class, ['label' => 'Puissance (ch)'])
            ->add('carburant', EnumType::class, [
                'class' => Carburant::class,
                'multiple' => true,   // Note : tableau → plusieurs choix
                'expanded' => true,   // cases à cocher
                'choice_label' => fn(Carburant $carburant) => $carburant->label(),
            ])
            ->add('first_year', IntegerType::class, ['label' => "Année de mise en circulation"])
            ->add('transmission', EnumType::class, [
                'class' => Trans::class,
                'label' => 'Transmission',
                'choice_label' => fn(Trans $trans) => $trans->label(),
                'placeholder' => 'Choisir une transmission'
            ])->add('description', TextType::class, ['label' => "Description"])
            ->add('options', TextType::class, ['label' => "Options"])

            ->add('coverFile', FileType::class, [
                'label' => 'Image de couverture',
                'mapped' => false,
                'required' => !$isEdit,
                'constraints' => $coverConstraints,
                'help' => $isEdit ? 'Laissez vide pour conserver l\'image actuelle.' : null,
            ])
            ->add('galleryFiles', FileType::class, [
                'label' => 'Galerie',
                'mapped' => false,
                'required' => false,
                'multiple' => true,
                'constraints' => [new Assert\All(new Assert\Image(maxSize: '10M'))],
            ]);;

            if($isEdit){
                $builder->add('deleteCover', CheckboxType::class, [
                'label' => 'Supprimer cette cover',
                'mapped' => false,
                'required' => false,
            ])
            ->add('deleteImages', EntityType::class, [
                'class' => CarGallery::class,
                'choices' => $options['data']->getImages()->toArray(),
                'choice_label' => false,
                'multiple' => true,
                'expanded' => true,
                'mapped' => false,
                'required' => false,
            ]);
            }
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => CarEntity::class,
            'is_edit' => false,
        ]);

        $resolver->setAllowedTypes('is_edit', 'bool');
    }
}
