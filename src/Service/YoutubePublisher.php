<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Service;

use c975L\ConfigBundle\Service\ConfigServiceInterface;
use c975L\SocialBundle\Contract\CommentCountPublisherInterface;
use c975L\SocialBundle\Contract\NetworkPublisherInterface;
use c975L\SocialBundle\Contract\PostOptionsPublisherInterface;
use c975L\SocialBundle\Entity\SocialPost;
use c975L\SocialBundle\Entity\SocialPostTarget;
use c975L\SocialBundle\Form\YoutubeOptionsType;
use c975L\SocialBundle\Model\CommentCount;
use c975L\SocialBundle\Model\MediaRules;
use c975L\SocialBundle\Model\PostMedia;
use c975L\UiBundle\Model\SocialContent;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;

// Uploads the post's video on the connected YouTube channel - a vertical one of three minutes at most becoming a Short on its own. The text's first line is the title, the rest the description; a post with no video of its own never goes out, the content's picture being no stand-in on a network of videos
class YoutubePublisher implements NetworkPublisherInterface, CommentCountPublisherInterface, PostOptionsPublisherInterface
{
    // What a video's description accepts, in bytes
    private const int MAX_LENGTH = 5000;

    // What a video's title accepts
    private const int MAX_TITLE = 100;

    /** @param array<string, mixed> $options */
    public function __construct(
        private readonly YoutubeClient $youtubeClient,
        private readonly ConfigServiceInterface $configService,
        private readonly LoggerInterface $logger = new NullLogger(),
        private readonly array $options = [],
    ) {
    }

    // The form saying whether the video is made for kids, on the post's screen
    public function getOptionsType(): string
    {
        return YoutubeOptionsType::class;
    }

    // Nothing to wait for: a post saying nothing follows the site's setting
    public function checkOptions(array $options, SocialPost $post, bool $live = false): array
    {
        return [];
    }

    // The same publisher, carrying the choice made on one post
    public function withOptions(array $options): NetworkPublisherInterface
    {
        return new self($this->youtubeClient, $this->configService, $this->logger, $options);
    }

    public function getName(): string
    {
        return 'youtube';
    }

    public function isConfigured(): bool
    {
        return $this->youtubeClient->isConnected();
    }

    public function getMaxLength(): int
    {
        return self::MAX_LENGTH;
    }

    // From developers.google.com/youtube/v3/docs/videos/insert: one video per upload, no picture; MP4 and MOV among the accepted containers, 256 GB at most, the duration beyond 15 min reserved to verified channels and not checked here
    public function getMediaRules(): MediaRules
    {
        return new MediaRules(
            maxImages: 0,
            video: true,
            mix: false,
            required: true,
            imageTypes: [],
            videoTypes: ['video/mp4', 'video/quicktime'],
            videoRequired: true,
        );
    }

    public function commentCount(string $externalId): CommentCount
    {
        return new CommentCount($this->youtubeClient->commentCount($externalId), 'https://youtu.be/' . $externalId);
    }

    // Read through YoutubeClient, each comment's address written from the video's id
    public function latestComments(string $externalId, int $limit, ?string $postUrl = null): array
    {
        return $this->youtubeClient->latestComments($externalId, $limit);
    }

    // The video's id, its public address being youtu.be/ followed by it
    public function publish(string $text, SocialContent $content, array $medias = []): string
    {
        $video = $this->video($medias);
        $uploaded = $this->youtubeClient->uploadVideo($video->path, $video->mimeType, $this->resource($text, $content));

        // The channel's own settings may keep an upload private whatever was asked: said in the log, the video being online all the same
        if ('' !== $uploaded['privacyStatus'] && 'public' !== $uploaded['privacyStatus']) {
            $this->logger->warning('YouTube kept the video {id} {privacy}: the channel\'s settings in YouTube Studio decide, the video has to be made public there.', ['id' => $uploaded['id'], 'privacy' => $uploaded['privacyStatus']]);
        }

        return $uploaded['id'];
    }

    public function preview(string $text, SocialContent $content, array $medias = []): array
    {
        return ['file' => $this->video($medias)->path, 'resource' => $this->resource($text, $content)];
    }

    // The post's one video, throwing rather than falling back on the content's picture
    /** @param list<PostMedia> $medias */
    private function video(array $medias): PostMedia
    {
        foreach ($medias as $media) {
            if ($media->isVideo()) {
                return $media;
            }
        }

        throw new \RuntimeException('YouTube takes a video only: add one to the post.');
    }

    // The "snippet" and "status" parts of the video: its title is the text's first line, the content's title when the text is empty, its description the lines after - the whole text for a single line. The "made for kids" declaration YouTube requires of every upload is the post's own choice, else the site's setting
    /** @return array<string, mixed> */
    private function resource(string $text, SocialContent $content): array
    {
        [$first, $rest] = explode("\n", trim($text), 2) + [1 => ''];
        $title = '' !== trim($first) ? trim($first) : $content->title;
        $description = '' !== trim($rest) ? trim($rest) : $text;

        return [
            'snippet' => [
                'title' => mb_substr(self::clean($title), 0, self::MAX_TITLE),
                // YouTube counts the description in bytes, cut on a character's boundary
                'description' => mb_strcut(self::clean($description), 0, self::MAX_LENGTH),
            ],
            'status' => [
                'privacyStatus' => 'public',
                'selfDeclaredMadeForKids' => $this->options[SocialPostTarget::MADE_FOR_KIDS] ?? $this->configService->getBool($this->configService->get('social-youtube-made-for-kids')),
            ],
        ];
    }

    // YouTube refuses "<" and ">" in a title or a description, the whole upload failing on them
    private static function clean(string $text): string
    {
        return str_replace(['<', '>'], ['‹', '›'], $text);
    }
}
