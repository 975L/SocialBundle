<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Tests\Mcp;

use c975L\SocialBundle\Entity\SocialMedia;
use c975L\SocialBundle\Entity\SocialPost;
use c975L\SocialBundle\Entity\SocialPostTarget;
use c975L\SocialBundle\Mcp\SocialMediaTools;
use c975L\SocialBundle\Repository\SocialPostRepository;
use c975L\SocialBundle\Service\SocialMediaFile;
use c975L\SocialBundle\Service\SocialMediaPicker;
use c975L\UiBundle\Contract\PickableMediaProviderInterface;
use c975L\UiBundle\Model\PickableMedia;
use Doctrine\ORM\EntityManagerInterface;
use Mcp\Server\Exception\ToolCallException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Contracts\Translation\TranslatorInterface;

use function Symfony\Component\Translation\t;

class SocialMediaToolsTest extends TestCase
{
    use McpToolsTestTrait;

    private string $projectDir;

    protected function setUp(): void
    {
        $this->projectDir = sys_get_temp_dir() . '/social-media-tools-' . bin2hex(random_bytes(4));
        mkdir($this->projectDir . '/public/medias', 0o755, true);
        imagewebp(imagecreatetruecolor(40, 30), $this->projectDir . '/public/medias/item-1.webp');
    }

    protected function tearDown(): void
    {
        new Filesystem()->remove($this->projectDir);
    }

    private function tools(?SocialPost $post, ?EntityManagerInterface $entityManager = null, bool $granted = true): SocialMediaTools
    {
        $repository = $this->createStub(SocialPostRepository::class);
        $repository->method('find')->willReturn($post);
        $provider = $this->createStub(PickableMediaProviderInterface::class);
        $provider->method('getPickableMediaLabel')->willReturn(t('label.media_library', [], 'ui'));
        $provider->method('findPickableMedia')->willReturn([new PickableMedia('medias/item-1.webp', 'Item 1', 'image/webp')]);
        $translator = $this->createStub(TranslatorInterface::class);
        $translator->method('trans')->willReturnArgument(0);

        return new SocialMediaTools($repository, new SocialMediaPicker([$provider], new SocialMediaFile(), $this->projectDir), $entityManager ?? $this->createStub(EntityManagerInterface::class), $this->access($granted), $translator);
    }

    private function post(): SocialPost
    {
        $post = new SocialPost(SocialPost::SOURCE_MANUAL, 'item-1', 'item-1', '', null, new \DateTimeImmutable('+1 day'));
        new SocialPostTarget($post, 'catalog', 'item-1');

        return $post;
    }

    // Each library with its medias, by path, title and type
    public function testLibraries(): void
    {
        $this->assertSame([['library' => 'label.media_library', 'medias' => [['path' => 'medias/item-1.webp', 'title' => 'Item 1', 'type' => 'image/webp']]]], $this->tools(null)->libraries());
    }

    // A file offered is copied as the draft's own JPEG and saved
    public function testAttachAddsTheOfferedFile(): void
    {
        $post = $this->post();
        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects($this->once())->method('flush');

        $result = $this->tools($post, $entityManager)->attach(1, ['/medias/item-1.webp']);

        $this->assertSame(1, $result['added']);
        $this->assertSame('image/jpeg', $result['medias'][0]['type']);
        $this->assertSame('Item 1', $result['medias'][0]['alt']);
        $this->assertCount(1, $post->getMedias());
    }

    // A path no library offers adds nothing and is refused
    public function testAttachRefusesAPathNotOffered(): void
    {
        $this->expectException(ToolCallException::class);
        $this->tools($this->post())->attach(1, ['medias/item-2.webp']);
    }

    // An approved post keeps its medias, changed on the back office alone
    public function testAttachRefusesAnApprovedPost(): void
    {
        $post = $this->post();
        $post->approve();

        $this->expectException(ToolCallException::class);
        $this->tools($post)->attach(1, ['medias/item-1.webp']);
    }

    // An account that edits no post is refused
    public function testLibrariesRefuseAnAccountWithoutAccess(): void
    {
        $this->expectException(ToolCallException::class);
        $this->tools(null, granted: false)->libraries();
    }

    // The media named is taken off, the others kept
    public function testRemoveTakesTheMediaOff(): void
    {
        $post = $this->post();
        $kept = new SocialMedia($post)->setFilename('medias/social/item-1.jpg');
        $removed = new SocialMedia($post)->setFilename('medias/social/item-2.jpg');
        new \ReflectionProperty(SocialMedia::class, 'id')->setValue($kept, 1);
        new \ReflectionProperty(SocialMedia::class, 'id')->setValue($removed, 2);
        $post->addMedia($kept)->addMedia($removed);

        $result = $this->tools($post)->remove(1, 2);

        $this->assertSame([1], array_column($result['medias'], 'id'));
    }

    // A media the post does not hold is refused
    public function testRemoveRefusesAMediaNotHeld(): void
    {
        $this->expectException(ToolCallException::class);
        $this->tools($this->post())->remove(1, 9);
    }
}
