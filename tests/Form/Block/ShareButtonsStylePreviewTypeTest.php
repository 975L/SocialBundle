<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Tests\Form\Block;

use c975L\SocialBundle\Form\Block\ShareButtonsStylePreviewType;
use c975L\SocialBundle\Service\ShareButtonsServiceInterface;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\PreloadedExtension;
use Symfony\Component\Form\Test\TypeTestCase;

class ShareButtonsStylePreviewTypeTest extends TypeTestCase
{
    // Pre-seeds a stub dispatcher, since TypeTestCase's mock without expectations is flagged by PHPUnit 13
    protected function setUp(): void
    {
        $this->dispatcher = $this->createStub(EventDispatcherInterface::class);
        parent::setUp();
    }

    private function createShareButtonsService(array $networks = ['facebook', 'bluesky']): ShareButtonsServiceInterface
    {
        $shareButtonsService = $this->createStub(ShareButtonsServiceInterface::class);
        $shareButtonsService->method('getNetworks')->willReturn($networks);

        return $shareButtonsService;
    }

    #[\Override]
    protected function getExtensions(): array
    {
        return [new PreloadedExtension([new ShareButtonsStylePreviewType($this->createShareButtonsService())], [])];
    }

    // Custom block prefix to override the widget, as setTemplatePath() is ignored on New/Edit
    public function testGetParentAndBlockPrefixEnableTheDedicatedFormTheme(): void
    {
        $type = new ShareButtonsStylePreviewType($this->createShareButtonsService());

        $this->assertSame(TextType::class, $type->getParent());
        $this->assertSame('share_buttons_style_preview', $type->getBlockPrefix());
    }

    // Every known network is rendered into the preview (client-side JS hides/reorders them to match the "networks" checkboxes live), not just whichever are actually checked
    public function testBuildViewExposesAllNetworksRegardlessOfSavedSelection(): void
    {
        $form = $this->factory->create(ShareButtonsStylePreviewType::class);

        $view = $form->createView();

        $this->assertSame(['facebook', 'bluesky'], $view->vars['all_networks']);
    }
}
