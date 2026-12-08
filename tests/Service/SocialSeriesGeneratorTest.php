<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Tests\Service;

use c975L\SocialBundle\Entity\SocialPost;
use c975L\SocialBundle\Entity\SocialPostTarget;
use c975L\SocialBundle\Entity\SocialSeries;
use c975L\SocialBundle\Entity\SocialSlot;
use c975L\SocialBundle\Repository\SocialPostRepository;
use c975L\SocialBundle\Repository\SocialSeriesRepository;
use c975L\SocialBundle\Repository\SocialSlotRepository;
use c975L\SocialBundle\Service\SocialMediaFile;
use c975L\SocialBundle\Service\SocialPostWriter;
use c975L\SocialBundle\Service\SocialPublisher;
use c975L\SocialBundle\Service\SocialSeriesGenerator;
use c975L\SocialBundle\Service\SocialSlotCalendar;
use c975L\SocialBundle\Service\SocialSlotFinder;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Clock\MockClock;
use Symfony\Component\HttpFoundation\File\File;

class SocialSeriesGeneratorTest extends TestCase
{
    /** @var list<array{0: list<\DateTimeImmutable>, 1: list<string>}> */
    private array $drafted = [];

    // The moment the generator takes as now, before every fixture's last post unless a test moves it
    private ?MockClock $clock = null;

    private int $aiCalls = 0;

    // Whether each draft drawn from the sources asked for a content with a picture
    /** @var list<bool> */
    private array $pictured = [];

    // A publisher writing each post's texts from its own, Bluesky, LinkedIn and Instagram connected - Instagram taking stories
    private function generator(array $variants = [], ?\DateTimeImmutable $lastPlannedAt = null, ?\DateTimeImmutable $firstPlannedAt = null, array $slots = [], array $taken = []): SocialSeriesGenerator
    {
        $publisher = $this->createStub(SocialPublisher::class);
        $publisher->method('createManual')->willReturnCallback(static function (\DateTimeImmutable $at): SocialPost {
            $post = new SocialPost(SocialPost::SOURCE_MANUAL, bin2hex(random_bytes(4)), '', '', null, $at);
            new SocialPostTarget($post, 'bluesky', '');
            new SocialPostTarget($post, 'linkedin', '');
            new SocialPostTarget($post, 'instagram', '');

            return $post;
        });
        $publisher->method('rewriteTargets')->willReturnCallback(static function (SocialPost $post): void {
            foreach ($post->getTargets() as $target) {
                $target->setText((string) $post->getText());
            }
        });
        // Two photographs left in the galleries picked, then none
        $photos = ['12', '34'];
        $publisher->method('createFromSources')->willReturnCallback(function (\DateTimeImmutable $at, array $sources, bool $pictured = true) use (&$photos): ?SocialPost {
            $this->pictured[] = $pictured;
            $id = array_shift($photos);

            return null === $id ? null : new SocialPost('gallery_media', $id, 'Photo ' . $id, 'https://example.org/photo-' . $id, 'https://example.org/' . $id . '.jpg', $at);
        });
        $publisher->method('supportsStory')->willReturnCallback(static fn (string $network): bool => 'instagram' === $network);
        $publisher->method('getMaxLength')->willReturnCallback(static fn (string $network): ?int => ['bluesky' => 300, 'linkedin' => 3000][$network] ?? null);
        $publisher->method('prepareDrafts')->willReturnCallback(function (array $moments, array $sources): array {
            $this->drafted[] = [$moments, $sources];

            return [];
        });

        $writer = $this->createStub(SocialPostWriter::class);
        $writer->method('variants')->willReturnCallback(static fn (string $instruction, int $count, int $maxLength): array => array_map(static fn (string $text): string => $text . ' ' . $maxLength, $variants));

        $seriesRepository = $this->createStub(SocialSeriesRepository::class);
        $seriesRepository->method('findLastPlannedAt')->willReturn($lastPlannedAt);
        $seriesRepository->method('findFirstPlannedAt')->willReturn($firstPlannedAt);

        return new SocialSeriesGenerator($publisher, $writer, new SocialMediaFile(), $this->createStub(EntityManagerInterface::class), $seriesRepository, $this->slotRepository($slots), new SocialSlotFinder(new SocialSlotCalendar(), $this->postRepository($taken)), $this->clock ?? new MockClock('2026-11-01'), sys_get_temp_dir());
    }

    // A publisher whose only source is dated, holding contents on the days given - the moments it was asked and the AI's calls being recorded
    /**
     * @param list<string> $days
     * @param list<string> $variants
     */
    private function datedGenerator(array $days, \DateTimeImmutable $lastPlannedAt, array $variants = []): SocialSeriesGenerator
    {
        $held = static fn (\DateTimeImmutable $at): bool => \in_array($at->format('Y-m-d'), $days, true);
        $publisher = $this->createStub(SocialPublisher::class);
        $publisher->method('hasDatedSource')->willReturn(true);
        $publisher->method('createFromSources')->willReturnCallback(static fn (\DateTimeImmutable $at): ?SocialPost => $held($at) ? new SocialPost('dated', $at->format('Ymd'), 'Title', 'https://example.org/item', null, $at) : null);
        $publisher->method('prepareDrafts')->willReturnCallback(function (array $moments) use ($held): array {
            $this->drafted[] = [$moments, []];

            return array_values(array_map(static fn (\DateTimeImmutable $at): SocialPost => new SocialPost('dated', $at->format('Ymd'), 'Title', 'https://example.org/item', null, $at), array_filter($moments, $held)));
        });

        $writer = $this->createStub(SocialPostWriter::class);
        $writer->method('variants')->willReturnCallback(function () use ($variants): array {
            ++$this->aiCalls;

            return $variants;
        });

        $seriesRepository = $this->createStub(SocialSeriesRepository::class);
        $seriesRepository->method('findLastPlannedAt')->willReturn($lastPlannedAt);

        return new SocialSeriesGenerator($publisher, $writer, new SocialMediaFile(), $this->createStub(EntityManagerInterface::class), $seriesRepository, $this->slotRepository([]), new SocialSlotFinder(new SocialSlotCalendar(), $this->postRepository([])), $this->clock ?? new MockClock('2026-11-01'), sys_get_temp_dir());
    }

    // The slots of the template week every series is prolonged on
    /** @param list<SocialSlot> $slots */
    private function slotRepository(array $slots): SocialSlotRepository
    {
        $repository = $this->createStub(SocialSlotRepository::class);
        $repository->method('findBySeries')->willReturn($slots);

        return $repository;
    }

    // The minutes other posts hold, by their title
    /** @param array<string, string> $taken */
    private function postRepository(array $taken): SocialPostRepository
    {
        $repository = $this->createStub(SocialPostRepository::class);
        $repository->method('findTakenAt')->willReturnCallback(static fn (array $moments): array => array_intersect_key($taken, array_flip(array_map(static fn (\DateTimeImmutable $moment): string => $moment->format('Y-m-d H:i'), $moments))));

        return $repository;
    }

    // A series as the form makes it
    /**
     * @param list<int>    $weekdays
     * @param list<string> $sources
     * @param list<string> $networks
     */
    private function series(int $count, string $mode, array $networks, string $text = '', array $sources = [], string $frequency = 'days', int $interval = 1, array $weekdays = []): SocialSeries
    {
        return new SocialSeries('Series', $count, $frequency, $interval, $weekdays, $mode, $text, $sources, $networks);
    }

    // A monthly series prolonged keeps the day of its first post, never drifting after a short month
    public function testAMonthlyProlongationKeepsTheDayOfTheFirstPost(): void
    {
        $generator = $this->generator(firstPlannedAt: new \DateTimeImmutable('2027-01-31 09:00'));

        $this->assertEquals(
            [new \DateTimeImmutable('2027-03-31 09:00'), new \DateTimeImmutable('2027-04-30 09:00'), new \DateTimeImmutable('2027-05-31 09:00')],
            $generator->prolongMoments($this->series(3, SocialSeriesGenerator::MODE_AI, ['bluesky'], frequency: 'month'), new \DateTimeImmutable('2027-02-28 09:00')),
        );
    }

    // Every N days or every month from the start, a month keeping its day
    public function testTheMomentsFollowThePace(): void
    {
        $start = new \DateTimeImmutable('2026-10-31 09:00');

        $this->assertEquals([$start, new \DateTimeImmutable('2026-11-07 09:00'), new \DateTimeImmutable('2026-11-14 09:00')], $this->generator()->moments($start, 3, 'days', 7));
        $this->assertEquals([$start, new \DateTimeImmutable('2026-11-01 09:00')], $this->generator()->moments($start, 2, 'days'));
        $this->assertEquals([$start, new \DateTimeImmutable('2026-11-03 09:00')], $this->generator()->moments($start, 2, 'days', 3));
        $this->assertCount(4, $this->generator()->moments($start, 4, 'month'));

        $end = new \DateTimeImmutable('2027-01-31 09:00');
        $this->assertEquals([$end, new \DateTimeImmutable('2027-02-28 09:00'), new \DateTimeImmutable('2027-03-31 09:00')], $this->generator()->moments($end, 3, 'month'));
    }

    // Some days of the week, the first of them from the start - a Saturday start on Mondays and Wednesdays beginning on the Monday after
    public function testTheMomentsFallOnTheDaysOfTheWeekTicked(): void
    {
        $moments = $this->generator()->moments(new \DateTimeImmutable('2026-10-31 21:00'), 3, 'weekdays', 1, [1, 3]);

        $this->assertEquals([new \DateTimeImmutable('2026-11-02 21:00'), new \DateTimeImmutable('2026-11-04 21:00'), new \DateTimeImmutable('2026-11-09 21:00')], $moments);
    }

    // One text for every draft, on the networks ticked only, each at its moment
    public function testOneTextMakesADraftPerMoment(): void
    {
        $moments = $this->generator()->moments(new \DateTimeImmutable('2026-11-01 09:00'), 3, 'days');

        $series = $this->series(3, SocialSeriesGenerator::MODE_TEXT, ['bluesky'], 'Bonjour');
        $posts = $this->generator()->generate($series, $moments[0]);

        $this->assertCount(3, $posts);
        $this->assertSame([['bluesky'], 'Bonjour', 'Bonjour'], [$posts[0]->getNetworks(), $posts[2]->getText(), $posts[2]->getTargets()->first()->getText()]);
        $this->assertEquals($moments[2], $posts[2]->getPlannedAt());
        $this->assertFalse($posts[0]->isApproved());
        $this->assertSame($series, $posts[2]->getSeries());
    }

    // A series asking for stories ticks them on the networks taking one, the others left alone - none ticked otherwise
    public function testASeriesAskingForStoriesTicksThem(): void
    {
        $series = $this->series(1, SocialSeriesGenerator::MODE_TEXT, ['bluesky', 'instagram'], 'Bonjour')->setStory(true);
        $post = $this->generator()->generate($series, new \DateTimeImmutable('2026-11-01 09:00'))[0];

        $stories = [];
        foreach ($post->getTargets() as $target) {
            $stories[$target->getNetwork()] = $target->isStory();
        }
        $this->assertSame(['bluesky' => false, 'instagram' => true], $stories);

        $plain = $this->generator()->generate($this->series(1, SocialSeriesGenerator::MODE_TEXT, ['instagram'], 'Bonjour'), new \DateTimeImmutable('2026-11-01 09:00'))[0];
        $this->assertFalse($plain->getTargets()->first()->isStory());
    }

    // The series' picture written once as a JPEG, each draft referencing it with its size, so the networks' weight limits are checked
    public function testTheMediaIsStoredOnceAndReferencedWithItsSize(): void
    {
        $path = (string) tempnam(sys_get_temp_dir(), 'series');
        imagejpeg(imagecreatetruecolor(40, 30), $path);
        $moments = $this->generator()->moments(new \DateTimeImmutable('2026-11-01 09:00'), 2, 'days');

        $posts = $this->generator()->generate($this->series(2, SocialSeriesGenerator::MODE_TEXT, ['bluesky'], 'Bonjour'), $moments[0], new File($path));

        $first = $posts[0]->getMedias()->first();
        $stored = sys_get_temp_dir() . '/public/' . $first->getFilename();
        try {
            $this->assertTrue($first->isReference());
            $this->assertSame($first->getFilename(), $posts[1]->getMedias()->first()->getFilename());
            $this->assertSame(filesize($stored), $first->getSize());
            $this->assertSame([40, 30], [$first->getWidth(), $first->getHeight()]);
            $this->assertSame($first->getFilename(), $posts[0]->getSeries()?->getMedia()[0] ?? null);
        } finally {
            @unlink($stored);
        }
    }

    // The AI writes for the shortest network ticked, and fewer texts make fewer drafts
    public function testTheAiWritesEachTextForTheShortestNetwork(): void
    {
        $moments = $this->generator()->moments(new \DateTimeImmutable('2026-11-01 09:00'), 3, 'days');

        $posts = $this->generator(['Un', 'Deux'])->generate($this->series(3, SocialSeriesGenerator::MODE_AI, ['bluesky', 'linkedin'], 'Une photo par jour'), $moments[0]);

        $this->assertSame(['Un 300', 'Deux 300'], array_map(static fn (SocialPost $post): ?string => $post->getText(), $posts));
    }

    // One text with sources picked: each draft takes the next photograph's picture and title under that text, and fewer photographs left make fewer drafts
    public function testOneTextWithSourcesTakesAPictureForEachDraft(): void
    {
        $moments = $this->generator()->moments(new \DateTimeImmutable('2026-11-01 09:00'), 3, 'days');

        $posts = $this->generator()->generate($this->series(3, SocialSeriesGenerator::MODE_TEXT, ['bluesky'], 'Photo du jour', ['gallery_media:3']), $moments[0]);

        $this->assertCount(2, $posts);
        $this->assertSame(['gallery_media', '34', 'Photo 34', 'https://example.org/34.jpg', 'Photo du jour'], [$posts[1]->getSourceType(), $posts[1]->getSourceId(), $posts[1]->getTitle(), $posts[1]->getThumbnailUrl(), $posts[1]->getText()]);
        $this->assertTrue($posts[1]->hasOwnText());
    }

    // A draft drawn from the sources asks for a content with a picture, unless the series gives every draft its own media
    public function testOnlyASeriesWithoutItsOwnMediaAsksForAPicturedContent(): void
    {
        $path = (string) tempnam(sys_get_temp_dir(), 'series');
        imagejpeg(imagecreatetruecolor(40, 30), $path);
        $start = new \DateTimeImmutable('2026-11-01 09:00');

        $this->generator()->generate($this->series(1, SocialSeriesGenerator::MODE_TEXT, ['bluesky'], 'Photo du jour', ['gallery_media:3']), $start);
        $posts = $this->generator()->generate($this->series(1, SocialSeriesGenerator::MODE_TEXT, ['bluesky'], 'Photo du jour', ['gallery_media:3']), $start, new File($path));

        try {
            $this->assertSame([true, false], $this->pictured);
        } finally {
            @unlink(sys_get_temp_dir() . '/public/' . $posts[0]->getMedias()->first()->getFilename());
        }
    }

    // The site's contents are prepared one per moment, among the sources picked
    public function testTheSourcesPrepareOneDraftPerMoment(): void
    {
        $moments = $this->generator()->moments(new \DateTimeImmutable('2026-11-01 09:00'), 2, 'days', 7);
        $generator = $this->generator();

        $generator->generate($this->series(2, SocialSeriesGenerator::MODE_SOURCE, ['bluesky'], '', ['gallery_media:3'], 'days', 7), $moments[0]);

        $this->assertEquals([[$moments, ['gallery_media:3']]], $this->drafted);
    }

    // No draft made, as when the sources ran out, keeps neither the series nor its media
    public function testASeriesWithoutDraftsKeepsNothing(): void
    {
        $path = (string) tempnam(sys_get_temp_dir(), 'series');
        imagejpeg(imagecreatetruecolor(40, 30), $path);
        $series = $this->series(2, SocialSeriesGenerator::MODE_SOURCE, ['bluesky'], '', ['gallery_media']);

        $this->assertSame([], $this->generator()->generate($series, new \DateTimeImmutable('2026-11-01 09:00'), new File($path)));
        $this->assertFileDoesNotExist(sys_get_temp_dir() . '/public/' . $series->getMedia()[0]);
    }

    // Prolonged, the series goes on from the moment after its last post at its own pace, as many drafts again
    public function testAProlongationGoesOnFromTheLastPost(): void
    {
        $last = new \DateTimeImmutable('2026-11-07 21:00');

        $everyOtherDay = $this->generator(lastPlannedAt: $last)->prolong($this->series(2, SocialSeriesGenerator::MODE_TEXT, ['bluesky'], 'Soir', interval: 2));
        $this->assertEquals([new \DateTimeImmutable('2026-11-09 21:00'), new \DateTimeImmutable('2026-11-11 21:00')], array_map(static fn (SocialPost $post): \DateTimeImmutable => $post->getPlannedAt(), $everyOtherDay));

        // A Saturday's last post on Mondays and Wednesdays goes on the Monday after
        $mondays = $this->generator(lastPlannedAt: $last)->prolong($this->series(1, SocialSeriesGenerator::MODE_TEXT, ['bluesky'], 'Soir', frequency: 'weekdays', weekdays: [1, 3]));
        $this->assertEquals(new \DateTimeImmutable('2026-11-09 21:00'), $mondays[0]->getPlannedAt());
    }

    // Prolonged up to a day, no draft is made past it
    public function testAProlongationStopsAtTheDayGiven(): void
    {
        $series = $this->series(5, SocialSeriesGenerator::MODE_TEXT, ['bluesky'], 'Soir', interval: 7);

        $posts = $this->generator(lastPlannedAt: new \DateTimeImmutable('2026-11-07 21:00'))->prolong($series, new \DateTimeImmutable('2026-11-30 23:59:59'));

        $this->assertEquals([new \DateTimeImmutable('2026-11-14 21:00'), new \DateTimeImmutable('2026-11-21 21:00'), new \DateTimeImmutable('2026-11-28 21:00')], array_map(static fn (SocialPost $post): \DateTimeImmutable => $post->getPlannedAt(), $posts));
    }

    // A series at its own pace passes over a minute another post holds, and says it
    public function testAProlongationAtItsPacePassesOverAHeldMinute(): void
    {
        $taken = ['2026-11-21 21:00' => 'Other'];
        $last = new \DateTimeImmutable('2026-11-07 21:00');
        $until = new \DateTimeImmutable('2026-11-30 23:59:59');
        $series = $this->series(5, SocialSeriesGenerator::MODE_TEXT, ['bluesky'], 'Soir', interval: 7);
        $generator = $this->generator(lastPlannedAt: $last, taken: $taken);

        $posts = $generator->prolong($series, $until);

        $this->assertSame(['2026-11-14 21:00', '2026-11-28 21:00'], array_map(static fn (SocialPost $post): string => $post->getPlannedAt()->format('Y-m-d H:i'), $posts));
        $this->assertSame($taken, $generator->skippedMoments($series, $last, $until));
    }

    // A series on slots of the template week goes on at their moments rather than at the time of its last post, a minute another post holds passed over and said
    public function testAProlongationFollowsTheSeriesSlots(): void
    {
        $monday = new SocialSlot()->setLabel('item-1')->setWeekday(1)->setTime('20:30');
        $friday = new SocialSlot()->setLabel('item-2')->setWeekday(5)->setTime('20:30');
        $taken = ['2026-11-13 20:30' => 'Other'];
        $last = new \DateTimeImmutable('2026-11-07 21:00');
        $series = $this->series(3, SocialSeriesGenerator::MODE_TEXT, ['bluesky'], 'Soir');
        $generator = $this->generator(lastPlannedAt: $last, slots: [$monday, $friday], taken: $taken);

        $posts = $generator->prolong($series);

        $this->assertSame(['2026-11-09 20:30', '2026-11-16 20:30', '2026-11-20 20:30'], array_map(static fn (SocialPost $post): string => $post->getPlannedAt()->format('Y-m-d H:i'), $posts));
        $this->assertSame($taken, $generator->skippedMoments($series, $last));
    }

    // A series on slots ended a while ago goes on from now, never in the past
    public function testAProlongationOnSlotsEndedLongAgoGoesOnFromNow(): void
    {
        $this->clock = new MockClock('2026-11-23 10:00');
        $monday = new SocialSlot()->setLabel('item-1')->setWeekday(1)->setTime('18:00');
        $series = $this->series(2, SocialSeriesGenerator::MODE_TEXT, ['bluesky'], 'Soir');

        $posts = $this->generator(lastPlannedAt: new \DateTimeImmutable('2026-11-02 18:00'), slots: [$monday])->prolong($series);

        $this->assertSame(['2026-11-23 18:00', '2026-11-30 18:00'], array_map(static fn (SocialPost $post): string => $post->getPlannedAt()->format('Y-m-d H:i'), $posts));
    }

    // A series at its pace ended a while ago goes on from now in its rhythm, as many drafts as it counts, none in the past
    public function testAProlongationAtItsPaceMakesNoDraftInThePast(): void
    {
        $this->clock = new MockClock('2026-11-16 10:00');
        $series = $this->series(3, SocialSeriesGenerator::MODE_TEXT, ['bluesky'], 'Soir', interval: 7);

        $posts = $this->generator(lastPlannedAt: new \DateTimeImmutable('2026-11-02 21:00'))->prolong($series);

        $this->assertSame(['2026-11-16 21:00', '2026-11-23 21:00', '2026-11-30 21:00'], array_map(static fn (SocialPost $post): string => $post->getPlannedAt()->format('Y-m-d H:i'), $posts));
    }

    // Imported drafts have nothing to be prolonged with, the next ones being imported in turn
    public function testAnImportedSeriesIsNotProlonged(): void
    {
        $this->assertSame([], $this->generator(lastPlannedAt: new \DateTimeImmutable('2026-11-07 21:00'))->prolong($this->series(3, SocialSeriesGenerator::MODE_IMPORT, ['linkedin'])));
    }

    // A series whose posts were all deleted has no last post to go on from
    public function testASeriesWithoutPostsIsNotProlonged(): void
    {
        $this->assertSame([], $this->generator()->prolong($this->series(3, SocialSeriesGenerator::MODE_TEXT, ['bluesky'], 'Soir')));
    }

    // A series of one text with a dated source passes over the days without content, each draft taking the next text
    public function testATextSeriesPassesOverTheDaysWithoutContent(): void
    {
        $last = new \DateTimeImmutable('2026-11-01 09:00');
        $series = $this->series(3, SocialSeriesGenerator::MODE_AI, ['bluesky'], 'Instruction', ['dated']);

        $posts = $this->datedGenerator(['2026-11-02', '2026-11-04'], $last, ['One', 'Two', 'Three'])->prolong($series);

        $this->assertSame(['20261102', '20261104'], array_map(static fn (SocialPost $post): string => $post->getSourceId(), $posts));
        $this->assertSame(['One', 'Two'], array_map(static fn (SocialPost $post): ?string => $post->getText(), $posts));
        $this->assertSame(1, $this->aiCalls);
    }

    // Prolonged across a whole stretch without content, a series reading dates reaches the next content: its last post would otherwise stay the same and stop it for good
    public function testADatedProlongationGoesOnPastAStretchWithoutContent(): void
    {
        $series = $this->series(2, SocialSeriesGenerator::MODE_SOURCE, ['bluesky'], '', ['dated']);

        $posts = $this->datedGenerator(['2026-11-20'], new \DateTimeImmutable('2026-11-07 09:00'))->prolong($series);

        $this->assertSame(['20261120'], array_map(static fn (SocialPost $post): string => $post->getSourceId(), $posts));
        $this->assertCount(7, $this->drafted);
        $this->assertEquals(new \DateTimeImmutable('2026-11-08 09:00'), $this->drafted[0][0][0]);
        $this->assertEquals(new \DateTimeImmutable('2026-11-10 09:00'), $this->drafted[1][0][0]);
    }

    // Past the day given a dated prolongation makes nothing and asks nothing, and without one it gives up after a year: nothing goes on for ever
    public function testADatedProlongationEnds(): void
    {
        $series = $this->series(5, SocialSeriesGenerator::MODE_SOURCE, ['bluesky'], '', ['dated'], interval: 7);
        $last = new \DateTimeImmutable('2026-11-07 09:00');

        $this->assertSame([], $this->datedGenerator(['2026-12-26'], $last)->prolong($series, new \DateTimeImmutable('2026-12-15 23:59:59')));
        $this->assertLessThanOrEqual(new \DateTimeImmutable('2026-12-15 23:59:59'), end($this->drafted)[0][\count(end($this->drafted)[0]) - 1]);

        $this->drafted = [];
        $this->assertSame([], $this->datedGenerator([], $last)->prolong($series));
        $this->assertLessThanOrEqual($last->modify('+1 year'), end($this->drafted)[0][\count(end($this->drafted)[0]) - 1]);
    }

    // A series reading dates ended over a year ago still reaches its next content: its year without content is counted from now
    public function testADatedProlongationEndedLongAgoReachesItsNextContent(): void
    {
        $this->clock = new MockClock('2026-11-16 10:00');
        $series = $this->series(2, SocialSeriesGenerator::MODE_SOURCE, ['bluesky'], '', ['dated']);

        $posts = $this->datedGenerator(['2026-11-20'], new \DateTimeImmutable('2025-06-07 09:00'))->prolong($series);

        $this->assertSame(['20261120'], array_map(static fn (SocialPost $post): string => $post->getSourceId(), $posts));
    }

    // A stretch without content costs the AI nothing: no draft, no text to ask for
    public function testAStretchWithoutContentCallsNoAi(): void
    {
        $series = $this->series(3, SocialSeriesGenerator::MODE_AI, ['bluesky'], 'Instruction', ['dated']);

        $this->assertSame([], $this->datedGenerator([], new \DateTimeImmutable('2026-11-07 09:00'), ['One'])->prolong($series));
        $this->assertSame(0, $this->aiCalls);
    }

    // An AI giving no text ends the prolongation at the first content found: the series would otherwise jump past it, calling the AI at each content further on
    public function testADatedProlongationStopsWhenTheAiGivesNoText(): void
    {
        $series = $this->series(2, SocialSeriesGenerator::MODE_AI, ['bluesky'], 'Instruction', ['dated']);

        $this->assertSame([], $this->datedGenerator(['2026-11-08', '2026-11-20'], new \DateTimeImmutable('2026-11-07 09:00'))->prolong($series));
        $this->assertSame(1, $this->aiCalls);
    }

    // A series without a dated source asks one stretch only, what ran out having run out, and stops at the first moment without content
    public function testASeriesWithoutDatesStopsAsItDid(): void
    {
        $series = $this->series(2, SocialSeriesGenerator::MODE_SOURCE, ['bluesky'], '', ['gallery_media']);
        $this->assertSame([], $this->generator(lastPlannedAt: new \DateTimeImmutable('2026-11-07 09:00'))->prolong($series));
        $this->assertCount(1, $this->drafted);

        // Two photographs left, then the third moment ends the series and the fourth is never reached
        $posts = $this->generator()->generate($this->series(4, SocialSeriesGenerator::MODE_TEXT, ['bluesky'], 'Soir', ['gallery_media']), new \DateTimeImmutable('2026-11-01 09:00'));
        $this->assertCount(2, $posts);
    }
}
