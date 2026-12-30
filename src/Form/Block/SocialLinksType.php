<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Form\Block;

use c975L\UiBundle\Form\Block\AbstractBlockType;
use c975L\UiBundle\Form\TrixEditorType;
use c975L\UiBundle\Form\Util\PositionSorter;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;

// Data form of the "social_links" block kind - the list of links is a plain array stored in the Block's JSON "data" column (data.links), not a separate entity/table (see SocialLinkEntryType)
class SocialLinksType extends AbstractBlockType
{
    protected const string TRANSLATION_DOMAIN = 'social';

    // Matches the ".social-links--{style}" variants, public so the showcase need not copy the list
    public const ICON_STYLES = ['minimal', 'colored', 'outline', 'text'];

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Optional lead-in above the icons in TrixEditorType, rendering nothing when empty
            ->add('intro', TrixEditorType::class, [
                'label' => 'label.intro',
                'help' => 'label.intro_help',
                'required' => false,
            ])
            // Icon style as plain, badge or ring, "text" showing only the name and always printing the label
            ->add('iconStyle', ChoiceType::class, [
                'label' => 'label.icon_style',
                'choices' => array_combine(
                    array_map(static fn (string $style): string => 'label.icon_style_' . $style, self::ICON_STYLES),
                    self::ICON_STYLES,
                ),
                'expanded' => false,
                // Hooked by assets/js/social-links-preview.js to refresh the live preview below (see SocialLinksCrudController) on change
                'attr' => ['data-social-links-icon-style-select' => true],
            ])
            // Visible label toggle, without empty_data which would recheck an unchecked box on every save
            ->add('displayLabel', CheckboxType::class, [
                'label' => 'label.display_label',
                'required' => false,
                // Hooked by assets/js/social-links-preview.js to refresh the live preview below (see SocialLinksCrudController) on change
                'attr' => ['data-social-links-display-label-checkbox' => true],
            ])
            ->add('links', CollectionType::class, [
                // No label: the parent HiddenField (SocialLinksCrudController) already carries "label.social_links" as the section title, a second one here would just duplicate it
                'label' => false,
                'entry_type' => SocialLinkEntryType::class,
                'allow_add' => true,
                'allow_delete' => true,
                'by_reference' => false,
                'prototype' => true,
            ])
            // Stores the links in the order they were dragged to, their "position" dropped - the array order is what the block renders (see UiBundle's PositionSorter)
            ->addEventListener(FormEvents::SUBMIT, static function (FormEvent $event): void {
                $data = $event->getData();
                if (\is_array($data) && \is_array($data['links'] ?? null)) {
                    $data['links'] = PositionSorter::sort($data['links']);
                    $event->setData($data);
                }
            })
        ;
    }
}
