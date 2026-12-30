<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Twig;

use c975L\ConfigBundle\Service\ConfigServiceInterface;
use c975L\SocialBundle\Service\GoogleBusinessProfileSource;
use c975L\UiBundle\Entity\Block;
use c975L\UiBundle\Repository\BlockRepository;
use c975L\UiBundle\Service\IconServiceInterface;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\Cache\TagAwareCacheInterface;
use Twig\Attribute\AsTwigFunction;

class SocialLinkExtension
{
    // Tag of the cached singleton and renders, dropped on block save or Google listing url change
    public const string CACHE_TAG = 'singleton_block_' . self::KIND;

    // Kind of the "social_links" singleton Block (see SocialLinksCrudController)
    private const string KIND = 'social_links';

    // The networks whose name is not their key capitalized - every other one reads as "Facebook" from "facebook"
    private const array LABELS = [
        'applepodcasts' => 'Apple Podcasts',
        'github' => 'GitHub',
        'linkedin' => 'LinkedIn',
        'soundcloud' => 'SoundCloud',
        'tiktok' => 'TikTok',
        'vk' => 'VK',
        'wechat' => 'WeChat',
        'whatsapp' => 'WhatsApp',
        'wordpress' => 'WordPress',
        'youtube' => 'YouTube',
    ];

    public function __construct(
        private readonly BlockRepository $blockRepository,
        private readonly IconServiceInterface $iconService,
        private readonly TagAwareCacheInterface $cache,
        private readonly ConfigServiceInterface $configService,
    ) {
    }

    // Cross-request cache of the footer links Block, safe since its template only reads block.data
    #[AsTwigFunction('social_link_block')]
    public function getSocialLinkBlock(): ?Block
    {
        return $this->cache->get(self::CACHE_TAG, function (ItemInterface $item): ?Block {
            $item->expiresAfter(null);
            $item->tag([self::CACHE_TAG]);

            return $this->blockRepository->findOneByKind(self::KIND);
        });
    }

    // Maps a "network" key to one flat icon whatever "iconStyle", which only recolors it via CSS
    #[AsTwigFunction('social_link_icon')]
    public function getSocialLinkIcon(string $network): ?string
    {
        return $this->iconService->getIcons()[$network] ?? null;
    }

    // The network's name as its brand writes it, for the link's label and aria-label
    #[AsTwigFunction('social_link_label')]
    public function getSocialLinkLabel(string $network): string
    {
        return self::LABELS[$network] ?? ucfirst($network);
    }

    // The block's links followed by the Google listing, read from "social-google-listing-url" rather than retyped - left out while the key is empty or when a link already points to it
    /**
     * @param array<mixed> $links
     *
     * @return array<mixed>
     */
    #[AsTwigFunction('social_links_with_listing')]
    public function getLinksWithListing(array $links): array
    {
        $listing = trim((string) $this->configService->get(GoogleBusinessProfileSource::LISTING_URL));
        if ('' === $listing || \in_array($listing, array_column($links, 'url'), true)) {
            return $links;
        }

        return [...$links, ['network' => 'google', 'url' => $listing]];
    }
}
