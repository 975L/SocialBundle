<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Tests\Entity;

use c975L\SocialBundle\Entity\SocialHighlight;
use PHPUnit\Framework\TestCase;

class SocialHighlightTest extends TestCase
{
    // The days of a highlight from one day to another, both included, as written
    /** @return list<string> */
    private function days(SocialHighlight $highlight, string $start, string $end): array
    {
        return array_map(static fn (\DateTimeImmutable $day): string => $day->format('Y-m-d'), $highlight->daysBetween(new \DateTimeImmutable($start), new \DateTimeImmutable($end)));
    }

    // A highlight of one day falls on it only, both ends of the period included
    public function testAHighlightOfOneDay(): void
    {
        $highlight = new SocialHighlight()->setTitle(' item-1 ')->setDay(new \DateTimeImmutable('2026-12-24 18:00'));

        $this->assertSame('item-1', $highlight->getTitle());
        $this->assertSame(['2026-12-24'], $this->days($highlight, '2026-12-24 10:00', '2026-12-24'));
        $this->assertSame([], $this->days($highlight, '2027-12-01', '2027-12-31'));
    }

    // A yearly highlight comes back each year from its first one, never before it
    public function testAYearlyHighlightComesBackEachYear(): void
    {
        $highlight = new SocialHighlight()->setDay(new \DateTimeImmutable('2026-12-24'))->setYearly(true);

        $this->assertSame(['2026-12-24', '2027-12-24'], $this->days($highlight, '2025-12-06', '2028-01-05'));
        $this->assertSame([], $this->days($highlight, '2027-01-01', '2027-12-23'));
    }

    // A yearly 29 February falls on leap years only
    public function testAYearly29FebruaryFallsOnLeapYearsOnly(): void
    {
        $highlight = new SocialHighlight()->setDay(new \DateTimeImmutable('2024-02-29'))->setYearly(true);

        $this->assertSame(['2028-02-29'], $this->days($highlight, '2026-01-01', '2028-12-31'));
    }

    // A highlight without a day falls on none, and blank instructions are none
    public function testAHighlightWithoutADayFallsOnNone(): void
    {
        $highlight = new SocialHighlight()->setInstructions('  ');

        $this->assertSame([], $this->days($highlight, '2026-01-01', '2026-12-31'));
        $this->assertNull($highlight->getInstructions());
    }
}
