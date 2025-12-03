<?php

namespace App\Form;

use App\Entity\Painting;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use App\Entity\Category;
use App\Entity\Technique;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Vich\UploaderBundle\Form\Type\VichImageType;

class PaintingType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Titre de l\'œuvre'
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description complète',
                'required' => false
            ])
            ->add('created', DateType::class, [
                'label' => 'Date de création',
                'widget' => 'single_text',
            ])
            ->add('height', IntegerType::class, [
                'label' => 'Hauteur (cm)',
                'required' => false
            ])
            ->add('width', IntegerType::class, [
                'label' => 'Largeur (cm)',
                'required' => false
            ])
            ->add('technique', EntityType::class, [
                'class' => Technique::class,
                'choice_label' => 'name',
                'label' => 'Technique utilisée',
            ])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'name',
                'label' => 'Catégorie',
            ])
            ->add('imageFile', VichImageType::class, [
                'label' => 'Image du tableau (Fichier JPG, PNG ou Webp)',
                'required' => false,
                'allow_delete' => false,
                'download_uri' => false,
                'image_uri' => true,
                'asset_helper' => true,
            ])
            ->add('published', CheckboxType::class, [
                'label' => 'Publier cette œuvre sur le site ?',
                'required' => false,
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Painting::class,
        ]);
    }
}
