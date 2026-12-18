<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Tests\Repository;

use c975L\SocialBundle\Entity\SocialMedia;
use c975L\SocialBundle\Entity\SocialPost;
use c975L\SocialBundle\Entity\SocialPostTarget;
use c975L\SocialBundle\Entity\SocialSeries;
use c975L\SocialBundle\Repository\SocialPostRepository;
use Doctrine\DBAL\DriverManager;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Mapping\UnderscoreNamingStrategy;
use Doctrine\ORM\ORMSetup;
use Doctrine\ORM\PersistentCollection;
use Doctrine\ORM\Tools\SchemaTool;
use Doctrine\Persistence\ManagerRegistry;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;
use PHPUnit\Framework\TestCase;

// The planned run and the calendar are read through these queries, a fetch join filtering the very collection it loads being the classic way to get them wrong: run on SQLite in memory rather than on a stub that would only echo what it was told
#[RequiresPhpExtension('pdo_sqlite')]
class SocialPostRepositoryTest extends TestCase
{
    private EntityManagerInterface $entityManager;

    private SocialPostRepository $repository;

    protected function setUp(): void
    {
        $config = ORMSetup::createAttributeMetadataConfig([\dirname(__DIR__, 2) . '/src/Entity'], true);
        $config->enableNativeLazyObjects(true);
        // The schema written through DBAL's editor, the only way left in Doctrine ORM 4
        $config->setUseSchemaEditorApi(true);
        // The one a Symfony application maps with, the entities' indexes naming their columns by it
        $config->setNamingStrategy(new UnderscoreNamingStrategy(\CASE_LOWER, true));
        $this->entityManager = new EntityManager(DriverManager::getConnection(['driver' => 'pdo_sqlite', 'memory' => true], $config), $config);
        new SchemaTool($this->entityManager)->createSchema([
            $this->entityManager->getClassMetadata(SocialPost::class),
            $this->entityManager->getClassMetadata(SocialPostTarget::class),
            $this->entityManager->getClassMetadata(SocialMedia::class),
            $this->entityManager->getClassMetadata(SocialSeries::class),
        ]);

        $registry = $this->createStub(ManagerRegistry::class);
        $registry->method('getManagerForClass')->willReturn($this->entityManager);
        $this->repository = new SocialPostRepository($registry);
    }

    // A post with a draft on Bluesky and the other target as given, planned at the given moment
    private function post(string $id, ?\Closure $other = null, string $plannedAt = '+1 day'): void
    {
        $post = new SocialPost('gallery_media', $id, 'Title ' . $id, 'https://example.org/' . $id, null, new \DateTimeImmutable($plannedAt));
        new SocialPostTarget($post, 'bluesky', 'Text');
        $target = new SocialPostTarget($post, 'facebook', 'Text');
        if (null !== $other) {
            $other($target);
        }
        $this->entityManager->persist($post);
        $this->entityManager->flush();
    }

    /**
     * @param list<SocialPost> $posts
     *
     * @return array<string, int>
     */
    private function targetCounts(array $posts): array
    {
        $counts = [];
        foreach ($posts as $post) {
            $counts[$post->getSourceId()] = $post->getTargets()->count();
        }

        return $counts;
    }

    // Approved on one network, a post comes with every target, in the order prepared
    public function testTheApprovedPostsComeWithAllTheirTargets(): void
    {
        $this->post('1', static fn (SocialPostTarget $target) => $target->approve());
        $this->post('2');
        $this->post('3', static fn (SocialPostTarget $target) => $target->approve());
        $this->entityManager->clear();

        $this->assertSame(['1' => 2, '3' => 2], $this->targetCounts($this->repository->findApproved()));
    }

    // The calendar's coming posts: those planned within the window, whatever their targets became, the post whole
    public function testThePlannedPostsAreReadWithinTheirWindow(): void
    {
        $this->post('1', null, '+1 day');
        $this->post('2', static fn (SocialPostTarget $target) => $target->approve(), '+2 days');
        $this->post('3', null, '+5 days');
        $this->entityManager->clear();

        $this->assertSame(['1' => 2, '2' => 2], $this->targetCounts($this->repository->findPlannedBetween(new \DateTimeImmutable(), new \DateTimeImmutable('+3 days'))));
    }

    // The calendar's cards show each post's picture: its medias come with the post, past or coming, no query per card
    public function testTheCalendarPostsComeWithTheirMedias(): void
    {
        $this->post('1', null, '+1 day');
        $this->post('2', static fn (SocialPostTarget $target) => $target->markPublished('external-1'), '-1 day');
        $this->entityManager->clear();

        $posts = [
            ...$this->repository->findPlannedBetween(new \DateTimeImmutable(), new \DateTimeImmutable('+3 days')),
            ...$this->repository->findPublishedBetween(new \DateTimeImmutable('-1 minute'), new \DateTimeImmutable('+1 minute')),
        ];

        $this->assertCount(2, $posts);
        foreach ($posts as $post) {
            $medias = $post->getMedias();
            $this->assertInstanceOf(PersistentCollection::class, $medias);
            $this->assertTrue($medias->isInitialized());
        }
    }

    // The drafts' page: every post after the moment and before the bound, series or not, in their order with its targets - one gone by or past the bound left out
    public function testTheComingPostsAreReadBeforeTheBoundInTheirOrder(): void
    {
        $this->post('1', null, '+2 days');
        $this->post('2', static fn (SocialPostTarget $target) => $target->approve(), '+1 day');
        $this->post('3', null, '-1 hour');
        $this->post('4', null, '+5 days');
        $this->entityManager->clear();

        $posts = $this->repository->findComingBefore(new \DateTimeImmutable(), new \DateTimeImmutable('+3 days'));

        $this->assertSame(['2' => 2, '1' => 2], $this->targetCounts($posts));
        $this->assertSame(['2', '1'], array_map(static fn (SocialPost $post): string => $post->getSourceId(), $posts));
    }

    // The dashboard's drafts: a post with a network still in draft, the others approved or not, within the window and in their order - one approved everywhere left out
    public function testTheDraftsPlannedAreReadWithinTheirWindowInTheirOrder(): void
    {
        $this->post('1', static fn (SocialPostTarget $target) => $target->approve(), '+3 hours');
        $this->post('2', static fn (SocialPostTarget $target) => $target->getPost()->getTargets()->map(static fn (SocialPostTarget $each) => $each->approve()), '+2 hours');
        $this->post('3', null, '+1 hour');
        $this->post('4', null, '+2 days');
        $this->entityManager->clear();

        $drafts = $this->repository->findDraftsPlannedBetween(new \DateTimeImmutable(), new \DateTimeImmutable('+24 hours'));

        $this->assertSame(['3', '1'], array_map(static fn (SocialPost $post): string => $post->getSourceId(), $drafts));
    }

    // The posts holding some contents of a source, their targets with them, another source's left out
    public function testThePostsOfSomeContentsAreReadWithTheirTargets(): void
    {
        $this->post('1');
        $this->post('2');
        $this->post('3');
        $this->entityManager->clear();

        $this->assertSame(['1' => 2, '3' => 2], $this->targetCounts($this->repository->findBySourceIds('gallery_media', ['1', '3'])));
        $this->assertSame([], $this->repository->findBySourceIds('book', ['1']));
        $this->assertSame([], $this->repository->findBySourceIds('gallery_media', []));
    }

    // A content picked as a media of a post counts as held and as taken, the post read whole and once
    public function testAContentPickedAsAMediaIsReadAsHeldAndTaken(): void
    {
        $post = new SocialPost(SocialPost::SOURCE_MANUAL, 'abc', 'Hello', '', null, new \DateTimeImmutable('+1 day'));
        new SocialPostTarget($post, 'bluesky', 'Text');
        new SocialPostTarget($post, 'facebook', 'Text');
        $post->addMedia(new SocialMedia($post)->setFilename('social/a.jpg')->setSource('gallery_media', '5'));
        $post->addMedia(new SocialMedia($post)->setFilename('social/b.jpg')->setSource('gallery_media', '6')->setPosition(1));
        $post->addMedia(new SocialMedia($post)->setFilename('social/c.jpg')->setPosition(2));
        $this->entityManager->persist($post);
        $this->entityManager->flush();
        $this->post('5');
        $this->entityManager->clear();

        $posts = $this->repository->findBySourceIds('gallery_media', ['5', '6']);

        $this->assertSame(['abc' => 2, '5' => 2], $this->targetCounts($posts));
        $this->assertCount(3, $posts[0]->getMedias());
        $this->assertSame(['5', '6'], $this->repository->findSourceIds('gallery_media', null));
        $this->assertSame([], $this->repository->findSourceIds('gallery_media', new \DateTimeImmutable('+2 days')));
    }

    // A media picked on a post prepared long ago counts since the date while that post is planned after it, the post's own content following its preparation alone
    public function testAMediaPickedOnAnOldPostStillPlannedCountsAsTaken(): void
    {
        foreach (['coming' => '+1 day', 'gone' => '-80 days'] as $id => $plannedAt) {
            $post = new SocialPost('gallery_media', $id, 'Hello', '', null, new \DateTimeImmutable($plannedAt));
            new \ReflectionProperty(SocialPost::class, 'createdAt')->setValue($post, new \DateTimeImmutable('-90 days'));
            $post->addMedia(new SocialMedia($post)->setFilename('social/' . $id . '.jpg')->setSource('gallery_media', 'media-' . $id));
            $this->entityManager->persist($post);
        }
        $this->entityManager->flush();

        $this->assertSame(['media-coming'], $this->repository->findSourceIds('gallery_media', new \DateTimeImmutable('-30 days')));
    }

    // A source's content already taken is not offered again, since the date given only
    public function testTheSourceIdsTakenAreReadSinceTheirDate(): void
    {
        $this->post('1');
        $this->post('2');

        $this->assertSame(['1', '2'], $this->repository->findSourceIds('gallery_media', null));
        $this->assertSame([], $this->repository->findSourceIds('gallery_media', new \DateTimeImmutable('+1 day')));
        $this->assertSame([], $this->repository->findSourceIds('book', null));
    }

    // The calendar's past: what went out within the month shown, the post whole
    public function testThePublishedPostsAreReadWithinTheirWindow(): void
    {
        $this->post('1', static fn (SocialPostTarget $target) => $target->markPublished('id'));
        $this->post('2');
        $this->entityManager->clear();

        $this->assertSame(['1' => 2], $this->targetCounts($this->repository->findPublishedBetween(new \DateTimeImmutable('-1 day'), new \DateTimeImmutable('+1 day'))));
        $this->assertSame([], $this->repository->findPublishedBetween(new \DateTimeImmutable('+1 day'), new \DateTimeImmutable('+2 days')));
    }

    // The tone the AI is shown: what went out on that network, never a draft nor another network's text
    public function testThePublishedTextsOfANetworkAreItsOwn(): void
    {
        $this->post('1', static fn (SocialPostTarget $target) => $target->markPublished('id'));
        $this->post('2');

        $this->assertSame(['Text'], $this->repository->findPublishedTexts('facebook', 3));
        $this->assertSame([], $this->repository->findPublishedTexts('bluesky', 3));
    }

    // A repost's text never went out: the AI is not shown it
    public function testARepostIsNoPublishedText(): void
    {
        $this->post('1', static fn (SocialPostTarget $target) => $target->markPublished('id'));
        $this->post('2', static function (SocialPostTarget $target): void {
            $target->setText('Repost: new story');
            $target->setRepost('other.bsky.social');
            $target->markPublished('id');
        });

        $this->assertSame(['Text'], $this->repository->findPublishedTexts('facebook', 3));
    }

    // The slots read a series' posts to come in their order with their targets, their medias left unread - one gone by or of another series left out
    public function testTheSeriesComingPostsAreReadWithTheirTargetsOnly(): void
    {
        $series = new SocialSeries('Series', 3, 'daily', 1, [], 'text', 'Text', [], ['bluesky']);
        $other = new SocialSeries('Other', 3, 'daily', 1, [], 'text', 'Text', [], ['bluesky']);
        $post = static function (string $id, SocialSeries $series, string $plannedAt): SocialPost {
            $post = new SocialPost('manual', $id, $id, '', null, new \DateTimeImmutable($plannedAt));
            $post->setSeries($series);
            new SocialPostTarget($post, 'bluesky', 'Text');
            new SocialPostTarget($post, 'facebook', 'Text');

            return $post;
        };
        array_map($this->entityManager->persist(...), [$series, $other, $post('item-2', $series, '+2 days'), $post('item-1', $series, '+1 day'), $post('item-3', $series, '-1 day'), $post('item-4', $other, '+1 day')]);
        $this->entityManager->flush();
        $this->entityManager->clear();

        $posts = $this->repository->findComingWithTargetsBySeries($this->entityManager->find(SocialSeries::class, $series->getId()), new \DateTimeImmutable());

        $this->assertSame(['item-1' => 2, 'item-2' => 2], $this->targetCounts($posts));
        foreach ($posts as $found) {
            $medias = $found->getMedias();
            $this->assertInstanceOf(PersistentCollection::class, $medias);
            $this->assertFalse($medias->isInitialized());
        }
    }

    // The series' coming drafts are counted: a post approved, refused or gone by left out, as is another series'
    public function testTheSeriesComingDraftsAreCounted(): void
    {
        $series = new SocialSeries('Series', 3, 'daily', 1, [], 'text', 'Text', [], ['bluesky']);
        $other = new SocialSeries('Other', 3, 'daily', 1, [], 'text', 'Text', [], ['bluesky']);
        $post = function (string $id, SocialSeries $series, string $plannedAt = '+1 day', ?\Closure $target = null): SocialPost {
            $post = new SocialPost('manual', $id, $id, '', null, new \DateTimeImmutable($plannedAt));
            $post->setSeries($series);
            new SocialPostTarget($post, 'bluesky', 'Text');
            $second = new SocialPostTarget($post, 'facebook', 'Text');
            if (null !== $target) {
                $target($second);
            }

            return $post;
        };
        $posts = [
            $post('draft', $series),
            $post('half-gone', $series, '+2 days', static fn (SocialPostTarget $target) => $target->markPublished('id')),
            $post('approved', $series, '+1 day', static fn (SocialPostTarget $target) => $target->approve()),
            $post('failed', $series, '+1 day', static fn (SocialPostTarget $target) => $target->markFailed('Refused')),
            $post('gone-by', $series, '-1 day'),
            $post('other', $other),
        ];
        array_map($this->entityManager->persist(...), [$series, $other, ...$posts]);
        $this->entityManager->flush();

        $this->assertSame(2, $this->repository->countComingDraftsBySeries($series, new \DateTimeImmutable()));
    }

    // Every series' posts to come are counted with their drafts in one go, as the series alone counts them
    public function testEverySeriesComingPostsAndDraftsAreCounted(): void
    {
        $series = new SocialSeries('Series', 3, 'daily', 1, [], 'text', 'Text', [], ['bluesky']);
        $other = new SocialSeries('Other', 3, 'daily', 1, [], 'text', 'Text', [], ['bluesky']);
        $post = static function (string $id, SocialSeries $series, string $plannedAt = '+1 day', bool $approved = false): SocialPost {
            $post = new SocialPost('manual', $id, $id, '', null, new \DateTimeImmutable($plannedAt));
            $post->setSeries($series);
            $target = new SocialPostTarget($post, 'bluesky', 'Text');
            if ($approved) {
                $target->approve();
            }

            return $post;
        };
        $posts = [$post('draft', $series), $post('approved', $series, approved: true), $post('gone-by', $series, '-1 day'), $post('other', $other, approved: true), $post('alone', $other)];
        $posts[4]->setSeries(null);
        array_map($this->entityManager->persist(...), [$series, $other, ...$posts]);
        $this->entityManager->flush();
        $counts = $this->repository->countComingBySeries(new \DateTimeImmutable());
        ksort($counts);

        $this->assertSame([
            (int) $series->getId() => ['coming' => 2, 'drafts' => 1],
            (int) $other->getId() => ['coming' => 1, 'drafts' => 0],
        ], $counts);
    }

    // The purge's posts: gone out everywhere, planned before the moment, holding a media - a post still to go out somewhere, with no network at all, or with no media, left alone
    public function testThePurgeReadsThePostsGoneOutThatHoldAMedia(): void
    {
        $gone = new SocialPost('manual', 'gone', 'Gone', '', null, new \DateTimeImmutable('-100 days'));
        new SocialPostTarget($gone, 'bluesky', 'Text')->markPublished('id');
        $gone->addMedia(SocialMedia::reference($gone, 'medias/a.jpg', 'image/jpeg'));
        $pending = new SocialPost('manual', 'pending', 'Pending', '', null, new \DateTimeImmutable('-100 days'));
        new SocialPostTarget($pending, 'bluesky', 'Text');
        $pending->addMedia(SocialMedia::reference($pending, 'medias/b.jpg', 'image/jpeg'));
        $bare = new SocialPost('manual', 'bare', 'Bare', '', null, new \DateTimeImmutable('-100 days'));
        new SocialPostTarget($bare, 'bluesky', 'Text')->markPublished('id');
        $nowhere = new SocialPost('manual', 'nowhere', 'Nowhere', '', null, new \DateTimeImmutable('-100 days'));
        $nowhere->addMedia(SocialMedia::reference($nowhere, 'medias/c.jpg', 'image/jpeg'));
        array_map($this->entityManager->persist(...), [$gone, $pending, $bare, $nowhere]);
        $this->entityManager->flush();
        $this->entityManager->clear();

        $posts = $this->repository->findPublishedWithMediasBefore(new \DateTimeImmutable('-90 days'));

        $this->assertSame(['gone'], array_map(static fn (SocialPost $post): string => $post->getSourceId(), $posts));
        $this->assertSame([], $this->repository->findPublishedWithMediasBefore(new \DateTimeImmutable('-200 days')));
    }

    // A minute held by a post whatever its networks, with its title, one being moved left out
    public function testTheTakenMinutesAreRead(): void
    {
        $this->post('item-1', null, '2026-12-11 20:30');
        $this->post('item-2', null, '2026-12-14 20:30');
        $held = $this->repository->findOneBy(['sourceId' => 'item-1']);
        \assert($held instanceof SocialPost);
        $moments = [new \DateTimeImmutable('2026-12-11 20:30'), new \DateTimeImmutable('2026-12-12 20:30'), new \DateTimeImmutable('2026-12-14 20:30')];

        $this->assertSame(['2026-12-11 20:30' => 'Title item-1', '2026-12-14 20:30' => 'Title item-2'], $this->repository->findTakenAt($moments));
        $this->assertSame(['2026-12-14 20:30' => 'Title item-2'], $this->repository->findTakenAt($moments, [(int) $held->getId()]));
        $this->assertSame([], $this->repository->findTakenAt([]));
    }
}
