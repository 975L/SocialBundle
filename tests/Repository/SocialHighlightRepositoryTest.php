<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Tests\Repository;

use c975L\SocialBundle\Entity\SocialHighlight;
use c975L\SocialBundle\Repository\SocialHighlightRepository;
use PHPUnit\Framework\TestCase;

class SocialHighlightRepositoryTest extends TestCase
{
    // The repository holding the highlights given, the database left out
    private function repository(SocialHighlight ...$highlights): SocialHighlightRepository
    {
        $repository = $this->createPartialMock(SocialHighlightRepository::class, ['findAll']);
        $repository->expects($this->once())->method('findAll')->willReturn($highlights);

        return $repository;
    }

    // By their date in the year then their title, whatever their year
    public function testFindOrdered(): void
    {
        $repository = $this->repository(
            new SocialHighlight()->setTitle('item-3')->setDay(new \DateTimeImmutable('2026-12-24')),
            new SocialHighlight()->setTitle('item-2')->setDay(new \DateTimeImmutable('2027-02-14')),
            new SocialHighlight()->setTitle('item-1')->setDay(new \DateTimeImmutable('2028-02-14')),
        );

        $this->assertSame(['item-1', 'item-2', 'item-3'], array_map(static fn (SocialHighlight $highlight): string => $highlight->getTitle(), $repository->findOrdered()));
    }

    // One row per day in the period, in their order, a yearly highlight coming once per year
    public function testFindBetween(): void
    {
        $repository = $this->repository(
            new SocialHighlight()->setTitle('item-1')->setDay(new \DateTimeImmutable('2026-12-24'))->setYearly(true),
            new SocialHighlight()->setTitle('item-2')->setDay(new \DateTimeImmutable('2027-01-01')),
            new SocialHighlight()->setTitle('item-3')->setDay(new \DateTimeImmutable('2027-03-01')),
        );

        $rows = $repository->findBetween(new \DateTimeImmutable('2026-12-06'), new \DateTimeImmutable('2028-01-05'));

        $this->assertSame([['2026-12-24', 'item-1'], ['2027-01-01', 'item-2'], ['2027-03-01', 'item-3'], ['2027-12-24', 'item-1']], array_map(static fn (array $row): array => [$row['day']->format('Y-m-d'), $row['highlight']->getTitle()], $rows));
    }
}
