<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Tests\Controller\Management;

use c975L\SocialBundle\Controller\Management\SocialSlotsController;
use c975L\SocialBundle\Entity\SocialHighlight;
use c975L\SocialBundle\Entity\SocialSeries;
use c975L\SocialBundle\Entity\SocialSlot;
use c975L\SocialBundle\Form\SocialHighlightType;
use c975L\SocialBundle\Repository\SocialHighlightRepository;
use c975L\SocialBundle\Repository\SocialSeriesRepository;
use c975L\SocialBundle\Repository\SocialSlotRepository;
use c975L\SocialBundle\Service\SocialSlotCalendar;
use c975L\SocialBundle\Service\SocialSlotRelayer;
use c975L\SocialBundle\Tests\Controller\ControllerTestTrait;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Psr\Container\ContainerInterface;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

// The plan's actions: a slot or a highlight taken off and a series' drafts laid again only with the screen's token
class SocialSlotsControllerTest extends TestCase
{
    use ControllerTestTrait;

    // A form of the week posted with the given fields
    /** @param array<string, string> $fields */
    private function posted(array $fields): Request
    {
        $request = Request::create('/management/social-slots', 'POST', $fields);
        $request->setSession(new Session(new MockArraySessionStorage()));

        return $request;
    }

    private function controller(Request $request, EntityManagerInterface $entityManager, ?SocialSlotRelayer $relayer = null): SocialSlotsController
    {
        $slots = $this->createStub(SocialSlotRepository::class);
        $slots->method('find')->willReturn(new SocialSlot()->setLabel('item-1'));
        $series = $this->createStub(SocialSeriesRepository::class);
        $series->method('find')->willReturn(new SocialSeries('item-1', 1, 'days', 1, [], 'text', 'Text', [], ['bluesky']));

        $highlights = $this->createStub(SocialHighlightRepository::class);
        $highlights->method('find')->willReturnCallback(static fn (int $id): ?SocialHighlight => 1 === $id ? new SocialHighlight()->setTitle('item-1') : null);

        $controller = new SocialSlotsController($this->configService(), $slots, $series, new SocialSlotCalendar(), $relayer ?? $this->createStub(SocialSlotRelayer::class), $entityManager, $highlights);
        $controller->setContainer($this->createContainer($request));

        return $controller;
    }

    // A slot is taken off with the screen's token, a forged request leaving it on the week
    public function testASlotIsDeletedWithTheTokenOnly(): void
    {
        $this->assertDeletedWithTheTokenOnly('delete', SocialSlot::class, 'flash.social_slot_deleted');
    }

    // A series' drafts are laid again with the screen's token, how many moved said
    public function testTheDraftsAreLaidAgainWithTheTokenOnly(): void
    {
        $forged = $this->posted(['series' => '1', 'token' => 'forged']);
        $relayer = $this->createMock(SocialSlotRelayer::class);
        $relayer->expects($this->never())->method('relay');
        $this->controller($forged, $this->createStub(EntityManagerInterface::class), $relayer)->relay($forged);

        $request = $this->posted(['series' => '1', 'token' => 'valid']);
        $relayer = $this->createMock(SocialSlotRelayer::class);
        $relayer->expects($this->once())->method('relay')->willReturn(2);
        $this->controller($request, $this->createStub(EntityManagerInterface::class), $relayer)->relay($request);

        $this->assertSame(['success' => ['flash.social_slot_relayed']], $this->flashes($request));
    }

    // A highlight is taken off with the screen's token, a forged request leaving it on the plan
    public function testAHighlightIsDeletedWithTheTokenOnly(): void
    {
        $this->assertDeletedWithTheTokenOnly('deleteHighlight', SocialHighlight::class, 'flash.social_highlight_deleted');
    }

    // The row of id 1 left in place by a forged request, removed with the screen's token, its flash said and the plan shown again
    /** @param class-string $removed */
    private function assertDeletedWithTheTokenOnly(string $action, string $removed, string $flash): void
    {
        $forged = $this->posted(['id' => '1', 'token' => 'forged']);
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects($this->never())->method('remove');
        $this->controller($forged, $entityManager)->{$action}($forged);

        $request = $this->posted(['id' => '1', 'token' => 'valid']);
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects($this->once())->method('remove')->with($this->isInstanceOf($removed));
        $response = $this->controller($request, $entityManager)->{$action}($request);

        $this->assertSame(['success' => [$flash]], $this->flashes($request));
        $this->assertTrue($response->isRedirect('/' . SocialSlotsController::ROUTE));
    }

    // A highlight asked by an id it does not have answers 404
    public function testAnUnknownHighlightIsNotFound(): void
    {
        $request = Request::create('/management/social-slots', 'GET', ['highlight' => '9']);

        $this->expectException(NotFoundHttpException::class);
        $this->controller($request, $this->createStub(EntityManagerInterface::class))->index($request);
    }

    // A new highlight asked by ?highlight=0 is saved through its own form, then the plan shown again
    public function testANewHighlightIsSaved(): void
    {
        $request = $this->posted([]);
        $request->query->set('highlight', '0');
        $form = $this->createStub(FormInterface::class);
        $form->method('isSubmitted')->willReturn(true);
        $form->method('isValid')->willReturn(true);
        $formFactory = $this->createMock(FormFactoryInterface::class);
        $formFactory->expects($this->once())->method('create')->with(SocialHighlightType::class, $this->isInstanceOf(SocialHighlight::class))->willReturn($form);
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects($this->once())->method('persist')->with($this->isInstanceOf(SocialHighlight::class));
        $entityManager->expects($this->once())->method('flush');

        $controller = $this->controller($request, $entityManager);
        $controller->setContainer($this->withFormFactory($request, $formFactory));
        $response = $controller->index($request);

        $this->assertSame(['success' => ['flash.social_highlight_saved']], $this->flashes($request));
        $this->assertTrue($response->isRedirect('/' . SocialSlotsController::ROUTE));
    }

    // The test container with a form factory besides
    private function withFormFactory(Request $request, FormFactoryInterface $formFactory): ContainerInterface
    {
        $base = $this->createContainer($request);
        $container = $this->createStub(ContainerInterface::class);
        $container->method('has')->willReturnCallback(static fn (string $id): bool => 'form.factory' === $id || $base->has($id));
        $container->method('get')->willReturnCallback(static fn (string $id) => 'form.factory' === $id ? $formFactory : $base->get($id));

        return $container;
    }
}
