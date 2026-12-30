<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Management;

use c975L\ConfigBundle\Entity\HealthCheckResult;
use c975L\ConfigBundle\Management\HealthCheckProviderInterface;
use c975L\SocialBundle\Service\GoogleBusinessProfileSource;
use c975L\SocialBundle\Service\GoogleOAuthClient;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

// Checks the Google refresh token, which fails silently, only in health-check since it calls Google
class GoogleReviewsHealthCheckProvider implements HealthCheckProviderInterface
{
    use SkippedRowTrait;

    // Named here rather than restated wherever a row of this kind is picked out
    public const string KIND = 'social-google-reviews';

    public function __construct(
        private readonly GoogleOAuthClient $googleOAuthClient,
        private readonly GoogleBusinessProfileSource $googleBusinessProfileSource,
        private readonly UrlGeneratorInterface $urlGenerator,
    ) {
    }

    public function getKind(): string
    {
        return self::KIND;
    }

    public function runChecks(): array
    {
        // No Google app means nothing broken, though reviews being off is no reason to skip the listing posts
        if (!$this->googleOAuthClient->isConfigured()) {
            return $this->skipped(GoogleBusinessProfileSource::NAME, 'Google Business Profile', 'No Google application is declared: nothing is imported nor posted.');
        }

        return [$this->check()];
    }

    /**
     * @return array{url: string, label: string, status: HealthCheckResult::STATUS_*, summary: string, details: array<string, mixed>, editUrl: string}
     */
    private function check(): array
    {
        $row = [
            'url' => GoogleBusinessProfileSource::NAME,
            'label' => 'Google Business Profile',
            'details' => ['source' => GoogleBusinessProfileSource::NAME],
            'editUrl' => $this->urlGenerator->generate('social_google_oauth_connect'),
        ];

        // The keys are in, but the consent screen was never walked through: half a setup imports nothing, and the row is what says which half is missing
        if (!$this->googleOAuthClient->isConnected()) {
            return [
                ...$row,
                'status' => HealthCheckResult::STATUS_WARNING,
                'summary' => 'The Google keys are stored but the site was never connected: no review can be imported, no post sent to the listing.',
            ];
        }

        // Only requesting an access token tells a live refresh token from a revoked one; one from the cache is under an hour old
        try {
            $this->googleOAuthClient->getAccessToken();
        } catch (\Throwable $exception) {
            // An outage of Google's is no broken connection: a warning, the next run telling
            if (GoogleOAuthClient::isOutage($exception)) {
                return [...$row, 'status' => HealthCheckResult::STATUS_WARNING, 'summary' => 'Google does not answer, the connection is checked again on the next run: ' . $exception->getMessage()];
            }

            return [
                ...$row,
                'status' => HealthCheckResult::STATUS_ERROR,
                'summary' => 'Google refuses the stored connection, so the reviews are no longer imported nor the listing posted on: ' . $exception->getMessage(),
            ];
        }

        // Connected, but pointing at no listing: the token works and the sync still has nothing to read, the account and location ids being what names the fiche (see GoogleBusinessLocationResolver)
        if (!$this->googleBusinessProfileSource->isConfigured()) {
            return [
                ...$row,
                'status' => HealthCheckResult::STATUS_WARNING,
                'summary' => 'The Google connection works but no listing is selected, so there is nothing to import from.',
            ];
        }

        return [
            ...$row,
            'status' => HealthCheckResult::STATUS_OK,
            'summary' => 'The Google connection answers and the listing is selected.',
        ];
    }
}
