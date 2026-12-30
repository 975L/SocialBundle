<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Service;

use c975L\SocialBundle\Contract\ReviewsSourceInterface;
use c975L\SocialBundle\Model\ReviewData;
use c975L\UiBundle\Entity\Review;
use c975L\UiBundle\Enum\ReviewStatus;
use c975L\UiBundle\Repository\ReviewRepository;
use Doctrine\ORM\EntityManagerInterface;

// Pulls every source into UiBundle's Review table beside visitor reviews, the only place writing imported ones
class ReviewSynchronizer
{
    /**
     * @param iterable<ReviewsSourceInterface> $sources
     */
    public function __construct(
        private readonly iterable $sources,
        private readonly ReviewRepository $reviewRepository,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    // How many reviews each source imported, keyed by source name; an unconfigured source is skipped rather than failing the run, a site having no reason to configure them all
    /**
     * @return array<string, int>
     */
    public function synchronize(?string $only = null): array
    {
        $imported = [];

        foreach ($this->sources as $source) {
            $name = $source->getName();

            if ((null !== $only && $only !== $name) || !$source->isConfigured()) {
                continue;
            }

            $imported[$name] = $this->synchronizeSource($source);

            // One flush per source: a single one after the loop would lose everything the previous sources imported as soon as the next one fails
            $this->entityManager->flush();
        }

        return $imported;
    }

    // Upserts one source's reviews on its own external ids, so re-running only ever updates what changed, then drops the rows it no longer returns
    private function synchronizeSource(ReviewsSourceInterface $source): int
    {
        $name = $source->getName();
        $count = 0;
        $seen = [];
        $drifted = false;

        foreach ($source->fetch() as $data) {
            // Skips duplicates from Google's paging on mutable updateTime, which would break the flush on source/externalId
            if (isset($seen[$data->externalId])) {
                $drifted = true;
                continue;
            }

            $seen[$data->externalId] = true;

            // Published on arrival only as the platform moderated it, existing reviews keeping their visibility
            $review = $this->reviewRepository->findOneFromSource($name, $data->externalId) ?? new Review()->setStatus(ReviewStatus::Published);
            $review->setSource($name);

            $this->fill($review, $data);
            $this->entityManager->persist($review);
            ++$count;
        }

        // Deletes missing reviews only when results came back, since an empty fetch on a revoked token would wipe all
        if ([] !== $seen && !$drifted) {
            foreach ($this->reviewRepository->findMissing($name, array_keys($seen)) as $removed) {
                $this->entityManager->remove($removed);
            }
        }

        return $count;
    }

    // The source is authoritative on all fields including removed replies, except status which the site decides
    private function fill(Review $review, ReviewData $data): void
    {
        $review
            ->setExternalId($data->externalId)
            ->setAuthorName(mb_substr($data->authorName, 0, 255))
            ->setAuthorAvatarUrl(null !== $data->authorAvatarUrl && \strlen($data->authorAvatarUrl) <= 512 ? $data->authorAvatarUrl : null)
            ->setRating($data->rating)
            ->setComment($data->comment)
            ->setPublishedAt($data->publishedAt)
            ->setReplyComment($data->replyComment)
            ->setRepliedAt($data->repliedAt)
            ->setSourceUrl($data->sourceUrl)
            ->setVerified($data->verified)
        ;
    }
}
