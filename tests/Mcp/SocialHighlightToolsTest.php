<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Tests\Mcp;

use c975L\SocialBundle\Entity\SocialHighlight;
use c975L\SocialBundle\Mcp\SocialHighlightTools;
use c975L\SocialBundle\Repository\SocialHighlightRepository;
use Doctrine\ORM\EntityManagerInterface;
use Mcp\Server\Exception\ToolCallException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class SocialHighlightToolsTest extends TestCase
{
    use McpToolsTestTrait;

    // The highlights read as the repository orders them
    public function testList(): void
    {
        $repository = $this->createStub(SocialHighlightRepository::class);
        $repository->method('findOrdered')->willReturn([new SocialHighlight()->setTitle('item-1')->setDay(new \DateTimeImmutable('2026-12-24'))->setYearly(true)->setInstructions('item-2')]);

        $this->assertSame([['id' => null, 'title' => 'item-1', 'day' => '2026-12-24', 'yearly' => true, 'instructions' => 'item-2']], $this->tools($repository)->list());
    }

    // A highlight added with every field as given
    public function testSaveAddsAHighlight(): void
    {
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects($this->once())->method('persist')->with($this->isInstanceOf(SocialHighlight::class));
        $entityManager->expects($this->once())->method('flush');

        $saved = $this->tools(entityManager: $entityManager)->save('item-1', '2027-02-14', true, 'item-2');

        $this->assertSame(['item-1', '2027-02-14', true, 'item-2'], [$saved['title'], $saved['day'], $saved['yearly'], $saved['instructions']]);
    }

    // A day written otherwise is refused before anything is written
    public function testSaveRefusesABadDay(): void
    {
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects($this->never())->method('flush');

        $this->expectException(ToolCallException::class);
        $this->tools(entityManager: $entityManager)->save('item-1', '14/02/2027');
    }

    // A rewrite the constraints refuse is named and taken back off the managed highlight
    public function testARefusedRewriteIsTakenBack(): void
    {
        $repository = $this->createStub(SocialHighlightRepository::class);
        $repository->method('find')->willReturn(new SocialHighlight());

        $this->expectExceptionMessageIsOrContains('title: This value should not be blank.');
        $this->tools($repository, $this->refreshingEntityManager(), $this->validator('This value should not be blank.', 'title'))->save('', '2027-02-14', highlight: 3);
    }

    // A highlight taken off, an unknown one refused
    public function testDelete(): void
    {
        $repository = $this->createStub(SocialHighlightRepository::class);
        $repository->method('find')->willReturnCallback(static fn (int $id): ?SocialHighlight => 3 === $id ? new SocialHighlight() : null);
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects($this->once())->method('remove');
        $tools = $this->tools($repository, $entityManager);

        $this->assertSame(['deleted' => 3], $tools->delete(3));
        $this->expectException(ToolCallException::class);
        $tools->delete(9);
    }

    // An account that is no editor reads nothing
    public function testAnAccountNoEditorIsRefused(): void
    {
        $this->expectException(ToolCallException::class);
        $this->tools(granted: false)->list();
    }

    // The tools on stubs, the account an editor unless said otherwise
    private function tools(?SocialHighlightRepository $repository = null, ?EntityManagerInterface $entityManager = null, ?ValidatorInterface $validator = null, bool $granted = true): SocialHighlightTools
    {
        return new SocialHighlightTools($repository ?? $this->createStub(SocialHighlightRepository::class), $entityManager ?? $this->createStub(EntityManagerInterface::class), $validator ?? $this->validator(), $this->access($granted));
    }
}
