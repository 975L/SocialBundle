<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Form;

use c975L\SocialBundle\Entity\SocialHighlight;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

use function Symfony\Component\Translation\t;

// A highlight of the plan (see SocialHighlight): its title, its day, whether it comes back every year and what to post about it
class SocialHighlightType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => t('label.social_highlight_title', [], 'social'),
                'attr' => ['maxlength' => 255],
                'empty_data' => '',
            ])
            ->add('day', DateType::class, [
                'label' => t('label.social_highlight_day', [], 'social'),
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
            ])
            ->add('yearly', CheckboxType::class, [
                'label' => t('label.social_highlight_yearly', [], 'social'),
                'required' => false,
            ])
            ->add('instructions', TextareaType::class, [
                'label' => t('label.social_highlight_instructions', [], 'social'),
                'required' => false,
                'attr' => ['rows' => 4, 'maxlength' => 5000],
                'help' => t('help.social_highlight_instructions', [], 'social'),
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => SocialHighlight::class]);
    }
}
