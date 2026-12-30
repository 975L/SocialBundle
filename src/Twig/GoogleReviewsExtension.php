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
use c975L\UiBundle\Repository\ReviewRepository;
use c975L\UiBundle\Service\ReviewCollectionSourceProvider;
use Twig\Attribute\AsTwigFunction;

// Imported Google reviews left displayed, regardless of "ui-enable-reviews" which governs visitor reviews
class GoogleReviewsExtension
{
    public function __construct(
        private readonly ReviewRepository $reviewRepository,
        private readonly ConfigServiceInterface $configService,
    ) {
    }

    // Cards mapped like the "collection" block, the average covering all displayed reviews, not only "limit"
    /**
     * @return array{items: array<int, array<string, mixed>>, count: int, average: float|null, listingUrl: string|null}
     */
    #[AsTwigFunction('social_google_reviews')]
    public function getGoogleReviews(?int $limit = null): array
    {
        $items = [];
        foreach ($this->reviewRepository->findForDisplay(GoogleBusinessProfileSource::NAME, null !== $limit && $limit > 0 ? $limit : null) as $review) {
            $item = ReviewCollectionSourceProvider::buildItem($review);
            $items[] = [
                ...$item->data,
                'title' => $item->title,
                'content' => $item->description,
                'url' => $item->url,
                'imageUrl' => $item->imageUrl,
            ];
        }

        // Asked only when something is drawn: an empty block renders nothing, the aggregate included
        $aggregate = [] === $items ? ['count' => 0, 'average' => null] : $this->reviewRepository->getAggregate(GoogleBusinessProfileSource::NAME);
        $listingUrl = $this->configService->get(GoogleBusinessProfileSource::LISTING_URL);

        return [
            'items' => $items,
            'count' => $aggregate['count'],
            'average' => $aggregate['average'],
            'listingUrl' => is_string($listingUrl) && '' !== trim($listingUrl) ? trim($listingUrl) : null,
        ];
    }
}
