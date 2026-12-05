<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Tests\Templates;

use c975L\SocialBundle\Entity\SocialHighlight;
use c975L\SocialBundle\Entity\SocialSeries;
use c975L\SocialBundle\Entity\SocialSlot;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Forms;

// The communication plan rendered for real: each slot one line under its day with its pace, its instructions kept for the editor, a clash flagged, the series off its slots offered to be laid again, the highlights and the tone
class SocialSlotsTemplateTest extends TestCase
{
    // A slot of the week, its id given
    private function slot(int $id, string $label, int $weekday, string $time): SocialSlot
    {
        $slot = new SocialSlot()->setLabel($label)->setWeekday($weekday)->setTime($time);
        new \ReflectionProperty(SocialSlot::class, 'id')->setValue($slot, $id);

        return $slot;
    }

    public function testTheWeekShowsItsSlots(): void
    {
        $series = new SocialSeries('catalog', 1, 'days', 1, [], 'text', 'Text', [], ['bluesky']);
        new \ReflectionProperty(SocialSeries::class, 'id')->setValue($series, 4);
        $monday = $this->slot(1, 'item-1', 1, '20:30')->setSeries($series)->setInstructions('item-instructions');
        $other = $this->slot(2, 'item-2', 1, '20:30')->setSlotKey('teaser-week');
        $rank = $this->slot(3, 'item-3', 5, '09:00')->setPace(SocialSlot::MONTH_RANK)->setRank(SocialSlot::LAST);
        $date = $this->slot(4, 'item-4', 1, '18:00')->setPace(SocialSlot::MONTH_DAY)->setMonthDay(12)->setWeekday(null);
        $form = Forms::createFormFactory()->createNamedBuilder('social_slot')->add('label', TextType::class)->getForm();

        $html = TemplateTestKernel::twig()->render('@c975LSocial/management/social_slots.html.twig', [
            'form' => $form->createView(),
            'editing' => true,
            'slot' => $monday,
            'days' => [[$monday, $other], [], [], [], [$rank], [], []],
            'month_days' => [$date],
            'clashes' => [1 => [$other], 2 => [$monday]],
            'series' => [['series' => $series, 'off' => 2]],
            'token' => 'social_slots',
            'delete_url' => '/delete',
            'relay_url' => '/relay',
            'highlight' => null,
            'highlights' => [$this->highlight()],
            'tone' => 'item-tone',
            'highlight_delete_url' => '/highlight-delete',
        ]);

        $this->assertStringContainsString('<strong>20:30</strong> item-1', $html);
        $this->assertStringNotContainsString('item-instructions', $html);
        $this->assertStringContainsString('<strong>24/12</strong> item-5', $html);
        $this->assertStringContainsString('social-slot-new', $html);
        $this->assertStringContainsString('id="social-plan-editor"', $html);
        $this->assertStringContainsString('item-tone', $html);
        $this->assertStringContainsString('social-highlight-new', $html);
        $this->assertMatchesRegularExpression('{<details class="social-plan-section social-plan-highlights"[^>]*>\s*<summary>}', $html);
        $this->assertStringContainsString('social-slot-form', $html);
        $this->assertStringContainsString('label.social_slot_clash', $html);
        $this->assertStringContainsString('label.social_slot_rank_last', $html);
        $this->assertStringContainsString('label.social_slot_month_day_short', $html);
        $this->assertStringContainsString('label.social_slots_relay', $html);
        $this->assertStringContainsString('name="series" value="4"', $html);
        $this->assertStringContainsString('name="id" value="1"', $html);
    }

    // A highlight edited shows its own form and its delete button instead of the slot's
    public function testAHighlightEditedShowsItsForm(): void
    {
        $form = Forms::createFormFactory()->createNamedBuilder('social_highlight')->add('title', TextType::class)->getForm();
        $highlight = $this->highlight();

        $html = TemplateTestKernel::twig()->render('@c975LSocial/management/social_slots.html.twig', [
            'form' => $form->createView(),
            'editing' => true,
            'slot' => new SocialSlot(),
            'days' => [[], [], [], [], [], [], []],
            'month_days' => [],
            'clashes' => [],
            'series' => [],
            'token' => 'social_slots',
            'delete_url' => '/delete',
            'relay_url' => '/relay',
            'highlight' => $highlight,
            'highlights' => [$highlight],
            'tone' => '',
            'highlight_delete_url' => '/highlight-delete',
        ]);

        $this->assertStringContainsString('social-highlight-form', $html);
        $this->assertStringNotContainsString('social-slot-form', $html);
        $this->assertStringContainsString('action="/highlight-delete"', $html);
        $this->assertStringContainsString('label.social_plan_tone_none', $html);
    }

    // The plan alone, nothing asked for: no editor under the week
    public function testThePlanAloneShowsNoEditor(): void
    {
        $form = Forms::createFormFactory()->createNamedBuilder('social_slot')->add('label', TextType::class)->getForm();

        $html = TemplateTestKernel::twig()->render('@c975LSocial/management/social_slots.html.twig', [
            'form' => $form->createView(),
            'editing' => false,
            'slot' => new SocialSlot(),
            'days' => [[$this->slot(1, 'item-1', 1, '20:30')], [], [], [], [], [], []],
            'month_days' => [],
            'clashes' => [],
            'series' => [],
            'token' => 'social_slots',
            'delete_url' => '/delete',
            'relay_url' => '/relay',
            'highlight' => null,
            'highlights' => [],
            'tone' => '',
            'highlight_delete_url' => '/highlight-delete',
        ]);

        $this->assertStringContainsString('<strong>20:30</strong> item-1', $html);
        $this->assertStringNotContainsString('social-slot-form', $html);
        $this->assertStringNotContainsString('id="social-plan-editor"', $html);
    }

    // A yearly highlight, its id given
    private function highlight(): SocialHighlight
    {
        $highlight = new SocialHighlight()->setTitle('item-5')->setDay(new \DateTimeImmutable('2026-12-24'))->setYearly(true);
        new \ReflectionProperty(SocialHighlight::class, 'id')->setValue($highlight, 7);

        return $highlight;
    }
}
