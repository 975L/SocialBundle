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

// Data form of the "social_links_display" block kind - no fields: this block only points at the site-wide "social_links" singleton (see SocialLinksCrudController), it holds no data of its own
class SocialLinksDisplayType extends AbstractBlockType
{
    protected const string TRANSLATION_DOMAIN = 'social';
}
