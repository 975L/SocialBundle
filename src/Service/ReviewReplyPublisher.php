<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Service;

use c975L\SocialBundle\Contract\ReviewsReplySourceInterface;
use c975L\SocialBundle\Contract\ReviewsSourceInterface;
use c975L\UiBundle\Contract\ReviewReplyPublisherInterface;
use c975L\UiBundle\Entity\Review;

// Pushes the back-office reply to the source platform, the only write an imported review gets, via UiBundle's contract
class ReviewReplyPublisher implements ReviewReplyPublisherInterface
{
    /**
     * @param iterable<ReviewsSourceInterface> $sources
     */
    public function __construct(private readonly iterable $sources)
    {
    }

    // Whether this review's own source can be answered at all and is still connected, which is what tells the admin screen to offer the field
    public function supports(Review $review): bool
    {
        $source = $this->sourceOf($review);

        return null !== $source && $source->isConfigured();
    }

    // Lets the exception through: a reply stored here but refused by the platform would show the visitor an answer the author never received
    public function publish(Review $review): void
    {
        $source = $this->sourceOf($review);
        $externalId = $review->getExternalId();

        // A review with no external id was written on this site and belongs to no platform - supports() already said so, and reaching here means the caller went around it
        if (null === $source || null === $externalId) {
            throw new \RuntimeException(sprintf('The source "%s" does not accept replies.', $review->getSource()));
        }

        $source->reply($externalId, $review->getReplyComment());
    }

    private function sourceOf(Review $review): ?ReviewsReplySourceInterface
    {
        foreach ($this->sources as $source) {
            if ($source instanceof ReviewsReplySourceInterface && $source->getName() === $review->getSource()) {
                return $source;
            }
        }

        return null;
    }
}
