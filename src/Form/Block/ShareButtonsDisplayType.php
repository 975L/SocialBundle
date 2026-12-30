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
use c975L\UiBundle\Form\Block\HasAnchorFieldTrait;
use c975L\UiBundle\Service\BlockAnchorSlugger;
use Symfony\Component\Form\FormBuilderInterface;

// Block form only pointing to the share settings singleton, its one field the anchor for menu links
class ShareButtonsDisplayType extends AbstractBlockType
{
    use HasAnchorFieldTrait;

    protected const string TRANSLATION_DOMAIN = 'social';

    public function __construct(private readonly BlockAnchorSlugger $anchorSlugger)
    {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        // No "title" field on this kind - the anchor must be typed explicitly, no slug fallback (same as UiBundle's FeatureBarType)
        $this->addAnchorField($builder, $this->anchorSlugger);
    }
}
