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
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Form\FormView;

// Custom block prefix to override the widget, as setTemplatePath() is ignored on New/Edit
class ShareButtonsStylePreviewType extends AbstractType
{
    public function __construct(private readonly ShareButtonsServiceInterface $shareButtonsService)
    {
    }

    // All networks are rendered in the preview and hidden or reordered client-side by the checkboxes
    public function buildView(FormView $view, FormInterface $form, array $options): void
    {
        $view->vars['all_networks'] = $this->shareButtonsService->getNetworks();
    }

    #[\Override]
    public function getParent(): string
    {
        return TextType::class;
    }

    #[\Override]
    public function getBlockPrefix(): string
    {
        return 'share_buttons_style_preview';
    }
}
