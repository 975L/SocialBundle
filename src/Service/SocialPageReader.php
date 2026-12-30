<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Service;

use c975L\ConfigBundle\Service\HtmlDocument;
use c975L\UiBundle\Model\SocialContent;
use Symfony\Contracts\HttpClient\HttpClientInterface;

// Makes a content from any page's Open Graph tags, for pages no bundle provides as a source
class SocialPageReader
{
    public function __construct(
        private readonly HttpClientInterface $httpClient,
    ) {
    }

    // Throws on unusable address, no response or no title; page url and image used only if acceptable
    public function read(string $url): SocialContent
    {
        if (!PublicWeb::isAddress($url)) {
            throw new \RuntimeException(sprintf('The address %s cannot be the link of a post.', $url));
        }

        $response = PublicWeb::get($this->httpClient, $url);
        if (200 !== $response->getStatusCode()) {
            throw new \RuntimeException(sprintf('The page %s answered %d.', $url, $response->getStatusCode()));
        }

        $tags = $this->tags($response->getContent());
        if ('' === $tags['title']) {
            throw new \RuntimeException(sprintf('The page %s carries no title.', $url));
        }

        $ownUrl = $tags['og:url'] ?? '';
        $image = $tags['og:image'] ?? '';

        return new SocialContent(
            sourceId: sha1($url),
            title: $tags['title'],
            url: PublicWeb::isAddress($ownUrl) ? $ownUrl : $url,
            imageUrl: PublicWeb::isAddress($image) ? $image : null,
            imageAlt: $tags['og:image:alt'] ?? null,
            variables: array_filter(['description' => $tags['og:description'] ?? $tags['description'] ?? '']),
        );
    }

    // The page's meta tags by name, its <title> standing as "title" when it has no og:title
    /** @return array<string, string> */
    private function tags(string $html): array
    {
        $xpath = HtmlDocument::xpath($html);
        $tags = [];
        foreach (HtmlDocument::elements($xpath, '//meta[@content][@property or @name]') as $meta) {
            $tags[strtolower($meta->getAttribute('property') ?: $meta->getAttribute('name'))] ??= trim($meta->getAttribute('content'));
        }
        $tags['title'] = $tags['og:title'] ?? trim((string) $xpath->query('//title')->item(0)?->textContent);

        return $tags;
    }
}
