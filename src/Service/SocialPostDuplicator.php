<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Service;

use c975L\SocialBundle\Entity\SocialMedia;
use c975L\SocialBundle\Entity\SocialPost;
use c975L\SocialBundle\Entity\SocialPostTarget;
use c975L\SocialBundle\Namer\SocialMediaNamer;
use c975L\SocialBundle\Repository\SocialPostRepository;

// Copies a post a day later as a draft, uploads getting own files and site files staying references
class SocialPostDuplicator
{
    // How many quarters of an hour from the copy's moment are looked at for a free one: a whole day
    private const int QUARTERS = 96;

    public function __construct(
        private readonly SocialPublisher $socialPublisher,
        private readonly SocialPostRepository $postRepository,
        private readonly string $projectDir,
    ) {
    }

    // Unpersisted copy on connected networks, same time next day or tomorrow, skipping taken quarter hours
    /** @param list<string> $networks */
    public function duplicate(SocialPost $post, array $networks): SocialPost
    {
        $plannedAt = $post->getPlannedAt()->modify('+1 day');
        if ($plannedAt <= new \DateTimeImmutable()) {
            $plannedAt = new \DateTimeImmutable('tomorrow')->setTime((int) $plannedAt->format('G'), (int) $plannedAt->format('i'));
        }

        $copy = new SocialPost($post->getSourceType(), $post->getSourceId(), $post->getTitle(), $post->getUrl(), $post->getImageUrl(), $this->freeMoment($plannedAt));
        $copy->setText($post->getText());

        foreach ($post->getTargets() as $target) {
            // A reshare or a story only where the network still offers it, the same as an imported draft, never one that could only fail
            $network = $target->getNetwork();
            if (\in_array($network, $networks, true)) {
                new SocialPostTarget($copy, $network, $target->getText())
                    ->setComment($target->getComment())
                    ->setReshare($this->socialPublisher->supportsReshare($network) ? $target->getReshare() : null)
                    ->setStory($this->socialPublisher->supportsStory($network) && $target->isStory())
                    ->setRepost($this->socialPublisher->supportsRepost($network) ? $target->getRepost() : null)
                    ->setMadeForKids($this->socialPublisher->supportsMadeForKids($network) ? $target->getMadeForKids() : null);
            }
        }

        foreach ($post->getMedias() as $media) {
            $copied = $this->copyMedia($media, $copy);
            if (null !== $copied) {
                $copy->addMedia($copied);
            }
        }

        return $copy;
    }

    // The first quarter of an hour from $moment that no post holds, a day of them read at once - $moment itself when they all are
    private function freeMoment(\DateTimeImmutable $moment): \DateTimeImmutable
    {
        $moments = array_map(static fn (int $quarter): \DateTimeImmutable => $moment->modify(sprintf('+%d minutes', 15 * $quarter)), range(0, self::QUARTERS - 1));
        $held = $this->postRepository->findTakenAt($moments);
        foreach ($moments as $candidate) {
            if (!isset($held[$candidate->format('Y-m-d H:i')])) {
                return $candidate;
            }
        }

        return $moment;
    }

    // The media for the copy, null when its upload is no longer on disk (purged once the post went out everywhere)
    private function copyMedia(SocialMedia $media, SocialPost $copy): ?SocialMedia
    {
        $filename = (string) $media->getFilename();
        if ($media->isReference()) {
            $copied = SocialMedia::reference($copy, $filename, (string) $media->getMimeType(), $media->getWidth(), $media->getHeight(), $media->getDuration());
            $copied->setSource($media->getSourceType(), $media->getSourceId());
        } else {
            $source = $this->projectDir . '/public/' . $filename;
            $target = SocialMediaNamer::DIRECTORY . '/' . bin2hex(random_bytes(16)) . '.' . pathinfo($filename, \PATHINFO_EXTENSION);
            if ('' === $filename || !is_file($source) || !copy($source, $this->projectDir . '/public/' . $target)) {
                return null;
            }

            $copied = new SocialMedia($copy);
            $copied->setFilename($target);
            $copied->setMimeType($media->getMimeType());
            $copied->setSize($media->getSize());
            $copied->setDimensions($media->getWidth(), $media->getHeight(), $media->getDuration());
        }

        $copied->setAlt($media->getAlt());
        $copied->setPosition($media->getPosition());
        $copied->setNetwork($media->getNetwork());

        return $copied;
    }
}
