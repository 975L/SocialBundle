<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Mcp;

use c975L\ConfigBundle\Mcp\McpGuard;
use c975L\ConfigBundle\Mcp\McpTool;
use c975L\SocialBundle\Entity\SocialPost;
use c975L\SocialBundle\Form\Block\ShareButtonsSettingsType;
use c975L\SocialBundle\Form\Block\SocialLinksType;
use c975L\SocialBundle\Repository\SocialPostRepository;
use c975L\SocialBundle\Service\SocialMediaChecker;
use c975L\SocialBundle\Service\SocialPublisher;
use c975L\UiBundle\Entity\Block;
use c975L\UiBundle\Repository\BlockRepository;
use Doctrine\ORM\EntityManagerInterface;
use Mcp\Server\Exception\ToolCallException;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

// What goes out to the networks is an administrator's, as the screens' buttons are: a post approved for its moment or taken back, sent at once, deleted; the site-wide links to the site's own accounts and its share buttons written through their blocks' own forms
class SocialAdminTools
{
    // The singleton blocks of the site's accounts and of its share buttons, as their screens name them, with the form each screen writes them through
    private const array SETTINGS = [
        'links' => ['kind' => 'social_links', 'form' => SocialLinksType::class],
        'share_buttons' => ['kind' => 'share_buttons_settings', 'form' => ShareButtonsSettingsType::class],
    ];

    public function __construct(
        private readonly McpGuard $guard,
        private readonly SocialPostRepository $postRepository,
        private readonly SocialPublisher $publisher,
        private readonly SocialMediaChecker $mediaChecker,
        private readonly BlockRepository $blockRepository,
        private readonly FormFactoryInterface $formFactory,
        private readonly EntityManagerInterface $entityManager,
        private readonly TranslatorInterface $translator,
    ) {
    }

    /** @return iterable<McpTool> */
    public function getMcpTools(): iterable
    {
        yield new McpTool('social_approve', 'Approve a post', 'For an administrator: approves a post for its moment, a media a network does not take refused, or takes the approval back.', $this->approve(...), true);
        yield new McpTool('social_publish_now', 'Send a post now', 'For an administrator: sends a post to its networks at once, with what each network answered.', $this->publishNow(...), true);
        yield new McpTool('social_delete', 'Delete a post', 'For an administrator: deletes a post, what already went out kept on the networks.', $this->delete(...), true, true);
        yield new McpTool('social_settings', 'Social settings', 'The links to the site\'s own accounts on the networks (links) and its share buttons (share_buttons): networks and style.', $this->settings(...));
        yield new McpTool('social_settings_edit', 'Write the social settings', 'For an administrator: writes the links to the site\'s accounts or its share buttons, only the fields given, through their own form, seen at once on every page.', $this->editSettings(...), true);
    }

    // A post approved for its moment, a media a network refuses keeping it a draft, or its approval taken back
    /**
     * @param int  $post     id of the post
     * @param bool $approved true to approve it, false to take the approval back
     *
     * @return array{id: ?int, state: string}
     */
    public function approve(int $post, bool $approved = true): array
    {
        $found = $this->post($post);
        if ($approved) {
            $problems = [];
            foreach ($this->mediaChecker->check($found, true) as $network => $messages) {
                foreach ($messages as $message) {
                    $problems[] = $network . ': ' . $message->trans($this->translator);
                }
            }
            if ([] !== $problems) {
                throw new ToolCallException(sprintf('A network does not take its media: %s.', implode(' ', $problems)));
            }
            $found->approve();
        } else {
            $found->unapprove();
        }
        $this->entityManager->flush();

        return ['id' => $found->getId(), 'state' => $found->getState()];
    }

    // A post sent at once, with what each network answered
    /**
     * @param int $post id of the post
     *
     * @return array{id: ?int, report: array<string, mixed>}
     */
    public function publishNow(int $post): array
    {
        $found = $this->post($post);
        $report = $this->publisher->publish($found);
        if (null === $report) {
            throw new ToolCallException('The post is being sent already.');
        }

        return ['id' => $found->getId(), 'report' => $report];
    }

    // A post deleted, what already went out kept on the networks
    /**
     * @param int $post id of the post
     *
     * @return array{id: int}
     */
    public function delete(int $post): array
    {
        $found = $this->post($post);
        if (!$this->publisher->delete($found, true)) {
            throw new ToolCallException($found->hasGoneOut() ? 'The post went out: it stays on the networks and in the calendar.' : 'The post is being sent: try again in a moment.');
        }

        return ['id' => $post];
    }

    // The links to the site's accounts and its share buttons
    /** @return array<string, array<string, mixed>> */
    public function settings(): array
    {
        $this->guard->role('site-role-editor', 'This account may not work on the social settings.');
        $settings = [];
        foreach (self::SETTINGS as $name => $setting) {
            $settings[$name] = $this->blockRepository->findOneByKind($setting['kind'])?->getData() ?? [];
        }

        return $settings;
    }

    // The links to the site's accounts or its share buttons written through their block's own form, only the fields given
    /**
     * @param string               $which links or share_buttons
     * @param array<string, mixed> $data  the fields given, as social_settings reads them
     *
     * @return array<string, mixed>
     */
    public function editSettings(string $which, array $data): array
    {
        $this->guard->role('site-role-admin', 'Only an administrator writes the social settings.');
        $setting = self::SETTINGS[$which] ?? throw new ToolCallException('Write links or share_buttons.');
        $block = $this->blockRepository->findOneByKind($setting['kind']) ?? new Block()->setKind($setting['kind']);
        $form = $this->formFactory->create($setting['form'], $block->getData(), ['csrf_protection' => false]);
        $form->submit($data, false);
        if (!$form->isValid()) {
            $messages = [];
            foreach ($form->getErrors(true) as $error) {
                $messages[] = $error->getMessage();
            }
            throw new ToolCallException(implode(' ', $messages) ?: 'The settings are refused.');
        }
        $block->setData((array) $form->getData());
        $this->guard->valid($block);
        if (null === $block->getId()) {
            $this->entityManager->persist($block);
        }
        $this->entityManager->flush();

        return $block->getData();
    }

    // A post by its id, for an administrator
    private function post(int $id): SocialPost
    {
        $this->guard->role('site-role-admin', 'Only an administrator approves, sends or deletes a post.');

        return $this->postRepository->find($id) ?? throw new ToolCallException(sprintf('No post %d.', $id));
    }
}
