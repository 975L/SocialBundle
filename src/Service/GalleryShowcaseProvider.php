<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Service;

use c975L\SocialBundle\Form\Block\SocialLinksType;
use c975L\UiBundle\Contract\GalleryShowcaseProviderInterface;
use c975L\UiBundle\Service\IconServiceInterface;
use Symfony\Contracts\Translation\TranslatorInterface;
use Twig\Environment;

// Showcases social, share and review styles with fixed samples, as singletons defeat BlockFixtureProviderInterface
class GalleryShowcaseProvider implements GalleryShowcaseProviderInterface
{
    private const array SOCIAL_LINKS_NETWORKS = ['facebook', 'bluesky', 'linkedin'];
    private const array SHARE_BUTTONS_NETWORKS = ['facebook', 'bluesky', 'pinterest'];
    // Author and rating of each sample review, their texts translated (label.gallery_showcase_google_reviews_sample_*)
    private const array GOOGLE_REVIEWS_SAMPLE = [['Marie L.', 5], ['Thomas B.', 5], ['Sophie R.', 4], ['Karim D.', 5]];

    public function __construct(
        private readonly Environment $twig,
        private readonly ShareButtonsServiceInterface $shareButtonsService,
        private readonly IconServiceInterface $iconService,
        private readonly TranslatorInterface $translator,
    ) {
    }

    public function getShowcases(): array
    {
        return [
            // Preview of "social_links_display" without the singleton, its empty card suppressed by setting "kind"
            $this->translator->trans('label.gallery_showcase_social_links', [], 'social') => [
                'description' => $this->translator->trans('label.gallery_showcase_social_links_description', [], 'social'),
                'kind' => 'social_links_display',
                'variants' => $this->socialLinksVariants(),
            ],
            // Preview of "share_buttons_display" with sample networks, needing no "wide" as CSS override suffices
            $this->translator->trans('label.gallery_showcase_share_buttons', [], 'social') => [
                'description' => $this->translator->trans('label.gallery_showcase_share_buttons_description', [], 'social'),
                'kind' => 'share_buttons_display',
                'variants' => $this->shareButtonsVariants(),
            ],
            // Preview of "google_reviews" with sample reviews, as real content comes from the moderation list
            $this->translator->trans('label.gallery_showcase_google_reviews', [], 'social') => [
                'description' => $this->translator->trans('label.gallery_showcase_google_reviews_description', [], 'social'),
                'kind' => 'google_reviews',
                'variants' => [
                    $this->translator->trans('block.google_reviews', [], 'social') => $this->googleReviewsVariant(),
                ],
            ],
        ];
    }

    // Four reviews, so the row shows its arrows and dots on a computer too. Not verified, as the Google ones never are
    private function googleReviewsVariant(): string
    {
        $items = [];
        foreach (self::GOOGLE_REVIEWS_SAMPLE as $index => [$author, $rating]) {
            $items[] = [
                'id' => $index + 1,
                'title' => $author,
                'content' => $this->translator->trans('label.gallery_showcase_google_reviews_sample_' . ($index + 1), [], 'social'),
                'url' => null,
                'imageUrl' => null,
                'rating' => $rating,
                'publishedAt' => new \DateTimeImmutable(sprintf('-%d days', 7 * ($index + 1))),
                'replyComment' => null,
                'repliedAt' => null,
                'source' => GoogleBusinessProfileSource::NAME,
                'verified' => false,
            ];
        }

        return $this->twig->render('@c975LSocial/reviews/GoogleReviews.html.twig', [
            'id' => 'gallery-google-reviews',
            'anchorId' => '',
            'title' => '',
            'duration' => 0,
            'reviews' => [
                'items' => $items,
                'count' => count($items),
                'average' => round(array_sum(array_column(self::GOOGLE_REVIEWS_SAMPLE, 1)) / count($items), 1),
                'listingUrl' => '#',
            ],
        ]);
    }

    // One card per SocialLinksType::ICON_STYLES through the real adapter with sample links and no Google listing
    private function socialLinksVariants(): array
    {
        $links = array_map(
            static fn (string $network): array => ['network' => $network, 'url' => '#', 'customLabel' => '', 'customIcon' => ''],
            self::SOCIAL_LINKS_NETWORKS
        );

        $variants = [];
        foreach (SocialLinksType::ICON_STYLES as $style) {
            $variants[ucfirst($style)] = $this->twig->render('@c975LSocial/blocks/SocialLinks.html.twig', [
                'links' => $links,
                'iconStyle' => $style,
                'displayLabel' => true,
                'withListing' => false,
            ]);
        }

        return $variants;
    }

    // One card per shape then per fill, not all crossed, with displayText off as buttons are too narrow for names
    private function shareButtonsVariants(): array
    {
        $icons = $this->iconService->getIcons();
        $buttons = array_map(
            static fn (string $network): array => ['network' => $network, 'url' => '#', 'icon' => $icons[$network] ?? null],
            self::SHARE_BUTTONS_NETWORKS
        );

        $variants = [];
        foreach ($this->shareButtonsService->getShapes() as $shape) {
            $variants[ucfirst($shape)] = $this->renderShareButtons($buttons, $shape, 'solid');
        }

        // "circle" rather than the default shape: the three carry a border or no background at all, which a 65x50 box shows off less clearly than a round one
        foreach (array_diff($this->shareButtonsService->getFills(), ['solid']) as $fill) {
            $variants[ucfirst($fill)] = $this->renderShareButtons($buttons, 'circle', $fill);
        }

        return $variants;
    }

    // Wraps "transparent" in a stand-in band, else its card looks empty, without changing ShareButtons.html.twig
    private function renderShareButtons(array $buttons, string $shape, string $fill): string
    {
        $rendered = $this->twig->render('@c975LSocial/shareButtons/ShareButtons.html.twig', [
            'buttons' => $buttons,
            'shape' => $shape,
            'fill' => $fill,
            'alignment' => 'center',
            'displayIcon' => true,
            'displayText' => false,
        ]);

        return 'transparent' === $fill
            ? '<div class="social-share--preview-backdrop">' . $rendered . '</div>'
            : $rendered;
    }
}
