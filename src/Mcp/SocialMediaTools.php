<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Mcp;

use c975L\ConfigBundle\Mcp\McpTool;
use c975L\SocialBundle\Entity\SocialMedia;
use c975L\SocialBundle\Entity\SocialPost;
use c975L\SocialBundle\Repository\SocialPostRepository;
use c975L\SocialBundle\Service\SocialMediaPicker;
use c975L\UiBundle\Model\PickableMedia;
use Doctrine\ORM\EntityManagerInterface;
use Mcp\Server\Exception\ToolCallException;
use Symfony\Contracts\Translation\TranslatorInterface;

// The pictures and videos of a draft, as the post's screen picks them: the site's own files the libraries offer (its media library, a gallery) listed, attached after the post's medias, or one taken off - an upload staying on the back office
class SocialMediaTools
{
    public function __construct(
        private readonly SocialPostRepository $postRepository,
        private readonly SocialMediaPicker $picker,
        private readonly EntityManagerInterface $entityManager,
        private readonly SocialMcpAccess $access,
        private readonly TranslatorInterface $translator,
    ) {
    }

    // The tools of a post's medias, under the social key of SocialMcpProvider
    /** @return iterable<McpTool> */
    public function getMcpTools(): iterable
    {
        yield new McpTool('social_media_libraries', 'Medias to attach', 'The site\'s own pictures and videos a post may take, library by library (the media library, a gallery...), the latest first, those whose title holds the search words when given.', $this->libraries(...));
        yield new McpTool('social_media_attach', 'Attach medias to a post', 'Attaches to a draft, after its own medias, files social_media_libraries offers for the same search, by their path: a picture copied as the post\'s own, a video referenced; an approved post is left to the back office.', $this->attach(...), true);
        yield new McpTool('social_media_remove', 'Take a media off a post', 'Takes one of its medias off a draft, by its id as social_get lists it; an approved post is left to the back office.', $this->remove(...), true, true);
    }

    // Each library's medias matching the search, the latest first
    /**
     * @param ?string $search words looked for in the titles
     *
     * @return list<array{library: string, medias: list<array{path: string, title: string, type: string}>}>
     */
    public function libraries(?string $search = null): array
    {
        $this->access->guard();

        return array_map(fn (array $library): array => [
            'library' => $library['label']->trans($this->translator),
            'medias' => array_map(static fn (PickableMedia $media): array => ['path' => $media->path, 'title' => $media->title, 'type' => $media->mimeType], $library['medias']),
        ], $this->picker->libraries(trim((string) $search)));
    }

    // The files picked attached after the draft's medias - a path the same search does not offer refused, as nothing would be added
    /**
     * @param int          $post   id of the post
     * @param list<string> $paths  paths of the files, as social_media_libraries gives them
     * @param ?string      $search the search social_media_libraries was given to offer them
     *
     * @return array{id: ?int, added: int, medias: list<array{id: ?int, url: ?string, type: ?string, alt: ?string, network: ?string}>}
     */
    public function attach(int $post, array $paths, ?string $search = null): array
    {
        $found = $this->draft($post);
        $added = $this->picker->attach($found, trim((string) $search), array_map(static fn (string $path): string => ltrim(trim($path), '/'), $paths));
        if (0 === $added) {
            throw new ToolCallException('None of the paths is a file social_media_libraries offers for this search.');
        }
        $this->entityManager->flush();

        return ['id' => $found->getId(), 'added' => $added, 'medias' => self::medias($found)];
    }

    // One media taken off the draft, the others kept in their order
    /**
     * @param int $post  id of the post
     * @param int $media id of the media, as social_get lists it
     *
     * @return array{id: ?int, medias: list<array{id: ?int, url: ?string, type: ?string, alt: ?string, network: ?string}>}
     */
    public function remove(int $post, int $media): array
    {
        $found = $this->draft($post);
        $removed = $found->getMedias()->findFirst(static fn (int $key, SocialMedia $item): bool => $media === $item->getId());
        if (null === $removed) {
            throw new ToolCallException(sprintf('The post %d has no media %d.', $post, $media));
        }
        $found->removeMedia($removed);
        $this->entityManager->flush();

        return ['id' => $found->getId(), 'medias' => self::medias($found)];
    }

    // A post's medias in their order, as social_get lists them
    /** @return list<array{id: ?int, url: ?string, type: ?string, alt: ?string, network: ?string}> */
    public static function medias(SocialPost $post): array
    {
        return array_values(array_map(static fn (SocialMedia $media): array => [
            'id' => $media->getId(),
            'url' => $media->getPublicPath(),
            'type' => $media->getMimeType(),
            'alt' => $media->getAlt(),
            'network' => $media->getNetwork(),
        ], $post->getMedias()->toArray()));
    }

    // A draft by its id, gone out nowhere - an approved post left to the back office
    private function draft(int $id): SocialPost
    {
        $this->access->guard();
        $post = $this->postRepository->find($id);
        if (!$post instanceof SocialPost) {
            throw new ToolCallException(sprintf('No post %d.', $id));
        }
        if ('draft' !== $post->getState() || $post->hasGoneOut()) {
            throw new ToolCallException(sprintf('The post %d is no draft: its medias change on the back office.', $id));
        }

        return $post;
    }
}
