<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Tests\Templates;

use c975L\UiBundle\Entity\Block;
use PHPUnit\Framework\TestCase;

// The links column of the social links' list rendered for real: one line per link, named as the real render names it, a web address alone made a link
class SocialLinksFieldTemplateTest extends TestCase
{
    // The column for a block holding $links
    private function render(array $links): string
    {
        return TemplateTestKernel::twig()->render('@c975LSocial/management/social_links_field.html.twig', [
            'entity' => ['instance' => new Block()->setData(['links' => $links])],
            'field' => null,
        ]);
    }

    public function testEachLinkIsOneLineWithItsNameAndAddress(): void
    {
        $html = $this->render([
            ['network' => 'bluesky', 'url' => 'https://bsky.app/profile/item-1'],
            ['network' => '', 'customLabel' => 'item-2', 'customIcon' => 'icons/item-2.svg', 'url' => 'https://example.org/item-2'],
            ['network' => '', 'url' => 'https://example.org/item-3'],
        ]);

        $this->assertSame(3, substr_count($html, '<li '));
        $this->assertStringContainsString('<strong>Bluesky</strong>', $html);
        $this->assertStringContainsString('src="/bundles/c975lsocial/icons/bluesky.svg"', $html);
        $this->assertStringContainsString('<strong>item-2</strong>', $html);
        $this->assertStringContainsString('src="/icons/item-2.svg"', $html);
        $this->assertStringContainsString('<strong>https://example.org/item-3</strong>', $html);
        $this->assertStringContainsString('href="https://bsky.app/profile/item-1"', $html);
    }

    // What is not a web address is shown, never linked
    public function testAnAddressNotOnTheWebIsNotLinked(): void
    {
        $html = $this->render([['network' => '', 'customLabel' => 'item-1', 'url' => 'javascript:alert(1)']]);

        $this->assertStringNotContainsString('href=', $html);
        $this->assertStringContainsString('javascript:alert(1)', $html);
    }

    // A block with no link yet says so rather than leaving the cell empty
    public function testNoLinkSaysSo(): void
    {
        $this->assertStringContainsString('label.social_links_none', $this->render([]));
    }
}
