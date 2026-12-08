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
use c975L\SocialBundle\Entity\SocialSeries;
use c975L\SocialBundle\Repository\SocialSeriesRepository;
use c975L\SocialBundle\Repository\SocialSlotRepository;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Clock\ClockInterface;
use Symfony\Component\HttpFoundation\File\File;

// A series of drafts, one per moment from a start at a steady pace - its texts one generic text, the site's AI writing each from one instruction, or the next contents of the sources. The series is kept with its settings (see SocialSeries): its drafts are read, corrected and approved one by one, or together from the list, and it is prolonged from its last post with the same settings
class SocialSeriesGenerator
{
    public const string MODE_TEXT = 'text';

    public const string MODE_AI = 'ai';

    public const string MODE_SOURCE = 'source';

    // Drafts written elsewhere and imported whole (see SocialDraftImporter): nothing to prolong them with, the next ones being imported in turn
    public const string MODE_IMPORT = 'import';

    // Where a series' media is written, under public/
    public const string DIRECTORY = 'medias/social/series';

    // The paces: every N days (1 every day, 2 every other day, 7 every week), some days of the week, or every month
    public const array FREQUENCIES = ['days', 'weekdays', 'month'];

    // A series is generated again once it has gone out: neither a pace nor a gap longer than a month
    public const int MAX_INTERVAL = 31;

    // How far a prolongation reading dates looks past days without content when no end is given: every date of the year has then been asked
    private const string DATED_REACH = '+1 year';

    // How many rounds at its pace a series ended a while ago goes through to reach the moments still to come
    private const int MAX_PACE_ROUNDS = 400;

    public function __construct(
        private readonly SocialPublisher $socialPublisher,
        private readonly SocialPostWriter $writer,
        private readonly SocialMediaFile $mediaFile,
        private readonly EntityManagerInterface $entityManager,
        private readonly SocialSeriesRepository $seriesRepository,
        private readonly SocialSlotRepository $slotRepository,
        private readonly SocialSlotFinder $slotFinder,
        private readonly ClockInterface $clock,
        private readonly string $projectDir,
    ) {
    }

    // The moments of the series, the first at $start - or, for some days of the week (ISO numbers, 1 for Monday), the first of those days from $start, at its time. Every month keeps the day of $start, the last of a month too short for it
    /**
     * @param list<int> $weekdays
     *
     * @return list<\DateTimeImmutable>
     */
    public function moments(\DateTimeImmutable $start, int $count, string $frequency, int $interval = 1, array $weekdays = []): array
    {
        $moments = [];
        $moment = $start;
        while (\count($moments) < $count) {
            if ('weekdays' === $frequency && [] !== $weekdays) {
                if (\in_array((int) $moment->format('N'), $weekdays, true)) {
                    $moments[] = $moment;
                }
                $moment = $moment->modify('+1 day');
                continue;
            }

            // Counted from $start, never from the moment before: 31 January, 28 February, then 31 March again rather than 3 March
            if ('month' === $frequency) {
                $moments[] = $this->monthsAfter($start, \count($moments));
                continue;
            }

            $moments[] = $moment;
            $moment = $moment->modify(sprintf('+%d days', max(1, min(self::MAX_INTERVAL, $interval))));
        }

        return $moments;
    }

    // $months after $start at its time, on $day (the day of $start by default), the last day of a month too short for it
    private function monthsAfter(\DateTimeImmutable $start, int $months, ?int $day = null): \DateTimeImmutable
    {
        $month = $start->modify('first day of this month')->modify(sprintf('+%d months', $months));

        return $month->setDate((int) $month->format('Y'), (int) $month->format('n'), min($day ?? (int) $start->format('j'), (int) $month->format('t')));
    }

    // The series saved and its drafts made from $start - a media given stored once, for every draft and every prolongation to reference
    /** @return list<SocialPost> */
    public function generate(SocialSeries $series, \DateTimeImmutable $start, ?File $media = null): array
    {
        if (null !== $media) {
            $stored = $this->store($media);
            $series->setMedia([...$stored, (int) filesize($this->projectDir . '/public/' . $stored[0])]);
        }
        $this->entityManager->persist($series);

        $posts = $this->make($series, $this->moments($start, $series->getCount(), $series->getFrequency(), $series->getInterval(), $series->getWeekdays()));

        // No draft made keeps nothing: neither an empty series, nor its media
        if ([] === $posts) {
            $this->entityManager->remove($series);
            $this->entityManager->flush();
            if (isset($stored) && is_file($this->projectDir . '/public/' . $stored[0])) {
                unlink($this->projectDir . '/public/' . $stored[0]);
            }
        }

        return $posts;
    }

    // As many drafts again, from the moment after the series' last post, at its pace - none for a series whose posts were all deleted, and none past $until when given. Its ending is announced again once this new end comes near. A series reading dates goes on past a stretch without content, which would otherwise stop it for good, its last post staying the same - but not past an AI giving no text, whose contents would be lost
    /** @return list<SocialPost> */
    public function prolong(SocialSeries $series, ?\DateTimeImmutable $until = null): array
    {
        $last = $this->seriesRepository->findLastPlannedAt($series);
        if (null === $last) {
            return [];
        }

        $readsDates = $this->readsDates($series);
        $limit = $until ?? ($readsDates ? max($last, $this->clock->now())->modify(self::DATED_REACH) : null);
        $textMissing = false;
        do {
            $moments = $this->prolongMoments($series, $last, $limit);
            $posts = [] === $moments ? [] : $this->make($series, $moments, $textMissing);
            $last = [] === $moments ? $last : end($moments);
        } while ($readsDates && !$textMissing && [] === $posts && [] !== $moments);

        return $posts;
    }

    // Whether the series' contents depend on the date of each draft: drawn from its sources, one of them choosing by date
    private function readsDates(SocialSeries $series): bool
    {
        return (self::MODE_SOURCE === $series->getMode() || [] !== $series->getSources()) && $this->socialPublisher->hasDatedSource($series->getSources());
    }

    // The moments a prolongation from $last takes, on the series' slots of the template week when it has some, else at its pace - a minute another post holds passed over, none gone already, none past $until when given - none for an imported series, its next posts being imported. Nothing is written, so a dry run counts them
    /** @return list<\DateTimeImmutable> */
    public function prolongMoments(SocialSeries $series, \DateTimeImmutable $last, ?\DateTimeImmutable $until = null): array
    {
        if (self::MODE_IMPORT === $series->getMode()) {
            return [];
        }

        $slots = $this->slotRepository->findBySeries($series);
        if ([] !== $slots) {
            return $this->slotFinder->free($slots, max($last, $this->clock->now()), $series->getCount(), $until)[0];
        }

        return $this->slotFinder->split($this->comingPaceMoments($series, $last, $until))[0];
    }

    // The moments at the series' pace after $last, none past $until when given, whether another post holds them or not
    /** @return list<\DateTimeImmutable> */
    private function paceMoments(SocialSeries $series, \DateTimeImmutable $last, ?\DateTimeImmutable $until): array
    {
        // A monthly series keeps the day of its first post: after 28 February, 31 March again for a series of the 31st
        if ('month' === $series->getFrequency()) {
            $day = (int) ($this->seriesRepository->findFirstPlannedAt($series) ?? $last)->format('j');
            $moments = array_map(fn (int $months): \DateTimeImmutable => $this->monthsAfter($last, $months, $day), range(1, max(1, $series->getCount())));

            return null === $until ? $moments : array_values(array_filter($moments, static fn (\DateTimeImmutable $moment): bool => $moment <= $until));
        }

        $start = match ($series->getFrequency()) {
            'weekdays' => $last->modify('+1 day'),
            default => $last->modify(sprintf('+%d days', max(1, $series->getInterval()))),
        };
        $moments = $this->moments($start, $series->getCount(), $series->getFrequency(), $series->getInterval(), $series->getWeekdays());

        return null === $until ? $moments : array_values(array_filter($moments, static fn (\DateTimeImmutable $moment): bool => $moment <= $until));
    }

    // The minutes a prolongation from $last passes over, on the series' slots or at its pace, another post holding them, with that post's title - none for an imported series
    /** @return array<string, string> */
    public function skippedMoments(SocialSeries $series, \DateTimeImmutable $last, ?\DateTimeImmutable $until = null): array
    {
        if (self::MODE_IMPORT === $series->getMode()) {
            return [];
        }

        $slots = $this->slotRepository->findBySeries($series);

        return [] !== $slots ? $this->slotFinder->free($slots, max($last, $this->clock->now()), $series->getCount(), $until)[1] : $this->slotFinder->split($this->comingPaceMoments($series, $last, $until))[1];
    }

    // As many moments at the series' pace as it counts, all still to come: a series ended a while ago goes on past the ones gone already, in its own rhythm
    /** @return list<\DateTimeImmutable> */
    private function comingPaceMoments(SocialSeries $series, \DateTimeImmutable $last, ?\DateTimeImmutable $until): array
    {
        $now = $this->clock->now();
        $coming = [];
        for ($round = 0; \count($coming) < max(1, $series->getCount()) && $round < self::MAX_PACE_ROUNDS; ++$round) {
            $moments = $this->paceMoments($series, $last, $until);
            if ([] === $moments) {
                break;
            }
            $coming = [...$coming, ...array_filter($moments, static fn (\DateTimeImmutable $moment): bool => $moment > $now)];
            $last = end($moments);
        }

        return \array_slice($coming, 0, max(1, $series->getCount()));
    }

    // The drafts of the series at its moments, on its networks - fewer than asked when the AI answers fewer texts or the sources run out, a dated source only passing over the moments without content. With sources picked, each draft written from a text takes the picture of their next content with one, reserved as a draft of its own is; the series' media goes with every draft instead, any content then taken. $textMissing says the AI left a draft without a text
    /**
     * @param list<\DateTimeImmutable> $moments
     *
     * @return list<SocialPost>
     */
    private function make(SocialSeries $series, array $moments, bool &$textMissing = false): array
    {
        $networks = $series->getNetworks();
        $sources = $series->getSources();

        if (self::MODE_SOURCE === $series->getMode()) {
            $posts = $this->socialPublisher->prepareDrafts($moments, $sources);
            foreach ($posts as $post) {
                $post->setNetworks($networks);
                $post->setSeries($series);
                $this->tickStories($series, $post);
            }
            $this->entityManager->flush();

            return $posts;
        }

        $media = $series->getMedia();
        $passesOver = $this->readsDates($series);
        $texts = null;

        $posts = [];
        foreach ($moments as $moment) {
            $post = [] === $sources ? $this->socialPublisher->createManual($moment) : $this->socialPublisher->createFromSources($moment, $sources, null === $media);
            if (null === $post) {
                if ($passesOver) {
                    continue;
                }
                break;
            }
            // Asked of the AI once a draft exists, a stretch without content costing no call
            $texts ??= self::MODE_AI === $series->getMode() ? $this->writer->variants($series->getText(), \count($moments), $this->shortestLength($networks)) : array_fill(0, \count($moments), $series->getText());
            $text = $texts[\count($posts)] ?? null;
            if (null === $text) {
                $textMissing = true;
                break;
            }
            $post->setSeries($series);
            $post->setNetworks($networks);
            $post->setText($text);
            $this->socialPublisher->rewriteTargets($post);
            $this->socialPublisher->addTargets($post, $post->takeAddedNetworks());
            $this->tickStories($series, $post);
            if (null !== $media) {
                $post->addMedia(SocialMedia::reference($post, $media[0], $media[1], $media[2], $media[3], $media[4])->setSize($media[5]));
            }
            // Saved one by one with sources picked, so the next draft's content is picked among the ones not taken yet
            $this->entityManager->persist($post);
            if ([] !== $sources) {
                $this->entityManager->flush();
            }
            $posts[] = $post;
        }
        $this->entityManager->flush();

        return $posts;
    }

    // A series asking for stories ticks "Also as a story" on each of the post's networks that take one
    private function tickStories(SocialSeries $series, SocialPost $post): void
    {
        if (!$series->isStory()) {
            return;
        }

        foreach ($post->getTargets() as $target) {
            if ($this->socialPublisher->supportsStory($target->getNetwork())) {
                $target->setStory(true);
            }
        }
    }

    // The AI writes for the shortest network ticked, so one text suits them all
    /** @param list<string> $networks */
    private function shortestLength(array $networks): int
    {
        $lengths = array_filter(array_map($this->socialPublisher->getMaxLength(...), $networks));

        return [] === $lengths ? 300 : min($lengths);
    }

    // A series' media, written once in a folder of its own - a picture as the same JPEG an upload becomes - and measured. Only referenced by its drafts, it is kept when they are purged
    /** @return array{0: string, 1: string, 2: ?int, 3: ?int, 4: ?float} */
    public function store(File $media): array
    {
        $video = \in_array($media->getMimeType(), SocialMedia::VIDEO_TYPES, true);
        $name = self::DIRECTORY . '/' . bin2hex(random_bytes(16)) . '.' . ($video ? ('video/quicktime' === $media->getMimeType() ? 'mov' : 'mp4') : 'jpg');
        $mimeType = $video ? (string) $media->getMimeType() : 'image/jpeg';
        $moved = $media->move($this->projectDir . '/public/' . \dirname($name), basename($name));
        if (!$video) {
            $this->mediaFile->toJpeg($moved->getPathname());
        }
        [$width, $height, $duration] = $this->mediaFile->measure($moved->getPathname(), $video);

        return [$name, $mimeType, $width, $height, $duration];
    }
}
