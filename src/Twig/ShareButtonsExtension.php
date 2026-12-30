<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Twig;

use c975L\SocialBundle\Controller\Management\ShareButtonsSettingsCrudController;
use c975L\SocialBundle\Service\ShareButtonsServiceInterface;
use c975L\UiBundle\Entity\Block;
use c975L\UiBundle\Repository\BlockRepository;
use c975L\UiBundle\Service\IconServiceInterface;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGeneratorInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\Cache\TagAwareCacheInterface;
use Twig\Attribute\AsTwigFunction;
use Twig\Environment;

// Builds direct share urls at render, without the old redirect route and its double urlencode
class ShareButtonsExtension
{
    // Kind of the share settings singleton Block, a literal like SocialLinkExtension's "social_links"
    private const string SETTINGS_KIND = 'share_buttons_settings';

    public function __construct(
        private readonly ShareButtonsServiceInterface $shareButtonsService,
        private readonly IconServiceInterface $iconService,
        private readonly RequestStack $requestStack,
        private readonly BlockRepository $blockRepository,
        private readonly TagAwareCacheInterface $cache,
        private readonly AdminUrlGeneratorInterface $adminUrlGenerator,
    ) {
    }

    // Editor link to the settings singleton or its creation, null if the admin url fails to avoid breaking pages
    #[AsTwigFunction('share_buttons_edit_url')]
    public function getEditUrl(): ?string
    {
        $settingsBlock = $this->getSettingsBlock();

        $adminUrl = $this->adminUrlGenerator
            ->unsetAll()
            ->setController(ShareButtonsSettingsCrudController::class)
        ;

        try {
            return null !== $settingsBlock?->getId()
                ? $adminUrl->setAction(Action::EDIT)->setEntityId($settingsBlock->getId())->generateUrl()
                : $adminUrl->setAction(Action::NEW)->generateUrl();
        } catch (\Throwable) {
            return null;
        }
    }

    // Settings or share_buttons() defaults, null $id using the singleton anchor and null $url the current page
    #[AsTwigFunction('share_buttons_default', needsEnvironment: true, isSafe: ['html'])]
    public function renderDefaultShareButtons(Environment $environment, ?string $id = null, ?string $url = null): string
    {
        $settings = $this->getSettingsBlock()?->getData() ?? [];

        return $this->renderShareButtons(
            $environment,
            // All networks unchecked falls back to defaults, "??" not catching an empty array, hiding is a config key
            ($settings['networks'] ?? []) ?: 'main',
            // A singleton saved before shape and fill became two settings only carries the old "style", which is ignored: it renders at these defaults until an admin saves the form again
            $settings['shape'] ?? 'wide',
            $settings['fill'] ?? 'solid',
            url: $url,
            id: $this->defaultAnchor($settings, $id),
            // Shown unless an admin unchecked it - a singleton saved before this setting existed carries no key at all, and the line is what the band is meant to look like
            displayIntro: $settings['displayIntro'] ?? true,
        );
    }

    // The anchor the caller asked for, an empty string meaning "no anchor at all" rather than "the saved one" - only an omitted argument falls back on what the singleton carries
    private function defaultAnchor(array $settings, ?string $id): ?string
    {
        return null !== $id ? ($id ?: null) : ($settings['anchor'] ?? null);
    }

    // Cross-request cache of the singleton Block, invalidated on save, safe as only getData() is read
    private function getSettingsBlock(): ?Block
    {
        return $this->cache->get('singleton_block_' . self::SETTINGS_KIND, function (ItemInterface $item): ?Block {
            $item->expiresAfter(null);
            $item->tag(['singleton_block_' . self::SETTINGS_KIND]);

            return $this->blockRepository->findOneByKind(self::SETTINGS_KIND);
        });
    }

    /**
     * @param string[]|'main' $networks list of network keys, or 'main' for the default set
     */
    #[AsTwigFunction('share_buttons', needsEnvironment: true, isSafe: ['html'])]
    public function renderShareButtons(
        Environment $environment,
        array | string $networks = 'main',
        string $shape = 'wide',
        string $fill = 'solid',
        string $alignment = 'center',
        bool $displayIcon = true,
        bool $displayText = false,
        ?string $url = null,
        ?string $id = null,
        bool $displayIntro = false,
    ): string {
        $networks = 'main' === $networks ? $this->shareButtonsService->getMainNetworks() : $networks;
        $pageUrl = $url ?? $this->requestStack->getCurrentRequest()?->getUri() ?? '';
        // Uses UiBundle's brand SVGs by key, so overriding icons in public/icons/ affects both features
        $icons = $this->iconService->getIcons();

        $buttons = [];
        foreach ($networks as $network) {
            $shareUrl = $this->shareButtonsService->getShareUrl($network, $pageUrl);
            if (null !== $shareUrl) {
                $buttons[] = [
                    'network' => $network,
                    'url' => $shareUrl,
                    'icon' => $icons[$network] ?? null,
                ];
            }
        }

        if ([] === $buttons) {
            return '';
        }

        return $environment->render('@c975LSocial/shareButtons/ShareButtons.html.twig', [
            'buttons' => $buttons,
            'shape' => $shape,
            'fill' => $fill,
            'alignment' => $alignment,
            'displayIcon' => $displayIcon,
            'displayText' => $displayText,
            'id' => $id,
            'displayIntro' => $displayIntro,
        ]);
    }
}
