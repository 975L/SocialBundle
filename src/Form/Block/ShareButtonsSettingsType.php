<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Form\Block;

use c975L\SocialBundle\Service\ShareButtonsServiceInterface;
use c975L\UiBundle\Service\BlockAnchorSlugger;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\FormEvent;
use Symfony\Component\Form\FormEvents;
use Symfony\Component\OptionsResolver\OptionsResolver;

// Data form of the "share_buttons_settings" singleton (see ShareButtonsSettingsCrudController): the site-wide default networks/style/anchor used when share_buttons_default() auto-renders on every page
class ShareButtonsSettingsType extends AbstractType
{
    public function __construct(
        private readonly ShareButtonsServiceInterface $shareButtonsService,
        private readonly BlockAnchorSlugger $anchorSlugger,
    ) {
    }

    // Fields built in PRE_SET_DATA so "networks" sorts by saved order and "style" still renders after it
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $networkChoices = array_combine(
            array_map(ucfirst(...), $this->shareButtonsService->getNetworks()),
            $this->shareButtonsService->getNetworks(),
        );

        $shapeChoices = array_combine(
            array_map(static fn (string $shape): string => 'label.shape_' . $shape, $this->shareButtonsService->getShapes()),
            $this->shareButtonsService->getShapes(),
        );

        $fillChoices = array_combine(
            array_map(static fn (string $fill): string => 'label.fill_' . $fill, $this->shareButtonsService->getFills()),
            $this->shareButtonsService->getFills(),
        );

        $builder->addEventListener(
            FormEvents::PRE_SET_DATA,
            function (FormEvent $event) use ($networkChoices, $shapeChoices, $fillChoices): void {
                $data = $event->getData() ?? [];
                $savedOrder = is_array($data['networks'] ?? null) ? $data['networks'] : [];

                $event->getForm()
                    ->add('networks', ChoiceType::class, [
                        'label' => 'label.networks',
                        'choices' => $this->reorderNetworkChoices($networkChoices, $savedOrder),
                        'multiple' => true,
                        'expanded' => true,
                        'required' => false,
                        // Draggable list whose DOM order is read back by reorderNetworkChoices() on the next save
                        'block_prefix' => 'share_buttons_networks',
                    ])
                    ->add('shape', ChoiceType::class, [
                        'label' => 'label.shape',
                        'choices' => $shapeChoices,
                        'data' => $data['shape'] ?? 'wide',
                        'expanded' => false,
                        // Hooked by assets/js/share-buttons-preview.js to refresh the live preview below this field (see ShareButtonsSettingsCrudController) on change
                        'attr' => ['data-share-shape-select' => true],
                    ])
                    ->add('fill', ChoiceType::class, [
                        'label' => 'label.fill',
                        'help' => 'label.fill_help',
                        'choices' => $fillChoices,
                        'data' => $data['fill'] ?? 'solid',
                        'expanded' => false,
                        'attr' => ['data-share-fill-select' => true],
                    ])
                    // Intro line toggle, defaulting via "data" since empty_data would recheck an unchecked box on save
                    ->add('displayIntro', CheckboxType::class, [
                        'label' => 'label.display_share_intro',
                        'help' => 'label.display_share_intro_help',
                        'required' => false,
                        'data' => $data['displayIntro'] ?? true,
                        // Hooked by assets/js/share-buttons-preview.js to show/hide the line in the live preview below
                        'attr' => ['data-share-display-intro-checkbox' => true],
                    ])
                    // Anchor added here, not through HasAnchorFieldTrait, so it does not render before the networks
                    ->add('anchor', TextType::class, [
                        'label' => 'label.anchor',
                        'help' => 'label.anchor_help',
                        'required' => false,
                    ])
                ;
            },
        );

        // Same slugification as HasAnchorFieldTrait, an empty anchor staying empty with no id
        $builder->addEventListener(
            FormEvents::SUBMIT,
            function (FormEvent $event): void {
                $data = $event->getData();
                $data['anchor'] = $this->anchorSlugger->slugify($data['anchor'] ?? null, null);
                // Drops the old "style" key, only read to fill the two selects, so it does not linger stale
                unset($data['style']);
                $event->setData($data);
            },
        );
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => null,
            'translation_domain' => 'social',
        ]);
    }

    // Saved checked networks first in their order, so dragging order is not reset on each load
    private function reorderNetworkChoices(array $networkChoices, array $savedOrder): array
    {
        if ([] === $savedOrder) {
            return $networkChoices;
        }

        $ordered = [];
        foreach (array_unique([...$savedOrder, ...array_values($networkChoices)]) as $network) {
            $label = array_search($network, $networkChoices, true);
            if (false !== $label) {
                $ordered[$label] = $network;
            }
        }

        return $ordered;
    }
}
