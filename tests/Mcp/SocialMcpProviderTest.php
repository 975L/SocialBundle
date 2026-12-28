<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Tests\Mcp;

use c975L\ConfigBundle\Mcp\McpGuard;
use c975L\SocialBundle\Entity\SocialPost;
use c975L\SocialBundle\Entity\SocialPostTarget;
use c975L\SocialBundle\Mcp\SocialAdminTools;
use c975L\SocialBundle\Mcp\SocialHighlightTools;
use c975L\SocialBundle\Mcp\SocialMcpAccess;
use c975L\SocialBundle\Mcp\SocialMcpProvider;
use c975L\SocialBundle\Mcp\SocialMediaTools;
use c975L\SocialBundle\Mcp\SocialSeriesTools;
use c975L\SocialBundle\Mcp\SocialSlotTools;
use c975L\SocialBundle\Repository\SocialHighlightRepository;
use c975L\SocialBundle\Repository\SocialPostRepository;
use c975L\SocialBundle\Repository\SocialSeriesRepository;
use c975L\SocialBundle\Repository\SocialSlotRepository;
use c975L\SocialBundle\Service\SocialMediaChecker;
use c975L\SocialBundle\Service\SocialMediaPicker;
use c975L\SocialBundle\Service\SocialPlanner;
use c975L\SocialBundle\Service\SocialPublisher;
use c975L\SocialBundle\Service\SocialSeriesDeleter;
use c975L\SocialBundle\Service\SocialSeriesProlonger;
use c975L\SocialBundle\Service\SocialSlotCalendar;
use c975L\SocialBundle\Service\SocialSlotPlan;
use c975L\SocialBundle\Service\SocialSlotRelayer;
use c975L\UiBundle\Contract\BrowsableSocialContentSourceInterface;
use c975L\UiBundle\Model\SocialContent;
use c975L\UiBundle\Repository\BlockRepository;
use Doctrine\ORM\EntityManagerInterface;
use Mcp\Server\Exception\ToolCallException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Clock\MockClock;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class SocialMcpProviderTest extends TestCase
{
    use McpToolsTestTrait;

    // The tools named under the "social" key, the writing ones flagged
    public function testTools(): void
    {
        $tools = iterator_to_array($this->provider()->getMcpTools(), false);

        $this->assertSame('social', $this->provider()->getMcpKey());
        $this->assertSame(['social_list', 'social_get', 'social_create', 'social_edit', 'social_change_content', 'social_media_libraries', 'social_media_attach', 'social_media_remove', 'social_slots', 'social_slot_save', 'social_slot_delete', 'social_plan', 'social_slot_relay', 'social_highlights', 'social_highlight_save', 'social_highlight_delete', 'social_series', 'social_series_get', 'social_series_prolong', 'social_series_delete', 'social_approve', 'social_publish_now', 'social_delete', 'social_settings', 'social_settings_edit'], array_map(static fn ($tool): string => $tool->name, $tools));
        $this->assertSame([false, false, true, true, true, false, true, true, false, true, true, false, true, false, true, true, false, false, true, true, true, true, true, false, true], array_map(static fn ($tool): bool => $tool->writes, $tools));
        $this->assertSame([false, false, false, false, false, false, false, true, false, false, true, false, false, false, false, true, false, false, false, true, false, false, true, false, false], array_map(static fn ($tool): bool => $tool->destroys, $tools));
    }

    // The posts planned in the days asked, in their order, each network with its status
    public function testList(): void
    {
        $later = $this->post('item-2', '2026-11-23 09:00');
        $sooner = $this->post('item-1', '2026-11-22 09:00');
        $repository = $this->createStub(SocialPostRepository::class);
        $repository->method('findPlannedBetween')->willReturn([$later, $sooner]);

        $list = $this->provider($repository)->list('2026-11-21', '2026-11-30');

        $this->assertSame(['item-1', 'item-2'], array_column($list, 'title'));
        $this->assertSame(['catalog' => 'draft'], $list[0]['networks']);

        $this->expectException(ToolCallException::class);
        $this->provider($repository)->list('2026-11-30', '2026-11-21');
    }

    // A draft written at the moment asked, never approved, a moment gone refused
    public function testCreateDraft(): void
    {
        $persisted = [];
        $entityManager = $this->createStub(EntityManagerInterface::class);
        $entityManager->method('persist')->willReturnCallback(static function (object $entity) use (&$persisted): void {
            $persisted[] = $entity;
        });

        $created = $this->provider(entityManager: $entityManager)->create(' text-2 ', '2026-11-22 09:05', 'https://example.com/item-1');

        $this->assertSame(['planned' => '2026-11-22 09:00', 'networks' => ['catalog']], ['planned' => $created['planned'], 'networks' => $created['networks']]);
        $this->assertInstanceOf(SocialPost::class, $persisted[0]);
        $this->assertSame(['text-2', 'https://example.com/item-1', 'draft'], [$persisted[0]->getText(), $persisted[0]->getUrl(), $persisted[0]->getState()]);

        $this->expectException(ToolCallException::class);
        $this->provider()->create('text-1', '2026-11-20 09:00');
    }

    // A draft written from a content holds it, its link and picture the content's, a content held elsewhere or unknown refused
    public function testCreateHoldsItsSource(): void
    {
        $publisher = $this->sourcePublisher(false);
        $persisted = [];
        $entityManager = $this->createStub(EntityManagerInterface::class);
        $entityManager->method('persist')->willReturnCallback(static function (object $entity) use (&$persisted): void {
            $persisted[] = $entity;
        });

        $this->provider(entityManager: $entityManager, publisher: $publisher)->create('text-1', '2026-11-22 09:00', null, [], 'page:12');

        $this->assertSame(['page', '12', 'https://example.com/item-1', 'https://example.com/item-1.jpg'], [$persisted[0]->getSourceType(), $persisted[0]->getSourceId(), $persisted[0]->getUrl(), $persisted[0]->getImageUrl()]);
        $this->assertSame('text-1', $persisted[0]->getText());

        $this->expectException(ToolCallException::class);
        $this->provider(publisher: $this->sourcePublisher(true))->create('text-1', '2026-11-22 09:00', null, [], 'page:12');
    }

    // A source no content of the site answers is refused
    public function testCreateRefusesAnUnknownSource(): void
    {
        $this->expectException(ToolCallException::class);
        $this->provider()->create('text-1', '2026-11-22 09:00', null, [], 'page');
    }

    // A draft corrected takes the content it is written from, keeping its own text
    public function testEditHoldsASource(): void
    {
        $post = $this->post('item-1', '2026-11-22 09:00');
        $repository = $this->createStub(SocialPostRepository::class);
        $repository->method('find')->willReturn($post);

        $this->provider($repository, publisher: $this->sourcePublisher(false))->edit(1, 'text-2', 'page:12');

        $this->assertSame(['page', '12', 'text-2', 'https://example.com/item-1'], [$post->getSourceType(), $post->getSourceId(), $post->getText(), $post->getUrl()]);
    }

    // A post moved to the content named, its source type's prefix taken off, or to one drawn again when none is named
    public function testChangeContent(): void
    {
        $repository = $this->createStub(SocialPostRepository::class);
        $repository->method('find')->willReturn($this->post('item-1', '2026-11-22 09:00'));
        $publisher = $this->createMock(SocialPublisher::class);
        $publisher->method('browsableSourceOf')->willReturn($this->createStub(BrowsableSocialContentSourceInterface::class));
        $publisher->expects($this->once())->method('changeContent')->with($this->anything(), 'item-2')->willReturn(true);
        $publisher->expects($this->once())->method('redraw')->willReturn(true);
        $provider = $this->provider($repository, publisher: $publisher);

        $this->assertSame('item-1', $provider->changeContent(1, 'manual:item-2')['title']);
        $provider->changeContent(1);
    }

    // A post written on its screen has no source to change its content in
    public function testChangeContentRefusedWithoutSource(): void
    {
        $repository = $this->createStub(SocialPostRepository::class);
        $repository->method('find')->willReturn($this->post('item-1', '2026-11-22 09:00'));

        $this->expectExceptionMessageIsOrContains('may not change');
        $this->provider($repository)->changeContent(1);
    }

    // An approved post keeps its content, its approval holding what goes out
    public function testChangeContentRefusesAnApprovedPost(): void
    {
        $approved = $this->post('item-1', '2026-11-22 09:00');
        $approved->approve();
        $repository = $this->createStub(SocialPostRepository::class);
        $repository->method('find')->willReturn($approved);
        $publisher = $this->createMock(SocialPublisher::class);
        $publisher->expects($this->never())->method('changeContent');

        $this->expectExceptionMessageIsOrContains('no draft');
        $this->provider($repository, publisher: $publisher)->changeContent(1, 'item-2');
    }

    // A content taken or unknown is refused, the post left as it was
    public function testChangeContentRefusesAContentTaken(): void
    {
        $repository = $this->createStub(SocialPostRepository::class);
        $repository->method('find')->willReturn($this->post('item-1', '2026-11-22 09:00'));
        $publisher = $this->createStub(SocialPublisher::class);
        $publisher->method('browsableSourceOf')->willReturn($this->createStub(BrowsableSocialContentSourceInterface::class));
        $publisher->method('changeContent')->willReturn(false);

        $this->expectExceptionMessageIsOrContains('no free content');
        $this->provider($repository, publisher: $publisher)->changeContent(1, 'item-2');
    }

    // A post read with its text and each network's version
    public function testGet(): void
    {
        $repository = $this->createStub(SocialPostRepository::class);
        $repository->method('find')->willReturn($this->post('item-1', '2026-11-22 09:00'));

        $post = $this->provider($repository)->get(1);

        $this->assertSame(['item-1', null, null, []], [$post['text'], $post['url'], $post['series'], $post['medias']]);
        $this->assertSame([['network' => 'catalog', 'status' => 'draft', 'text' => 'item-1', 'comment' => null, 'made_for_kids' => null, 'published' => null, 'error' => null]], $post['targets']);
    }

    // A day PHP would roll over is refused rather than read as another one
    public function testListRefusesADayRolledOver(): void
    {
        $this->expectException(ToolCallException::class);
        $this->provider()->list('2026-02-30');
    }

    // An address a post may not hold is refused before anything is written
    public function testCreateRefusesAnAddressNotWeb(): void
    {
        $this->expectException(ToolCallException::class);
        $this->provider()->create('text-1', url: 'ftp://example.com/item-1');
    }

    // A network not connected is refused before anything is written
    public function testCreateRefusesANetworkNotConnected(): void
    {
        $this->expectException(ToolCallException::class);
        $this->provider()->create('text-1', networks: ['other']);
    }

    // A network taking videos alone is refused, a draft written here having no media
    public function testCreateRefusesANetworkOfVideosAlone(): void
    {
        $this->expectExceptionMessageIsOrContains('Videos only: video.');
        $this->provider()->create('text-1', networks: ['video']);
    }

    // A moment gone is refused, a draft never planned in the past
    public function testCreateRefusesAMomentGone(): void
    {
        $this->expectException(ToolCallException::class);
        $this->provider()->create('text-1', '2026-11-21 09:00');
    }

    // A minute another post holds is refused, naming it, whatever its networks
    public function testCreateRefusesAMinuteHeld(): void
    {
        $repository = $this->createStub(SocialPostRepository::class);
        $repository->method('findTakenAt')->willReturn(['2026-11-22 09:00' => 'item-2']);

        $this->expectException(ToolCallException::class);
        $this->expectExceptionMessageIsOrContains('The moment 2026-11-22 09:00 is already held by "item-2"');
        $this->provider($repository)->create('text-1', '2026-11-22 09:00');
    }

    // An empty text is refused before anything is written
    public function testCreateRefusesAnEmptyText(): void
    {
        $this->expectException(ToolCallException::class);
        $this->provider()->create('  ');
    }

    // A post written from a content, without a text of its own, is left to the back office
    public function testEditRefusesAPostWrittenFromAContent(): void
    {
        $post = new SocialPost('book', '12', 'item-1', '', null, new \DateTimeImmutable('2026-11-22 09:00'));
        new SocialPostTarget($post, 'catalog', 'item-1');
        $repository = $this->createStub(SocialPostRepository::class);
        $repository->method('find')->willReturn($post);

        $this->expectException(ToolCallException::class);
        $this->provider($repository)->edit(1, 'text-2');
    }

    // A draft's text corrected, its networks' texts written again
    public function testEdit(): void
    {
        $post = $this->post('item-1', '2026-11-22 09:00');
        $repository = $this->createStub(SocialPostRepository::class);
        $repository->method('find')->willReturn($post);
        $publisher = $this->createMock(SocialPublisher::class);
        $publisher->expects($this->once())->method('rewriteTargets')->with($post);

        $this->assertSame('draft', $this->provider($repository, publisher: $publisher)->edit(1, 'text-2')['state']);
        $this->assertSame('text-2', $post->getText());
    }

    // The kids' answer given with the text, left as it is without one
    public function testEditAnswersMadeForKids(): void
    {
        $post = $this->post('item-1', '2026-11-22 09:00');
        $repository = $this->createStub(SocialPostRepository::class);
        $repository->method('find')->willReturn($post);
        $publisher = $this->createStub(SocialPublisher::class);
        $publisher->method('supportsMadeForKids')->willReturn(true);
        $provider = $this->provider($repository, publisher: $publisher);

        $provider->edit(1, 'text-2', madeForKids: false);
        $provider->edit(1, 'text-3');

        $this->assertFalse($post->getTargets()->first()->getMadeForKids());
    }

    // An answer about kids on a post that does not go to YouTube is refused rather than lost, the post left as it was
    public function testEditRefusesMadeForKidsWithoutYoutube(): void
    {
        $post = $this->post('item-1', '2026-11-22 09:00');
        $repository = $this->createStub(SocialPostRepository::class);
        $repository->method('find')->willReturn($post);

        try {
            $this->provider($repository)->edit(1, 'text-2', madeForKids: false);
            $this->fail('The answer should be refused.');
        } catch (ToolCallException) {
            $this->assertSame('item-1', $post->getText());
        }
    }

    // An approved post is left to the back office
    public function testEditRefusesAnApprovedPost(): void
    {
        $post = $this->post('item-1', '2026-11-22 09:00');
        $post->approve();
        $repository = $this->createStub(SocialPostRepository::class);
        $repository->method('find')->willReturn($post);

        $this->expectException(ToolCallException::class);
        $this->provider($repository)->edit(1, 'text-2');
    }

    // An account that does not edit the calendar is refused every tool
    public function testRefusedWithoutTheRole(): void
    {
        $this->expectException(ToolCallException::class);
        $this->provider(granted: false)->list();
    }

    // A post written by hand on the "catalog" network, still a draft
    private function post(string $title, string $plannedAt): SocialPost
    {
        $post = new SocialPost(SocialPost::SOURCE_MANUAL, $title, $title, '', null, new \DateTimeImmutable($plannedAt))->setText($title);
        new SocialPostTarget($post, 'catalog', $title);

        return $post;
    }

    // A publisher finding the content "page:12", held elsewhere or not
    private function sourcePublisher(bool $held): SocialPublisher
    {
        $publisher = $this->createStub(SocialPublisher::class);
        $publisher->method('createManual')->willReturnCallback(fn (\DateTimeImmutable $at): SocialPost => $this->post('', $at->format('Y-m-d H:i')));
        $publisher->method('getConnectedNetworkNames')->willReturn(['catalog']);
        $publisher->method('getNetworkNamesWithoutVideo')->willReturn(['catalog']);
        $publisher->method('findContentOf')->willReturn(new SocialContent('12', 'item-1', 'https://example.com/item-1', imageUrl: 'https://example.com/item-1.jpg'));
        $publisher->method('isHeldOutside')->willReturn($held);

        return $publisher;
    }

    // The provider for an account editing the calendar or not, "catalog" the only network connected
    private function provider(?SocialPostRepository $repository = null, ?EntityManagerInterface $entityManager = null, ?SocialPublisher $publisher = null, bool $granted = true): SocialMcpProvider
    {
        if (null === $publisher) {
            $publisher = $this->createStub(SocialPublisher::class);
            $publisher->method('createManual')->willReturnCallback(fn (\DateTimeImmutable $at): SocialPost => $this->post('', $at->format('Y-m-d H:i')));
            $publisher->method('getConnectedNetworkNames')->willReturn(['catalog', 'video']);
            $publisher->method('getNetworkNamesWithoutVideo')->willReturn(['catalog']);
        }
        $config = $this->editorConfig();
        $security = $this->security($granted);

        $access = new SocialMcpAccess($config, $security);
        $clock = new MockClock('2026-11-21 10:00');
        $entityManager ??= $this->createStub(EntityManagerInterface::class);
        $slotTools = new SocialSlotTools($this->createStub(SocialSlotRepository::class), $this->createStub(SocialSeriesRepository::class), new SocialSlotCalendar(), $this->createStub(SocialSlotRelayer::class), $entityManager, $this->createStub(ValidatorInterface::class), $access, $clock, $this->createStub(SocialSlotPlan::class));

        $guard = new McpGuard($security, $config, $this->createStub(ValidatorInterface::class));
        $seriesTools = new SocialSeriesTools($this->createStub(SocialSeriesRepository::class), $this->createStub(SocialPostRepository::class), $this->createStub(SocialSlotRepository::class), $this->createStub(SocialSeriesProlonger::class), $this->createStub(SocialSeriesDeleter::class), $access, $guard, $clock);

        $adminTools = new SocialAdminTools($guard, $repository ?? $this->createStub(SocialPostRepository::class), $publisher, $this->createStub(SocialMediaChecker::class), $this->createStub(BlockRepository::class), $this->createStub(FormFactoryInterface::class), $entityManager, $this->createStub(TranslatorInterface::class));

        $highlightTools = new SocialHighlightTools($this->createStub(SocialHighlightRepository::class), $entityManager, $this->createStub(ValidatorInterface::class), $access);
        $mediaTools = new SocialMediaTools($repository ?? $this->createStub(SocialPostRepository::class), $this->createStub(SocialMediaPicker::class), $entityManager, $access, $this->createStub(TranslatorInterface::class));

        return new SocialMcpProvider($repository ?? $this->createStub(SocialPostRepository::class), $publisher, new SocialPlanner(), $entityManager, $access, $slotTools, $seriesTools, $clock, $adminTools, $highlightTools, $mediaTools);
    }
}
