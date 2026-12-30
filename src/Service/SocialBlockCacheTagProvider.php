<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Service;

use c975L\SocialBundle\Twig\SocialLinkExtension;
use c975L\UiBundle\Contract\BlockCacheTagProviderInterface;
use c975L\UiBundle\Entity\Block;
use c975L\UiBundle\Service\ReviewCollectionSourceProvider;

// Each entry borrows the tag of what it renders, so "social_links_display" carries the singleton's tag
class SocialBlockCacheTagProvider implements BlockCacheTagProviderInterface
{
    public function getCacheTagResolvers(): array
    {
        return [
            'social_links_display' => static fn (Block $block): array => [SocialLinkExtension::CACHE_TAG],
            // "social_links" also prints the Google listing read from the config, whose change drops this same tag (GoogleReviewsCacheInvalidationListener)
            'social_links' => static fn (Block $block): array => [SocialLinkExtension::CACHE_TAG],
            // "google_reviews" renders reviews, so it uses their tag, emptied by UiBundle on every flush touching one
            'google_reviews' => static fn (Block $block): array => [ReviewCollectionSourceProvider::CACHE_TAG],
        ];
    }
}
