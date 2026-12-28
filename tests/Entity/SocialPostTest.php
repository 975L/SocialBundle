<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Tests\Entity;

use c975L\SocialBundle\Entity\SocialMedia;
use c975L\SocialBundle\Entity\SocialPost;
use c975L\SocialBundle\Entity\SocialPostTarget;
use c975L\SocialBundle\Enum\SocialPostStatus;
use c975L\UiBundle\Model\SocialContent;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Validation;

class SocialPostTest extends TestCase
{
    // Sent to the networks and the shared calendar's feed: nothing but a web address, a post linking nowhere staying valid
    public function testTheUrlIsAnAbsoluteWebAddress(): void
    {
        $validator = Validation::createValidatorBuilder()->enableAttributeMapping()->getValidator();

        $this->assertCount(0, $validator->validatePropertyValue(SocialPost::class, 'url', 'https://example.org/42'));
        $this->assertCount(0, $validator->validatePropertyValue(SocialPost::class, 'url', 'http://localhost:8000/42'));
        $this->assertCount(0, $validator->validatePropertyValue(SocialPost::class, 'url', ''));
        $this->assertCount(1, $validator->validatePropertyValue(SocialPost::class, 'url', 'javascript:alert(1)'));
        $this->assertCount(1, $validator->validatePropertyValue(SocialPost::class, 'url', '/pages/42'));
    }

    private function post(): SocialPost
    {
        $post = new SocialPost('gallery_media', '42', 'Title', 'https://example.org/42', null, new \DateTimeImmutable('2026-10-05 10:00'));
        new SocialPostTarget($post, 'bluesky', 'Text');
        new SocialPostTarget($post, 'facebook', 'Text')->markFailed('Refused');
        new SocialPostTarget($post, 'instagram', 'Text')->markPublished('id');

        return $post;
    }

    // A draft and a failed target wait for the post's moment, a published one is never sent twice
    public function testApprovingHandsWhatIsNotOutYetToItsMoment(): void
    {
        $post = $this->post();

        $post->approve();

        $this->assertSame(
            [SocialPostStatus::Approved, SocialPostStatus::Approved, SocialPostStatus::Published],
            $post->getTargets()->map(static fn (SocialPostTarget $target): SocialPostStatus => $target->getStatus())->getValues(),
        );
        $this->assertTrue($post->isApproved());
        $this->assertFalse($post->isApprovable());
    }

    // Back to a draft, the approved targets wait for a reading again, the published one untouched
    public function testUnapprovingPutsTheApprovedTargetsBackToDraft(): void
    {
        $post = $this->post();
        $post->approve();

        $post->unapprove();

        $this->assertSame(
            [SocialPostStatus::Draft, SocialPostStatus::Draft, SocialPostStatus::Published],
            $post->getTargets()->map(static fn (SocialPostTarget $target): SocialPostStatus => $target->getStatus())->getValues(),
        );
        $this->assertFalse($post->isApproved());
        $this->assertTrue($post->isApprovable());
    }

    // A post out everywhere has nothing left to approve
    public function testAPostPublishedEverywhereIsNotApprovable(): void
    {
        $post = new SocialPost('gallery_media', '42', 'Title', 'https://example.org/42', null, new \DateTimeImmutable('2026-10-05 10:00'));
        new SocialPostTarget($post, 'bluesky', 'Text')->markPublished('id');

        $this->assertFalse($post->isApprovable());
    }

    // Unticked, a text not out yet goes; a published one stays as the record of what went out; a network newly ticked waits for its text
    public function testTickingTheNetworksKeepsWhatWentOutAndAnnouncesTheNewOnes(): void
    {
        $post = $this->post();

        $post->setNetworks(['instagram', 'linkedin']);

        $this->assertSame(['instagram'], $post->getNetworks());
        $this->assertSame(['linkedin'], $post->takeAddedNetworks());
        $this->assertSame([], $post->takeAddedNetworks());
    }

    // A repost unticked leaves its account behind, handed over once to the target ticked in its place
    public function testARepostUntickedKeepsItsAccountForOneTarget(): void
    {
        $post = new SocialPost('gallery_media', '42', 'Title', 'https://example.org/42', null, new \DateTimeImmutable());
        new SocialPostTarget($post, 'bluesky', 'Text')->setRepost('other.bsky.social');
        new SocialPostTarget($post, 'linkedin', 'Text');

        $post->setNetworks([]);

        $this->assertNull($post->takeDroppedRepost('linkedin'));
        $this->assertSame('other.bsky.social', $post->takeDroppedRepost('bluesky'));
        $this->assertNull($post->takeDroppedRepost('bluesky'));
    }

    // An answer about kids unticked with its network, "no" included, is handed over once to the target ticked in its place
    public function testAMadeForKidsAnswerUntickedIsKeptForOneTarget(): void
    {
        $post = new SocialPost('gallery_media', '42', 'Title', 'https://example.org/42', null, new \DateTimeImmutable());
        new SocialPostTarget($post, 'youtube', 'Text')->setMadeForKids(false);
        new SocialPostTarget($post, 'linkedin', 'Text');

        $post->setNetworks([]);

        $this->assertNull($post->takeDroppedMadeForKids('linkedin'));
        $this->assertFalse($post->takeDroppedMadeForKids('youtube'));
        $this->assertNull($post->takeDroppedMadeForKids('youtube'));
    }

    // A post every network reposts names the account, one sending its own text somewhere none
    public function testTheRepostedAccountIsNamedOnlyWhenEveryNetworkReposts(): void
    {
        $post = new SocialPost('gallery_media', '42', 'Title', 'https://example.org/42', null, new \DateTimeImmutable());
        $this->assertNull($post->getRepostedAccount());

        new SocialPostTarget($post, 'bluesky', 'Text')->setRepost('other.bsky.social');
        $this->assertSame('other.bsky.social', $post->getRepostedAccount());

        new SocialPostTarget($post, 'linkedin', 'Text');
        $this->assertNull($post->getRepostedAccount());
    }

    // The language picked is kept trimmed, an empty one leaving the site's default
    public function testTheLanguageIsTrimmedAndEmptiedToNone(): void
    {
        $post = $this->post();

        $this->assertSame('en', $post->setLocale(' en ')->getLocale());
        $this->assertNull($post->setLocale('  ')->getLocale());
    }

    // An emptied field on the post's screen never leaves it without a moment
    public function testAPostKeepsItsMomentWhenTheFieldIsEmptied(): void
    {
        $post = $this->post();

        $post->setPlannedAt(null);
        $this->assertEquals(new \DateTimeImmutable('2026-10-05 10:00'), $post->getPlannedAt());

        $post->setPlannedAt(new \DateTimeImmutable('2026-10-06 09:15'));
        $this->assertEquals(new \DateTimeImmutable('2026-10-06 09:15'), $post->getPlannedAt());
    }

    // A post written on its screen is named by the first line of its text, cut, and says once that its text changed
    public function testAWrittenPostIsNamedByItsText(): void
    {
        $post = new SocialPost(SocialPost::SOURCE_MANUAL, 'abc', '', '', null, new \DateTimeImmutable('2026-10-05 10:00'));

        $post->setText("  Première ligne\nla suite  ");
        $this->assertTrue($post->isManual());
        $this->assertSame("Première ligne\nla suite", $post->getText());
        $this->assertSame('Première ligne', $post->getTitle());
        $this->assertTrue($post->takeTextChanged());
        $this->assertFalse($post->takeTextChanged());

        $post->setText("Première ligne\nla suite");
        $this->assertFalse($post->takeTextChanged());

        $post->setText(str_repeat('a', 100));
        $this->assertSame(str_repeat('a', 79) . '…', $post->getTitle());

        $post->setUrl(null);
        $this->assertSame('', $post->getUrl());
    }

    // The calendar's colour: a refusal anywhere shows before the approval, a post gone out everywhere is published
    public function testTheStateSaysWhereThePostStands(): void
    {
        $post = new SocialPost('gallery_media', '42', 'Title', 'https://example.org/42', null, new \DateTimeImmutable('+1 day'));
        $target = new SocialPostTarget($post, 'bluesky', 'Text');
        $this->assertSame('draft', $post->getState());

        $target->approve();
        $this->assertSame('approved', $post->getState());

        $target->markFailed('Down');
        $this->assertSame('failed', $post->getState());

        $target->markPublished('id');
        $this->assertSame('published', $post->getState());
    }

    // Moved to another content while nothing went out, a post keeps the one it went out with afterwards
    public function testTheContentChangesOnlyUntilThePostGoesOut(): void
    {
        $post = new SocialPost('gallery_media', '42', 'Photo 42', 'https://example.org/42', null, new \DateTimeImmutable('+1 day'));
        $target = new SocialPostTarget($post, 'bluesky', 'Text');

        $this->assertFalse($post->hasGoneOut());
        $this->assertTrue($post->changeContent(new SocialContent('43', 'Photo 43', 'https://example.org/43', imageUrl: 'https://example.org/43.jpg')));
        $this->assertSame(['43', 'Photo 43', 'https://example.org/43.jpg'], [$post->getSourceId(), $post->getTitle(), $post->getImageUrl()]);

        $target->markPublished('id');
        $this->assertTrue($post->hasGoneOut());
        $this->assertFalse($post->changeContent(new SocialContent('44', 'Photo 44', 'https://example.org/44')));
        $this->assertSame('43', $post->getSourceId());
    }

    // A post taken from a content and given its own text keeps the content's title
    public function testAPostFromAContentKeepsItsTitleWhenGivenAText(): void
    {
        $post = new SocialPost('gallery_media', '42', 'Fox', 'https://example.org/42', null, new \DateTimeImmutable('+1 day'));

        $post->setText('Photo du jour');

        $this->assertSame('Fox', $post->getTitle());
        $this->assertTrue($post->hasOwnText());
    }

    // Medias given new positions are read in that order, the post's picture being the first of them - a gap left by one taken off changing nothing
    public function testTheMediasAreReadInTheOrderOfTheirPositions(): void
    {
        $post = $this->post();
        $medias = [];
        foreach (['a', 'b', 'c'] as $position => $name) {
            $medias[$name] = new SocialMedia($post)->setFilename('social/' . $name . '.jpg')->setMimeType('image/jpeg')->setPosition($position);
            $post->addMedia($medias[$name]);
        }

        $post->removeMedia($medias['b']);
        $medias['c']->setPosition(0);
        $medias['a']->setPosition(1);

        $this->assertSame($post, $post->sortMedias());
        $this->assertSame([$medias['c'], $medias['a']], $post->getMedias()->getValues());
        $this->assertSame('/social/c.jpg', $post->getThumbnailUrl());
    }

    // A video among its medias, which no thumbnail shows
    public function testAPostKnowsAVideoGoesWithIt(): void
    {
        $post = new SocialPost(SocialPost::SOURCE_MANUAL, 'abc', '', '', null, new \DateTimeImmutable());
        $post->addMedia(SocialMedia::reference($post, 'medias/social/a.jpg', 'image/jpeg'));
        $this->assertFalse($post->hasVideo());

        $post->addMedia(SocialMedia::reference($post, 'medias/social/a.mp4', 'video/mp4'));
        $this->assertTrue($post->hasVideo());
    }

    // The first video among its medias, none without one
    public function testAPostGivesItsFirstVideo(): void
    {
        $post = new SocialPost(SocialPost::SOURCE_MANUAL, 'abc', '', '', null, new \DateTimeImmutable());
        $post->addMedia(SocialMedia::reference($post, 'medias/social/a.jpg', 'image/jpeg'));
        $this->assertNull($post->getVideoUrl());

        $post->addMedia(SocialMedia::reference($post, 'medias/social/a.mp4', 'video/mp4'));
        $post->addMedia(SocialMedia::reference($post, 'medias/social/b.mp4', 'video/mp4'));
        $this->assertSame(SocialMedia::reference($post, 'medias/social/a.mp4', 'video/mp4')->getPublicPath(), $post->getVideoUrl());
    }

    // A network's text headed on the post's screen by the network's name
    public function testATargetIsNamedByItsNetwork(): void
    {
        $post = new SocialPost(SocialPost::SOURCE_MANUAL, 'abc', 'Hello', '', null, new \DateTimeImmutable());

        $this->assertSame('Tiktok', (string) new SocialPostTarget($post, 'tiktok', 'Text'));
    }

    // A network with medias kept for it goes out with those alone, every other network with the medias kept for none
    public function testANetworksOwnMediasReplaceTheOthersThere(): void
    {
        $post = new SocialPost(SocialPost::SOURCE_MANUAL, 'abc', 'Hello', '', null, new \DateTimeImmutable('+1 day'));
        $board = SocialMedia::reference($post, 'medias/board.jpg', 'image/jpeg')->setNetwork('bluesky');
        $first = SocialMedia::reference($post, 'medias/panel-1.jpg', 'image/jpeg');
        $second = SocialMedia::reference($post, 'medias/panel-2.jpg', 'image/jpeg');
        $post->addMedia($first)->addMedia($board)->addMedia($second);

        $this->assertSame([$board], $post->getMediasFor('bluesky'));
        $this->assertSame([$first, $second], $post->getMediasFor('instagram'));
        $this->assertSame([], new SocialPost(SocialPost::SOURCE_MANUAL, 'abc', 'Hello', '', null, new \DateTimeImmutable('+1 day'))->getMediasFor('bluesky'));
    }
}
