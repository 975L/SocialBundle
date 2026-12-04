<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Tests\Form;

use c975L\SocialBundle\Entity\SocialHighlight;
use c975L\SocialBundle\Form\SocialHighlightType;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;
use Symfony\Component\Form\Test\TypeTestCase;

class SocialHighlightTypeTest extends TypeTestCase
{
    // A stub rather than TypeTestCase's own mock, which PHPUnit 13 flags as used without expectations
    protected function setUp(): void
    {
        $this->dispatcher = $this->createStub(EventDispatcherInterface::class);
        parent::setUp();
    }

    // Every field written onto the highlight, blank instructions left none
    public function testTheFieldsAreWritten(): void
    {
        $highlight = new SocialHighlight();
        $form = $this->factory->create(SocialHighlightType::class, $highlight);

        $form->submit(['title' => ' item-1 ', 'day' => '2026-12-24', 'yearly' => '1', 'instructions' => ' ']);

        $this->assertTrue($form->isSynchronized());
        $this->assertSame(['item-1', '2026-12-24', true, null], [$highlight->getTitle(), $highlight->getDay()?->format('Y-m-d'), $highlight->isYearly(), $highlight->getInstructions()]);
    }
}
