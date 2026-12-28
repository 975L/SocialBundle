<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Tests\Form;

use c975L\ConfigBundle\Service\ConfigServiceInterface;
use c975L\SocialBundle\Entity\SocialPostTarget;
use c975L\SocialBundle\Form\YoutubeOptionsType;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Form\PreloadedExtension;
use Symfony\Component\Form\Test\TypeTestCase;

class YoutubeOptionsTypeTest extends TypeTestCase
{
    private bool $forKids = true;

    // A stub rather than TypeTestCase's own mock, which PHPUnit 13 flags as used without expectations
    protected function setUp(): void
    {
        $this->dispatcher = $this->createStub(EventDispatcherInterface::class);
        parent::setUp();
    }

    // The site's setting, for kids or not
    #[\Override]
    protected function getExtensions(): array
    {
        $configService = $this->createStub(ConfigServiceInterface::class);
        $configService->method('getBool')->willReturn($this->forKids);

        return [new PreloadedExtension([new YoutubeOptionsType($configService)], [])];
    }

    // Unanswered, the choice says what the site's setting gives
    public function testTheEmptyChoiceSaysTheSetting(): void
    {
        $this->assertSame('label.social_youtube_kids_default_yes', $this->factory->create(YoutubeOptionsType::class)->createView()[SocialPostTarget::MADE_FOR_KIDS]->vars['placeholder']->getMessage());

        $this->forKids = false;
        parent::setUp();

        $this->assertSame('label.social_youtube_kids_default_no', $this->factory->create(YoutubeOptionsType::class)->createView()[SocialPostTarget::MADE_FOR_KIDS]->vars['placeholder']->getMessage());
    }

    // The answers and what each stores
    /** @return iterable<string, array{string, ?bool}> */
    public static function answers(): iterable
    {
        yield 'yes' => ['1', true];
        yield 'no' => ['0', false];
        yield 'the site\'s setting' => ['', null];
    }

    // Each answer is stored as a boolean, and shown again as it was given
    #[DataProvider('answers')]
    public function testAnAnswerIsStoredAndShownAgain(string $submitted, ?bool $stored): void
    {
        $form = $this->factory->create(YoutubeOptionsType::class);
        $form->submit([SocialPostTarget::MADE_FOR_KIDS => $submitted]);

        $this->assertTrue($form->isSynchronized());
        $this->assertSame($stored, $form->getData()[SocialPostTarget::MADE_FOR_KIDS]);
        $this->assertSame($submitted, $this->factory->create(YoutubeOptionsType::class, $form->getData())->createView()[SocialPostTarget::MADE_FOR_KIDS]->vars['value']);
    }
}
