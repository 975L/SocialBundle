<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Form\Block;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;
use Symfony\Component\OptionsResolver\OptionsResolver;

// Custom block prefix to override the widget, showing only saved links with no live update
class SocialLinksPreviewType extends AbstractType
{
    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $view->vars['intro'] = $options['intro'];
        $view->vars['links'] = $options['links'];
        $view->vars['display_label'] = $options['display_label'];
        $view->vars['icon_style'] = $options['icon_style'];
    }

    #[\Override]
    public function getParent(): string
    {
        return TextType::class;
    }

    #[\Override]
    public function getBlockPrefix(): string
    {
        return 'social_links_preview';
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'intro' => '',
            'links' => [],
            'display_label' => true,
            'icon_style' => 'minimal',
        ]);
        $resolver->setAllowedTypes('intro', 'string');
        $resolver->setAllowedTypes('links', 'array');
        $resolver->setAllowedTypes('display_label', 'bool');
        $resolver->setAllowedTypes('icon_style', 'string');
    }
}
