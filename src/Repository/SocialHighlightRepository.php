<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Repository;

use c975L\SocialBundle\Entity\SocialHighlight;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<SocialHighlight>
 */
class SocialHighlightRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SocialHighlight::class);
    }

    // Every highlight, by its date in the year then its title, the plan placing each one on its days
    /** @return list<SocialHighlight> */
    public function findOrdered(): array
    {
        /** @var list<SocialHighlight> $highlights */
        $highlights = $this->findAll();
        usort($highlights, static fn (SocialHighlight $a, SocialHighlight $b): int => [$a->getDay()?->format('m-d'), $a->getTitle()] <=> [$b->getDay()?->format('m-d'), $b->getTitle()]);

        return $highlights;
    }

    // The highlights falling from $start to $end included, one row per day, in their order
    /** @return list<array{day: \DateTimeImmutable, highlight: SocialHighlight}> */
    public function findBetween(\DateTimeImmutable $start, \DateTimeImmutable $end): array
    {
        $rows = [];
        foreach ($this->findAll() as $highlight) {
            foreach ($highlight->daysBetween($start, $end) as $day) {
                $rows[] = ['day' => $day, 'highlight' => $highlight];
            }
        }
        usort($rows, static fn (array $a, array $b): int => [$a['day'], $a['highlight']->getTitle()] <=> [$b['day'], $b['highlight']->getTitle()]);

        return $rows;
    }
}
