<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Tests\Service;

use c975L\ConfigBundle\Service\ConfigServiceInterface;
use c975L\ConfigBundle\Service\SiteUrlResolver;
use c975L\SocialBundle\Service\SocialFontProvider;
use c975L\SocialBundle\Service\SocialImageExporter;
use c975L\SocialBundle\Service\SocialStoryComposer;
use c975L\UiBundle\Model\SocialContent;
use c975L\UiBundle\Service\SvgRasterizer;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

class SocialImageExporterTest extends TestCase
{
    private const string SVG = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 50"><rect width="100" height="50" fill="#e63946"/></svg>';

    private string $projectDir;

    protected function setUp(): void
    {
        $this->projectDir = sys_get_temp_dir() . '/social-exporter-' . uniqid();
        mkdir($this->projectDir . '/public/medias', 0o775, true);
    }

    protected function tearDown(): void
    {
        new Filesystem()->remove($this->projectDir);
    }

    private function skipWithoutSvg(): void
    {
        if (!SvgRasterizer::isSupported()) {
            $this->markTestSkipped('ext-imagick with SVG support is needed to draw an SVG.');
        }
    }

    // A WebP file of the given size, the format the site's own images are stored in
    private function webp(int $width, int $height): string
    {
        $path = $this->projectDir . '/public/medias/source-' . $width . 'x' . $height . '.webp';
        imagewebp(imagecreatetruecolor($width, $height), $path);

        return $path;
    }

    private function exporter(?string $siteUrl = 'https://example.org', string $format = 'framed', ?string $background = null, ?string $font = __DIR__ . '/../Fixtures/story-font.ttf'): SocialImageExporter
    {
        $siteUrlResolver = $this->createStub(SiteUrlResolver::class);
        $siteUrlResolver->method('siteUrl')->willReturn($siteUrl);
        $configService = $this->createStub(ConfigServiceInterface::class);
        $configService->method('get')->willReturnCallback(static fn (string $key): ?string => ['social-image-format' => $format, 'theme-color-background' => $background][$key] ?? null);

        $fontProvider = $this->createStub(SocialFontProvider::class);
        $fontProvider->method('path')->willReturn($font);

        return new SocialImageExporter(new MockHttpClient(), $siteUrlResolver, $this->projectDir, $configService, new SocialStoryComposer($fontProvider, $configService), new SvgRasterizer());
    }

    /**
     * @return array{0: int, 1: int, mime: string}
     */
    private function exported(string $url): array
    {
        $size = getimagesize($this->projectDir . '/public/' . substr($url, \strlen('https://example.org/')));
        $this->assertNotFalse($size);

        return $size;
    }

    // Meta refuses WebP, so it gets a JPEG served from the site
    public function testTheImageIsCopiedAsAJpegUnderThePublicFolder(): void
    {
        $url = $this->exporter()->jpegUrl(new SocialContent('1', 'Title', 'https://example.org', imagePath: $this->webp(400, 400)));

        $this->assertStringStartsWith('https://example.org/medias/social/', (string) $url);
        $this->assertSame('image/jpeg', $this->exported((string) $url)['mime']);
    }

    // A 20:9 panorama is wider than Instagram takes: it gains bands rather than losing its sides
    public function testAPanoramaIsFramedToTheWidestAcceptedRatio(): void
    {
        $size = $this->exported((string) $this->exporter()->jpegUrl(new SocialContent('1', 'Title', 'https://example.org', imagePath: $this->webp(2000, 900)), 0.8, 1.91));

        $this->assertSame(1440, $size[0]);
        $this->assertEqualsWithDelta(1.91, $size[0] / $size[1], 0.01);
    }

    public function testAPortraitIsFramedToTheTallestAcceptedRatio(): void
    {
        $size = $this->exported((string) $this->exporter()->jpegUrl(new SocialContent('1', 'Title', 'https://example.org', imagePath: $this->webp(300, 600)), 0.8, 1.91));

        $this->assertEqualsWithDelta(0.8, $size[0] / $size[1], 0.01);
    }

    // One ratio given: a square gains bands above and below, and loses nothing
    public function testASquareIsFramedToASingleRatio(): void
    {
        $size = $this->exported((string) $this->exporter()->jpegUrl(new SocialContent('1', 'Title', 'https://example.org', imagePath: $this->webp(400, 400)), 0.8, 0.8));

        $this->assertSame([400, 500], [$size[0], $size[1]]);
    }

    // A height that would round up stays below it, Instagram taking nothing under 4:5
    public function testAFramedRatioNeverFallsUnderTheOneGiven(): void
    {
        $size = $this->exported((string) $this->exporter()->jpegUrl(new SocialContent('1', 'Title', 'https://example.org', imagePath: $this->webp(403, 403)), 0.8, 0.8));

        $this->assertSame([403, 503], [$size[0], $size[1]]);
    }

    // A width that would round down stays above it, for the same reason
    public function testAFramedPortraitNeverFallsUnderTheOneGiven(): void
    {
        $size = $this->exported((string) $this->exporter()->jpegUrl(new SocialContent('1', 'Title', 'https://example.org', imagePath: $this->webp(300, 501)), 0.8, 0.8));

        $this->assertSame([401, 501], [$size[0], $size[1]]);
    }

    // A story is 9:16 at 1080 x 1920 whatever the picture, a site's square included, the picture framed with bands
    public function testAStoryIsFramedVertically(): void
    {
        $content = new SocialContent('1', 'Title', 'https://example.org', imagePath: $this->webp(2000, 900));

        $this->assertSame([1080, 1920], \array_slice($this->exported((string) $this->exporter()->storyUrl($content)), 0, 2));
        $this->assertSame([1080, 1920], \array_slice($this->exported((string) $this->exporter(format: 'square')->storyUrl($content)), 0, 2));
    }

    // A post's new title writes a new story of the same picture, the same title finding the file already there
    public function testAStoryIsWrittenOncePerTitle(): void
    {
        $image = $this->webp(2000, 900);
        $exporter = $this->exporter();
        $first = $exporter->storyUrl(new SocialContent('1', 'Title', 'https://example.org', imagePath: $image));

        $this->assertSame($first, $exporter->storyUrl(new SocialContent('2', 'Title', 'https://example.org', imagePath: $image)));
        $this->assertNotSame($first, $exporter->storyUrl(new SocialContent('1', 'Another', 'https://example.org', imagePath: $image)));
        $this->assertSame([], glob($this->projectDir . '/public/' . SocialImageExporter::DIRECTORY . '/*.tmp'));
    }

    // The site's default image says nothing of the post: it goes out 4:5 with the title, or square on a site choosing it
    public function testTheDefaultImageCarriesTheTitle(): void
    {
        $image = $this->projectDir . '/public/og-image.webp';
        imagewebp(imagecreatetruecolor(1200, 630), $image);
        $content = new SocialContent('1', 'Title', 'https://example.org', imagePath: $image);

        $this->assertSame([1080, 1350], \array_slice($this->exported((string) $this->exporter()->jpegUrl($content, 0.8, 0.8)), 0, 2));
        $this->assertSame([1080, 1080], \array_slice($this->exported((string) $this->exporter(format: 'square')->jpegUrl($content, 0.8, 0.8)), 0, 2));
        $this->assertSame([1200, 1500], \array_slice($this->exported((string) $this->exporter()->jpegUrl(new SocialContent('1', ' ', 'https://example.org', imagePath: $image), 0.8, 0.8)), 0, 2));
    }

    // A title font Google Fonts does not have leaves the default image framed as any other, the post going out all the same
    public function testTheDefaultImageWithoutFontIsFramedPlainly(): void
    {
        $image = $this->projectDir . '/public/og-image.webp';
        imagewebp(imagecreatetruecolor(1200, 630), $image);

        $url = $this->exporter(font: null)->jpegUrl(new SocialContent('1', 'Title', 'https://example.org', imagePath: $image), 0.8, 0.8);

        $this->assertSame([1200, 1500], \array_slice($this->exported((string) $url), 0, 2));
    }

    public function testAContentWithoutImageOrSiteUrlHasNoJpeg(): void
    {
        $this->assertNull($this->exporter()->jpegUrl(new SocialContent('1', 'Title', 'https://example.org')));
        $this->assertNull($this->exporter(null)->jpegUrl(new SocialContent('1', 'Title', 'https://example.org', imagePath: $this->webp(10, 10))));
    }

    // The site's square: one 1080 x 1080 visual everywhere, the picture centred on the site's own background
    public function testASquareIsDrawnOnTheSitesBackground(): void
    {
        $content = new SocialContent('1', 'Title', 'https://example.org/1', imagePath: $this->webp(600, 849));
        $exporter = $this->exporter(format: 'square', background: '#0c1f33');

        $size = $this->exported((string) $exporter->jpegUrl($content, 0.8, 1.91));
        $bytes = (string) $exporter->bytes($content);
        $image = imagecreatefromstring($bytes);
        $this->assertNotFalse($image);

        $this->assertSame([1080, 1080], [$size[0], $size[1]]);
        $this->assertSame([1080, 1080], [imagesx($image), imagesy($image)]);
        // A band pixel, left of the portrait: the background colour, give or take the JPEG compression
        $rgb = imagecolorat($image, 5, 540);
        $this->assertEqualsWithDelta([0x0C, 0x1F, 0x33], [($rgb >> 16) & 0xFF, ($rgb >> 8) & 0xFF, $rgb & 0xFF], 6);
    }

    // Framed, the bytes a network uploads itself are the picture as it is
    public function testFramedBytesAreThePictureAsItIs(): void
    {
        $path = $this->webp(600, 849);

        $this->assertSame((string) file_get_contents($path), $this->exporter()->bytes(new SocialContent('1', 'Title', 'https://example.org/1', imagePath: $path)));
    }

    // GD has no SVG decoder: an insignia drawn as a vector goes out as a JPEG all the same
    public function testAnSvgOnDiskIsCopiedAsAJpeg(): void
    {
        $this->skipWithoutSvg();

        $path = $this->projectDir . '/public/medias/item-1.svg';
        file_put_contents($path, self::SVG);
        $url = $this->exporter()->jpegUrl(new SocialContent('1', 'Title', 'https://example.org', imagePath: $path));

        $this->assertSame('image/jpeg', $this->exported((string) $url)['mime']);
    }

    // An SVG downloaded from a page reaches the network as a PNG, drawn wide enough for any of them
    public function testADownloadedSvgIsReadAsAPng(): void
    {
        $this->skipWithoutSvg();

        $exporter = new SocialImageExporter(new MockHttpClient(new MockResponse(self::SVG)), $this->createStub(SiteUrlResolver::class), $this->projectDir, $this->createStub(ConfigServiceInterface::class), $this->createStub(SocialStoryComposer::class), new SvgRasterizer());
        $size = getimagesizefromstring((string) $exporter->read(new SocialContent('1', 'Title', 'https://example.org', imageUrl: 'https://93.184.216.34/item-1.svg')));

        $this->assertNotFalse($size);
        $this->assertSame([1080, 'image/png'], [$size[0], $size['mime']]);
    }

    // An SVG pointing outside itself is not drawn: ImageMagick would embed a local file or fetch an address in the published picture
    public function testAnSvgNamingAFileIsNotDrawn(): void
    {
        $this->skipWithoutSvg();

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="50" height="50"><image xlink:href="file:///etc/item-1.png" width="50" height="50"/></svg>';
        $path = $this->projectDir . '/public/medias/item-1.svg';
        file_put_contents($path, $svg);

        $this->assertSame($svg, $this->exporter()->read(new SocialContent('1', 'Title', 'https://example.org', imagePath: $path)));
    }

    // A binary picture carrying "<svg" in its metadata is read as it is, never handed to the SVG renderer
    public function testABinaryMentioningSvgIsReadAsItIs(): void
    {
        $bytes = "GIF89a\x01\x00\x01\x00<svg xmlns=\"http://www.w3.org/2000/svg\"/>";
        $path = $this->projectDir . '/public/medias/item-1.gif';
        file_put_contents($path, $bytes);

        $this->assertSame($bytes, $this->exporter()->read(new SocialContent('1', 'Title', 'https://example.org', imagePath: $path)));
    }
}
