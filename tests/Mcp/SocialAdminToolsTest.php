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
use c975L\ConfigBundle\Service\ConfigServiceInterface;
use c975L\SocialBundle\Entity\SocialPost;
use c975L\SocialBundle\Entity\SocialPostTarget;
use c975L\SocialBundle\Form\Block\SocialLinksType;
use c975L\SocialBundle\Mcp\SocialAdminTools;
use c975L\SocialBundle\Repository\SocialPostRepository;
use c975L\SocialBundle\Service\SocialMediaChecker;
use c975L\SocialBundle\Service\SocialPublisher;
use c975L\UiBundle\Entity\Block;
use c975L\UiBundle\Repository\BlockRepository;
use Doctrine\ORM\EntityManagerInterface;
use Mcp\Server\Exception\ToolCallException;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\Translation\TranslatableMessage;
use Symfony\Component\Validator\ConstraintViolationList;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

// What goes out is an administrator's: approving, sending at once, deleting, and the site-wide social settings written through their own forms
class SocialAdminToolsTest extends TestCase
{
    // An editor is refused every tool but reading the settings, an account editing nothing every tool
    public function testRefusals(): void
    {
        $editor = $this->tools(['site-role-editor']);
        foreach ([static fn (): array => $editor->approve(1), static fn (): array => $editor->publishNow(1), static fn (): array => $editor->delete(1), static fn (): array => $editor->editSettings('links', [])] as $call) {
            $this->assertStringContainsString('administrator', $this->refusal($call));
        }
        $this->assertSame(['links' => [], 'share_buttons' => []], $editor->settings());
        $this->assertStringContainsString('may not', $this->refusal(fn (): array => $this->tools([])->settings()));
    }

    // A post approved unless a network refuses its media, the refusal saying why, its approval taken back
    public function testApprove(): void
    {
        $post = new SocialPost(SocialPost::SOURCE_MANUAL, 'item-1', 'item-1', '', null, new \DateTimeImmutable('2026-12-01 10:00'));
        new SocialPostTarget($post, 'catalog', 'item-1');
        $this->assertSame('approved', $this->tools(post: $post)->approve(1)['state']);
        $this->assertSame('draft', $this->tools(post: $post)->approve(1, false)['state']);

        $checker = $this->createStub(SocialMediaChecker::class);
        $checker->method('check')->willReturn(['catalog' => [new TranslatableMessage('item-1')]]);
        $this->assertStringContainsString('catalog: item-1', $this->refusal(fn (): array => $this->tools(post: $post, checker: $checker)->approve(1)));
        $this->assertSame('draft', $post->getState());
    }

    // A post sent at once with each network's answer, one being sent already refused
    public function testPublishNow(): void
    {
        $publisher = $this->createStub(SocialPublisher::class);
        $publisher->method('publish')->willReturn(null, ['catalog' => ['status' => 'published']]);
        $tools = $this->tools(post: new SocialPost(SocialPost::SOURCE_MANUAL, 'item-1', 'item-1', '', null, new \DateTimeImmutable('2026-12-01 10:00')), publisher: $publisher);

        $this->assertStringContainsString('being sent', $this->refusal(static fn (): array => $tools->publishNow(1)));
        $this->assertSame(['catalog' => ['status' => 'published']], $tools->publishNow(1)['report']);
    }

    // A post being sent or gone out is not deleted, the agent told why
    public function testDelete(): void
    {
        $publisher = $this->createStub(SocialPublisher::class);
        $publisher->method('delete')->willReturn(false, true);
        $tools = $this->tools(post: new SocialPost(SocialPost::SOURCE_MANUAL, 'item-1', 'item-1', '', null, new \DateTimeImmutable('2026-12-01 10:00')), publisher: $publisher);

        $this->assertStringContainsString('being sent', $this->refusal(static fn (): array => $tools->delete(1)));
        $this->assertSame(['id' => 1], $tools->delete(1));
    }

    // The links written through their own form, a new singleton block made when none is saved, an unknown setting refused
    public function testEditSettings(): void
    {
        $form = $this->createStub(FormInterface::class);
        $form->method('isValid')->willReturn(true);
        $form->method('getData')->willReturn(['links' => [['label' => 'item-1', 'url' => 'https://example.com']]]);
        $factory = $this->createMock(FormFactoryInterface::class);
        $factory->expects($this->once())->method('create')->with(SocialLinksType::class)->willReturn($form);
        $persisted = [];
        $entityManager = $this->createStub(EntityManagerInterface::class);
        $entityManager->method('persist')->willReturnCallback(static function (object $entity) use (&$persisted): void {
            $persisted[] = $entity;
        });
        $tools = $this->tools(factory: $factory, entityManager: $entityManager);

        $this->assertSame('item-1', $tools->editSettings('links', ['links' => []])['links'][0]['label']);
        $this->assertInstanceOf(Block::class, $persisted[0]);
        $this->assertSame('social_links', $persisted[0]->getKind());
        $this->assertStringContainsString('links or share_buttons', $this->refusal(static fn (): array => $tools->editSettings('colours', [])));
    }

    // The tools for an account holding the role entries given
    /** @param list<string> $roles */
    private function tools(array $roles = ['site-role-editor', 'site-role-admin'], ?SocialPost $post = null, ?SocialMediaChecker $checker = null, ?SocialPublisher $publisher = null, ?FormFactoryInterface $factory = null, ?EntityManagerInterface $entityManager = null): SocialAdminTools
    {
        $config = $this->createStub(ConfigServiceInterface::class);
        $config->method('get')->willReturnCallback(static fn (string $key): string => 'ROLE_' . $key);
        $security = $this->createStub(Security::class);
        $security->method('isGranted')->willReturnCallback(static fn (string $role): bool => \in_array(substr($role, 5), $roles, true));
        $validator = $this->createStub(ValidatorInterface::class);
        $validator->method('validate')->willReturn(new ConstraintViolationList());
        $posts = $this->createStub(SocialPostRepository::class);
        $posts->method('find')->willReturn($post);
        $translator = $this->createStub(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);

        return new SocialAdminTools(new McpGuard($security, $config, $validator), $posts, $publisher ?? $this->createStub(SocialPublisher::class), $checker ?? $this->createStub(SocialMediaChecker::class), $this->createStub(BlockRepository::class), $factory ?? $this->createStub(FormFactoryInterface::class), $entityManager ?? $this->createStub(EntityManagerInterface::class), $translator);
    }

    // The message of the refusal a call ends on, the test failed when it ends on none
    private function refusal(callable $call): string
    {
        try {
            $call();
        } catch (ToolCallException $exception) {
            return $exception->getMessage();
        }

        $this->fail('The call was not refused.');
    }
}
