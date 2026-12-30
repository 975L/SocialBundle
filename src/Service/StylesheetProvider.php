<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Service;

use c975L\UiBundle\Contract\BundleStylesheetManagementProviderInterface;
use c975L\UiBundle\Contract\BundleStylesheetProviderInterface;

class StylesheetProvider implements BundleStylesheetProviderInterface, BundleStylesheetManagementProviderInterface
{
    public function getStylesheets(): array
    {
        return [
            'bundles/c975lsocial/css/styles.min.css',
        ];
    }

    // Block thumbnails for the back-office picker, public showcases adding the file through their own provider
    public function getManagementStylesheets(): array
    {
        return [
            'bundles/c975lsocial/css/block-thumbs.min.css',
            // The publication's own screens: the calendar and the network badges (see sass/management.scss)
            'bundles/c975lsocial/css/management.min.css',
        ];
    }
}
