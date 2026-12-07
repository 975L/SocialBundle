<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Controller\Management;

use c975L\ConfigBundle\Service\ConfigServiceInterface;
use c975L\SocialBundle\Controller\SocialCalendarFeedController;
use c975L\SocialBundle\Entity\SocialMedia;
use c975L\SocialBundle\Entity\SocialPost;
use c975L\SocialBundle\Entity\SocialPostTarget;
use c975L\SocialBundle\Entity\SocialSeries;
use c975L\SocialBundle\Repository\SocialPostRepository;
use c975L\SocialBundle\Repository\SocialSeriesRepository;
use c975L\SocialBundle\Service\ConfigValueWriter;
use c975L\SocialBundle\Service\SocialCalendarFeed;
use c975L\SocialBundle\Service\SocialMediaChecker;
use c975L\SocialBundle\Service\SocialMediaPicker;
use c975L\SocialBundle\Service\SocialPlanner;
use c975L\SocialBundle\Service\SocialPostApprover;
use c975L\SocialBundle\Service\SocialPostDuplicator;
use c975L\SocialBundle\Service\SocialPublisher;
use c975L\SocialBundle\Service\SocialSeriesDeleter;
use c975L\SocialBundle\Service\SocialSharedCalendar;
use Doctrine\ORM\EntityManagerInterface;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminRoute;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGeneratorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;
use Symfony\Component\Translation\TranslatableMessage;
use Symfony\Contracts\Translation\TranslatorInterface;

// The week - or the day, or the month - of publications: what went out, and every post still to go out at its planned moment, a draft as well as an approved one. A post is dragged onto another moment to plan it there, its approval untouched; a click opens it, where its whole series may be approved too; a double click on a coming moment writes a new one there
class SocialCalendarController extends AbstractController
{
    // The dashboard prefixes the AdminRoute name with its own route name (see SocialConnectionsController::ROUTE)
    public const string ROUTE = 'management_social_calendar';

    // Carried by the post's screens opened from here, the view they were opened from, to which they come back once saved (see SocialPostCrudController::getRedirectResponseAfterSave())
    public const string FROM = 'calendar';

    private const string MOVE_ROUTE = 'management_social_calendar_move';

    private const string PANEL_ROUTE = 'management_social_calendar_post';

    private const string MEDIAS_ROUTE = 'management_social_calendar_medias';

    private const string TEXTS_ROUTE = 'management_social_calendar_texts';

    private const string UPLOAD_ROUTE = 'management_social_calendar_upload';

    private const string NETWORKS_ROUTE = 'management_social_calendar_networks';

    private const string DUPLICATE_ROUTE = 'management_social_calendar_duplicate';

    private const string DELETE_ROUTE = 'management_social_calendar_delete';

    private const string RETRY_ROUTE = 'management_social_calendar_retry';

    private const string FEED_TOKEN_ROUTE = 'management_social_calendar_feed_token';

    public const string SERIES_ROUTE = 'management_social_calendar_series';

    private const string SERIES_DELETE_ROUTE = 'management_social_calendar_series_delete';

    public const string DRAFTS_ROUTE = 'management_social_calendar_drafts';

    private const string DRAFTS_APPROVE_ROUTE = 'management_social_calendar_drafts_approve';

    // A drag plans a post that goes out under the site's name: checked against a token, like "Publish"
    private const string CSRF_TOKEN = 'social_calendar';

    // The panel's two other gestures, sent through the same move as a drag
    private const string TO_APPROVE = 'approve';

    private const string TO_UNAPPROVE = 'unapprove';

    // Every coming draft of the post's series approved at once
    private const string TO_APPROVE_SERIES = 'approve-series';

    // The drafts checked on the series' page approved together
    private const string TO_APPROVE_PICKED = 'approve-picked';

    // The three views: a week of tall days, opened first, a single day the same way, or a month of short ones
    public const string WEEK = 'week';

    public const string DAY = 'day';

    public const string MONTH = 'month';

    public const array VIEWS = [self::WEEK, self::DAY, self::MONTH];

    // The series' page, which a post's screens opened from it come back to as well
    public const string SERIES = 'series';

    // The drafts' page, every series mixed, which a post's screens opened from it come back to as well
    public const string DRAFTS = 'drafts';

    // The pages laying the coming posts side by side, whose panel answers come back to them
    private const array REVIEWS = [self::SERIES, self::DRAFTS];

    // How many quarters of an hour a card covers on the grid (a quarter being 1.25rem, a card 38px)
    private const int CARD_HEIGHT = 2;

    // The hours the week's grid shows when the site sets none
    private const int HOUR_START = 6;

    private const int HOUR_END = 23;

    public function __construct(
        private readonly ConfigServiceInterface $configService,
        private readonly SocialPlanner $planner,
        private readonly SocialPublisher $publisher,
        private readonly SocialPostRepository $postRepository,
        private readonly EntityManagerInterface $entityManager,
        private readonly AdminUrlGeneratorInterface $adminUrlGenerator,
        private readonly SocialMediaChecker $mediaChecker,
        private readonly TranslatorInterface $translator,
        private readonly SocialMediaPicker $mediaPicker,
        private readonly SocialPostApprover $approver,
        private readonly SocialPostDuplicator $duplicator,
        private readonly SocialSeriesRepository $seriesRepository,
        private readonly SocialSharedCalendar $sharedCalendar,
        private readonly SocialSeriesDeleter $seriesDeleter,
        private readonly CsrfTokenManagerInterface $csrfTokenManager,
    ) {
    }

    #[AdminRoute(path: '/social-calendar', name: 'social_calendar')]
    public function index(Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->configService->get('site-role-editor'));

        $locale = $request->getLocale();
        $date = $this->date($request->query->getString('date'));
        $view = $this->view($request);
        $month = self::MONTH === $view;
        if ($month) {
            // Whole weeks, Monday first, so the grid has no hole at either end
            $anchor = $date->modify('first day of this month');
            $start = $this->monday($anchor);
            $end = $this->monday($anchor->modify('first day of next month')->modify('+6 days'));
            $title = $this->format($anchor, 'LLLL y', $locale);
            [$previous, $next] = [$anchor->modify('-1 month'), $anchor->modify('+1 month')];
        } elseif (self::DAY === $view) {
            $anchor = $start = $date;
            $end = $start->modify('+1 day');
            $title = $this->format($start, 'EEEE d MMMM y', $locale);
            [$previous, $next] = [$start->modify('-1 day'), $end];
        } else {
            $anchor = $start = $this->monday($date);
            $end = $start->modify('+7 days');
            $title = $this->format($start, 'd MMM', $locale) . ' - ' . $this->format($end->modify('-1 day'), 'd MMM y', $locale);
            [$previous, $next] = [$start->modify('-7 days'), $end];
        }

        $connected = $this->publisher->getConnectedNetworkNames();
        $today = new \DateTimeImmutable('today');

        return $this->render('@c975LSocial/management/social_calendar.html.twig', [
            'view' => $view,
            'title' => $title,
            // Kept when switching between the three views
            'date' => $anchor->format('Y-m-d'),
            // The day the "Day" view opens on: today when it is shown, the period's first day otherwise
            'day_date' => ($today >= $start && $today < $end ? $today : $anchor)->format('Y-m-d'),
            'weekdays' => array_map(fn (int $day): string => $this->format($start->modify('+' . $day . ' days'), 'EEE', $locale), range(0, 6)),
            'weeks' => array_chunk($this->days($start, $end, $month ? $anchor : null, $view), 7),
            'hours' => $month ? [] : $this->hours(),
            'networks' => array_map(static fn (string $network): array => ['name' => $network, 'connected' => \in_array($network, $connected, true)], $this->publisher->getNetworkNames()),
            'connected' => $connected,
            'previous' => $previous->format('Y-m-d'),
            'next' => $next->format('Y-m-d'),
            // The post whose panel opens with the page, a copy just made
            'open_id' => $request->query->getInt('post'),
            // A double click on a coming moment writes a post there, the screen of a new post opening on it
            'new_url' => $this->adminUrlGenerator->unsetAll()->setController(SocialPostCrudController::class)->setAction(Action::NEW)->set(self::FROM, $view)->generateUrl(),
            'series_url' => $this->adminUrlGenerator->unsetAll()->setController(SocialPostCrudController::class)->setAction('generateSeries')->generateUrl(),
            // A draft prepared from any page's address, the list's action brought here with the list out of the sidebar
            'prepare_url' => $this->adminUrlGenerator->unsetAll()->setController(SocialPostCrudController::class)->setAction('prepareUrlPost')->generateUrl(),
            'connections_route' => SocialConnectionsController::ROUTE,
            'token' => self::CSRF_TOKEN,
            'feed_url' => $this->feedUrl(),
            'feed_token_url' => $this->generateUrl(self::FEED_TOKEN_ROUTE),
            // The other sites whose feed could not be read this time (see SocialSharedCalendar)
            'shared_errors' => $this->sharedCalendar->getErrors(),
        ] + $this->panelUrls(['view' => $view]));
    }

    // The addresses the social-calendar controller is handed (see _social_calendar_values.html.twig): the move, and the panel's own, carrying $query - the view, which the post's screens it links to come back to
    /**
     * @param array<string, string> $query
     *
     * @return array<string, string>
     */
    private function panelUrls(array $query): array
    {
        return [
            'move_url' => $this->generateUrl(self::MOVE_ROUTE),
            'panel_url' => $this->generateUrl(self::PANEL_ROUTE, $query),
            'medias_url' => $this->generateUrl(self::MEDIAS_ROUTE, $query),
            'upload_url' => $this->generateUrl(self::UPLOAD_ROUTE, $query),
            'texts_url' => $this->generateUrl(self::TEXTS_ROUTE, $query),
            'networks_url' => $this->generateUrl(self::NETWORKS_ROUTE, $query),
            'duplicate_url' => $this->generateUrl(self::DUPLICATE_ROUTE, $query),
            'delete_url' => $this->generateUrl(self::DELETE_ROUTE),
            'retry_url' => $this->generateUrl(self::RETRY_ROUTE, $query),
        ];
    }

    // Creates the feed's secret address, or replaces it - the former one then answering nothing, for whoever it was given to
    #[AdminRoute(path: '/social-calendar/feed', name: 'social_calendar_feed_token', options: ['methods' => ['POST']])]
    public function feedToken(Request $request, ConfigValueWriter $configWriter): Response
    {
        $this->denyAccessUnlessGranted($this->configService->get('site-role-editor'));

        if ($this->isCsrfTokenValid(self::CSRF_TOKEN, $request->request->getString('token'))) {
            $configWriter->write([SocialCalendarFeed::TOKEN => bin2hex(random_bytes(32))]);
            $this->addFlash('success', new TranslatableMessage('flash.social_calendar_feed_created', [], 'social'));
        }

        return $this->redirectToRoute(self::ROUTE);
    }

    // The feed's address to subscribe to, null until it is created
    private function feedUrl(): ?string
    {
        $token = (string) $this->configService->get(SocialCalendarFeed::TOKEN);

        return '' === $token ? null : $this->generateUrl(SocialCalendarFeedController::ROUTE, ['token' => $token], UrlGeneratorInterface::ABSOLUTE_URL);
    }

    // A series' coming posts side by side, to be read and approved one by one: each picture or video opened at its size, its networks ticked or unticked, its approval given or taken back - through the panel's own move and networks, the page reloaded after each. The other series still running are a click away, the ended ones listed apart
    #[AdminRoute(path: '/social-calendar/series', name: 'social_calendar_series')]
    public function series(Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->configService->get('site-role-editor'));

        // The calendar's "Series" button names no series: the one still running that ends first opens, else the one ended last, the calendar when there is none - an id named but unknown staying a 404
        $now = new \DateTimeImmutable();
        $all = $this->seriesRepository->findWithLastPlannedAt();
        $running = array_values(array_filter($all, static fn (array $row): bool => $row['lastPlannedAt'] >= $now));
        $ended = array_reverse(array_values(array_filter($all, static fn (array $row): bool => $row['lastPlannedAt'] < $now)));
        $named = $request->query->has('id');
        $series = $named ? $this->seriesRepository->find($request->query->getInt('id')) : ($running[0]['series'] ?? $ended[0]['series'] ?? null);
        if (!$named && null === $series) {
            $this->addFlash('info', new TranslatableMessage('flash.social_series_none', [], 'social'));

            return $this->redirectToRoute(self::ROUTE);
        }
        if (!$series instanceof SocialSeries) {
            throw $this->createNotFoundException();
        }

        $cards = array_map(fn (SocialPost $post): array => $this->reviewCard($post, self::SERIES), $this->postRepository->findComingBySeries($series, $now));
        $states = array_count_values(array_column($cards, 'state'));

        // Its last moment read from the list above; its last post, coming or gone, is the one "Prolong" is asked from (see SocialPostCrudController::prolongSeries())
        $lastPlannedAt = array_values(array_filter($all, static fn (array $row): bool => $row['series'] === $series))[0]['lastPlannedAt'] ?? null;
        $last = $this->postRepository->findOneBy(['series' => $series], ['plannedAt' => 'DESC']);
        $connected = $this->publisher->getConnectedNetworkNames();

        // The calendar's panel, a card's picture or title opening it, its links coming back here
        return $this->render('@c975LSocial/management/social_calendar_series.html.twig', [
            'series' => $series,
            'posts' => $cards,
            'approved' => $states['approved'] ?? 0,
            'to_approve' => \count($cards) - ($states['approved'] ?? 0),
            'last' => $lastPlannedAt,
            'others' => array_values(array_filter($all, static fn (array $row): bool => $row['lastPlannedAt'] >= $now || $row['series'] === $series)),
            // The series ended, the last one first, to be read again, prolonged or deleted - the one shown left out, already among the others
            'ended' => array_values(array_filter($ended, static fn (array $row): bool => $row['series'] !== $series)),
            'connected' => $connected,
            'offered_networks' => $this->offeredNetworks($connected),
            // A copy just made or the draft to approve next, its panel opening with the page
            'open_id' => $request->query->getInt('post'),
            // The drafts a review set aside (?aside=12,15), left unchecked so that "Approve the selection" leaves them drafts
            'aside' => array_values(array_filter(array_map(intval(...), explode(',', $request->query->getString('aside'))))),
            'token' => self::CSRF_TOKEN,
            'prolong_url' => null === $last ? null : $this->postUrl($last, 'prolongSeries', self::SERIES),
            'delete_series_url' => $this->generateUrl(self::SERIES_DELETE_ROUTE, ['id' => $series->getId()]),
        ] + $this->panelUrls(['view' => self::SERIES]));
    }

    // What a post shows on the pages laying the coming posts side by side, on top of its calendar's card, its screen coming back to $view
    /** @return array<string, mixed> */
    private function reviewCard(SocialPost $post, string $view): array
    {
        return $this->card($post, $view) + [
            // The video played at its size, a picture of the post being UiBundle's lightbox
            'video_url' => $post->getVideoUrl(),
            // The account reposted by every network, shown in place of the missing picture
            'repost' => $post->getRepostedAccount(),
            // The text read on the card, a few lines of it: the post's own, else its first network's, else its title
            'excerpt' => $post->getText() ?? ($post->getTargets()->first() ?: null)?->getText() ?: $post->getTitle(),
            // Every network the post goes to, pending or not, the toggles ticking them
            'ticked' => $post->getNetworks(),
            'editable' => !$post->hasGoneOut(),
        ];
    }

    // Every post still to go out until the end of the day asked for - the 5th of next month when none is -, whatever its series or none, side by side and grouped by day, to be read and approved in one go: the drafts first of all, the approved ones shown too. The calendar's panel, a card's networks and its approval work as on a series' page
    #[AdminRoute(path: '/social-calendar/drafts', name: 'social_calendar_drafts')]
    public function drafts(Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->configService->get('site-role-editor'));

        $until = $this->until($request);
        $locale = $request->getLocale();
        $cards = array_map(fn (SocialPost $post): array => $this->reviewCard($post, self::DRAFTS) + [
            // The day heading the cards it starts, and the series the post comes from, none for a post off series
            'day' => $this->format($post->getPlannedAt(), 'EEEE d MMMM', $locale),
            'series' => $post->getSeries()?->getTitle(),
        ], $this->comingUntil($until));
        $states = array_count_values(array_column($cards, 'state'));
        $connected = $this->publisher->getConnectedNetworkNames();
        $query = ['view' => self::DRAFTS, 'until' => $until->format('Y-m-d')];

        return $this->render('@c975LSocial/management/social_calendar_drafts.html.twig', [
            'posts' => $cards,
            'approved' => $states['approved'] ?? 0,
            'to_approve' => \count($cards) - ($states['approved'] ?? 0),
            'from' => new \DateTimeImmutable(),
            'until' => $until,
            'connected' => $connected,
            'offered_networks' => $this->offeredNetworks($connected),
            'open_id' => $request->query->getInt('post'),
            'token' => self::CSRF_TOKEN,
            // "Approve all" and "Approve the selection", bound to the period shown
            'approve_url' => $this->generateUrl(self::DRAFTS_APPROVE_ROUTE, ['until' => $query['until']]),
        ] + $this->panelUrls($query));
    }

    // The drafts of the period approved, every series mixed: all of them, or those checked among them - an id no longer one (approved meanwhile, gone by, out of the period) said rather than dropped, a selection never empty
    #[AdminRoute(path: '/social-calendar/drafts/approve', name: 'social_calendar_drafts_approve', options: ['methods' => ['POST']])]
    public function approveListed(Request $request): Response
    {
        $refused = $this->refusedPost($request);
        if ($refused instanceof Response) {
            return $refused;
        }

        $drafts = array_values(array_filter($this->comingUntil($this->until($request)), static fn (SocialPost $post): bool => 'draft' === $post->getState()));
        if ($request->request->getBoolean('all')) {
            return $this->approveDrafts($drafts);
        }

        $ids = array_map(intval(...), $request->request->all('posts'));
        if ([] === $ids) {
            return new Response(null, Response::HTTP_BAD_REQUEST);
        }
        $picked = array_values(array_filter($drafts, static fn (SocialPost $draft): bool => \in_array($draft->getId(), $ids, true)));

        return $this->approveDrafts($picked, \count(array_unique($ids)) - \count($picked));
    }

    // The posts still to go out from now until the end of the day given, a post gone out everywhere left out
    /** @return list<SocialPost> */
    private function comingUntil(\DateTimeImmutable $until): array
    {
        return array_values(array_filter($this->postRepository->findComingBefore(new \DateTimeImmutable(), $until->modify('+1 day')), static fn (SocialPost $post): bool => !$post->isPublished()));
    }

    // The last day the drafts' page lists, the 5th of next month for anything else than a day
    private function until(Request $request): \DateTimeImmutable
    {
        $until = $request->query->getString('until');
        $day = 1 === preg_match('/^\d{4}-\d{2}-\d{2}$/', $until) ? \DateTimeImmutable::createFromFormat('!Y-m-d', $until) : false;

        return false === $day ? new \DateTimeImmutable('first day of next month midnight')->modify('+4 days') : $day;
    }

    // A series deleted once confirmed: its posts not gone out cancelled, those gone out kept outside any series - the confirmation counting both first
    #[AdminRoute(path: '/social-calendar/series/delete', name: 'social_calendar_series_delete')]
    public function deleteSeries(Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->configService->get('site-role-editor'));

        $series = $this->seriesRepository->find($request->query->getInt('id'));
        if (!$series instanceof SocialSeries) {
            throw $this->createNotFoundException();
        }

        if ($request->isMethod('POST') && $this->isCsrfTokenValid(self::CSRF_TOKEN, $request->request->getString('token'))) {
            return $this->seriesDeleted($series);
        }

        return $this->render('@c975LSocial/management/social_series_delete.html.twig', [
            'series' => $series,
            'counts' => $this->seriesDeleter->count($series),
            'token' => self::CSRF_TOKEN,
            'back_url' => $this->generateUrl(self::SERIES_ROUTE, ['id' => $series->getId()]),
        ]);
    }

    // The calendar once the series is deleted, saying what went and what stayed - its page again when one of its posts is being sent, the series and its posts still there kept for another try
    private function seriesDeleted(SocialSeries $series): Response
    {
        $id = $series->getId();
        // Escaped: EasyAdmin renders its flashes raw, and the title may come from an imported file
        $title = htmlspecialchars($series->getTitle());
        $counts = $this->seriesDeleter->delete($series);
        if (null === $counts) {
            $this->addFlash('warning', new TranslatableMessage('flash.social_series_delete_sending', [], 'social'));

            return $this->redirectToRoute(self::SERIES_ROUTE, ['id' => $id]);
        }

        $this->addFlash('success', new TranslatableMessage('flash.social_series_deleted', ['%title%' => $title, '%cancelled%' => $counts['cancelled'], '%kept%' => $counts['kept']], 'social'));

        return $this->redirectToRoute(self::ROUTE);
    }

    // The panel a card opens beside the calendar: when the post goes out, the moment to set it to, its approval, its medias, its texts - the screen of the post a link away, where they are corrected and rephrased
    #[AdminRoute(path: '/social-calendar/post', name: 'social_calendar_post')]
    public function panel(Request $request): Response
    {
        $this->denyAccessUnlessGranted($this->configService->get('site-role-editor'));

        $post = $this->postRepository->find($request->query->getInt('id'));
        if (!$post instanceof SocialPost) {
            return new Response(null, Response::HTTP_NOT_FOUND);
        }

        return $this->renderPanel($post, $this->panelView($request));
    }

    // The panel's medias put in the order given, kept for the network chosen, one of them taken off the post first when asked - its file going with it, and the content it was picked from freed. Answers the panel as it now reads, with what a network would refuse in them; a post gone out on a network keeps what it went out with
    #[AdminRoute(path: '/social-calendar/medias', name: 'social_calendar_medias', options: ['methods' => ['POST']])]
    public function medias(Request $request): Response
    {
        $post = $this->postedPost($request, true);
        if ($post instanceof Response) {
            return $post;
        }

        $this->keepForNetworks($post, $request->request->all('networks'));
        $remove = (int) $request->request->get('remove');
        $order = array_flip(array_map(intval(...), $request->request->all('medias')));
        $kept = [];
        foreach ($post->getMedias()->toArray() as $media) {
            if ($remove === $media->getId()) {
                $post->removeMedia($media);
            } else {
                $kept[] = $media;
            }
        }

        // A media the panel did not name - added since it was read - goes after the others, in the order it had
        usort($kept, static fn (SocialMedia $a, SocialMedia $b): int => [$order[$a->getId()] ?? \PHP_INT_MAX, $a->getPosition()] <=> [$order[$b->getId()] ?? \PHP_INT_MAX, $b->getPosition()]);
        foreach ($kept as $position => $media) {
            $media->setPosition($position);
        }
        $post->sortMedias();
        $this->entityManager->flush();

        return $this->renderPanel($post, $this->panelView($request), problems: $this->mediaChecker->check($post));
    }

    // Each media named kept for the network given, or for every network when none is - a network the post does not go to ignored, unless the media already had it
    /** @param array<mixed, mixed> $networks */
    private function keepForNetworks(SocialPost $post, array $networks): void
    {
        foreach ($post->getMedias() as $media) {
            $network = $networks[(int) $media->getId()] ?? null;
            if (\is_string($network) && ('' === $network || $network === $media->getNetwork() || \in_array($network, $post->getNetworks(), true))) {
                $media->setNetwork($network);
            }
        }
    }

    // The pictures and videos dropped on the panel, or picked from its zone, added after the post's medias as files of its own - Vich storing each one as the post's screen does (see SocialMediaUploadListener). A file of another type, or one the server did not receive whole, refuses the whole drop, said in the answer; a post gone out on a network keeps what it went out with
    #[AdminRoute(path: '/social-calendar/upload', name: 'social_calendar_upload', options: ['methods' => ['POST']])]
    public function upload(Request $request): Response
    {
        $post = $this->postedPost($request, true);
        if ($post instanceof Response) {
            return $post;
        }

        $files = array_filter($request->files->all('files'), static fn (mixed $file): bool => $file instanceof UploadedFile);
        if ([] === $files) {
            return new Response(null, Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        // Every file checked before any is kept, the drop going in whole or not at all
        foreach ($files as $file) {
            if (!$file->isValid() || !\in_array($file->getMimeType(), SocialMedia::ACCEPTED_TYPES, true)) {
                return new Response($this->translator->trans('label.social_calendar_upload_refused', ['%name%' => $file->getClientOriginalName()], 'social'), Response::HTTP_UNPROCESSABLE_ENTITY);
            }
        }

        $position = $post->getMedias()->count();
        foreach ($files as $file) {
            $post->addMedia(new SocialMedia($post)->setFile($file)->setPosition($position++));
        }
        $this->entityManager->flush();

        return $this->renderPanel($post, $this->panelView($request), problems: $this->mediaChecker->check($post));
    }

    // The panel's texts saved, each network's own - one gone out on its network keeping what it went out with. An empty text, or one longer than its network takes, refuses the whole save, said in the answer
    #[AdminRoute(path: '/social-calendar/texts', name: 'social_calendar_texts', options: ['methods' => ['POST']])]
    public function texts(Request $request): Response
    {
        $post = $this->postedPost($request);
        if ($post instanceof Response) {
            return $post;
        }

        // Every text checked before any is set, so a refusal saves none
        $texts = $request->request->all('texts');
        $changed = [];
        $problems = [];
        foreach ($post->getTargets() as $target) {
            // A text not sent, or not sent as one, is left as it is
            if (!$target->isPending() || !\is_string($texts[(int) $target->getId()] ?? null)) {
                continue;
            }

            $text = trim($texts[(int) $target->getId()]);
            $maxLength = $this->publisher->getMaxLength($target->getNetwork());
            if ('' === $text || (null !== $maxLength && mb_strlen($text) > $maxLength)) {
                $problems[] = $this->problemText($target->getNetwork(), $this->translator->trans('' === $text ? 'label.social_calendar_text_empty' : 'label.social_post_text_help', ['%max%' => $maxLength], 'social'));
            }
            $changed[] = [$target, $text];
        }

        if ([] !== $problems) {
            return new Response(implode("\n", $problems), Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        foreach ($changed as [$target, $text]) {
            $target->setText($text);
        }
        $this->entityManager->flush();

        return $this->renderPanel($post, $this->panelView($request), true);
    }

    // The networks ticked in the panel, among the connected ones, written the way the post's screen writes them: a network unticked drops its text, one ticked gets its text written - a network not connected left as it was, the panel not offering it. A post gone out anywhere keeps its networks
    #[AdminRoute(path: '/social-calendar/networks', name: 'social_calendar_networks', options: ['methods' => ['POST']])]
    public function networks(Request $request): Response
    {
        $post = $this->postedPost($request, true);
        if ($post instanceof Response) {
            return $post;
        }

        $connected = $this->publisher->getConnectedNetworkNames();
        $ticked = array_intersect(array_filter($request->request->all('networks'), \is_string(...)), $connected);
        $post->setNetworks(array_values(array_unique([...$ticked, ...array_diff($post->getNetworks(), $connected)])));
        $this->publisher->addTargets($post, $post->takeAddedNetworks());
        $this->entityManager->flush();

        // The series' page reloads itself, the panel unread
        if ($request->request->getBoolean('bare')) {
            return new Response(null, Response::HTTP_NO_CONTENT);
        }

        return $this->renderPanel($post, $this->panelView($request), problems: $this->mediaChecker->check($post));
    }

    // The post written again the day after, a draft on the networks still connected, its medias its own - answered by the address its panel opens at: the series' page it was asked from, the calendar on the copy's day otherwise
    #[AdminRoute(path: '/social-calendar/duplicate', name: 'social_calendar_duplicate', options: ['methods' => ['POST']])]
    public function duplicate(Request $request): Response
    {
        $post = $this->postedPost($request);
        if ($post instanceof Response) {
            return $post;
        }

        $copy = $this->duplicator->duplicate($post, $this->publisher->getConnectedNetworkNames());
        $this->entityManager->persist($copy);
        $this->entityManager->flush();

        $series = $post->getSeries();
        if (self::SERIES === $this->panelView($request) && null !== $series) {
            return new Response($this->generateUrl(self::SERIES_ROUTE, ['id' => $series->getId(), 'post' => $copy->getId()]));
        }
        if (self::DRAFTS === $this->panelView($request)) {
            return new Response($this->generateUrl(self::DRAFTS_ROUTE, ['until' => $this->until($request)->format('Y-m-d'), 'post' => $copy->getId()]));
        }

        return new Response($this->generateUrl(self::ROUTE, ['view' => $this->view($request), 'date' => $copy->getPlannedAt()->format('Y-m-d'), 'post' => $copy->getId()]));
    }

    // A post not out anywhere deleted, which cancels it - one gone out kept, as the record of what was sent, and one being sent refused with the reason
    #[AdminRoute(path: '/social-calendar/delete', name: 'social_calendar_delete', options: ['methods' => ['POST']])]
    public function delete(Request $request): Response
    {
        $post = $this->postedPost($request, true);
        if ($post instanceof Response) {
            return $post;
        }

        if (!$this->publisher->delete($post, true)) {
            return new Response($this->translator->trans('flash.social_post_publishing', [], 'social'), Response::HTTP_CONFLICT);
        }

        return new Response(null, Response::HTTP_NO_CONTENT);
    }

    // The network a post was refused on sent again at once, the others left as they are - the panel answered with the target's new status, or its new refusal
    #[AdminRoute(path: '/social-calendar/retry', name: 'social_calendar_retry', options: ['methods' => ['POST']])]
    public function retry(Request $request): Response
    {
        $post = $this->postedPost($request);
        if ($post instanceof Response) {
            return $post;
        }

        $report = $this->publisher->retryFailed($post, $request->request->getString('network'));
        if (null === $report) {
            return new Response($this->translator->trans('flash.social_post_publishing', [], 'social'), Response::HTTP_CONFLICT);
        }

        // Nothing sent: a network not among the post's, or no longer refused there - a panel read before another tab or the scheduler sent it
        if ([] === $report) {
            return new Response($this->translator->trans('label.social_calendar_retry_nothing', [], 'social'), Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return $this->renderPanel($post, $this->panelView($request));
    }

    // The editor's role and the panel's token checked for an action sent from the calendar or a review page, the refusal answered when the token is not the page's
    private function refusedPost(Request $request): ?Response
    {
        $this->denyAccessUnlessGranted($this->configService->get('site-role-editor'));

        return $this->isCsrfTokenValid(self::CSRF_TOKEN, $request->headers->get('X-CSRF-Token')) ? null : new Response(null, Response::HTTP_FORBIDDEN);
    }

    // The post a panel's action is sent for, once the editor's role and the panel's token checked - the refusal answered instead, a post not found or, $editable, gone out on a network being one
    private function postedPost(Request $request, bool $editable = false): SocialPost | Response
    {
        $refused = $this->refusedPost($request);
        if ($refused instanceof Response) {
            return $refused;
        }

        $post = $this->postRepository->find($request->request->getInt('post'));
        if (!$post instanceof SocialPost || ($editable && $post->hasGoneOut())) {
            return new Response(null, Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return $post;
    }

    // The panel as it now reads, answered to a card opened and to its medias or its texts changed alike - $view the calendar's, which the post's screens it links to come back to, $textsSaved saying the texts just were, $problems what a network would refuse in its medias, warned as the post's screen does
    /** @param array<string, list<TranslatableMessage>> $problems */
    private function renderPanel(SocialPost $post, string $view, bool $textsSaved = false, array $problems = []): Response
    {
        $card = $this->card($post, $view);
        $connected = $this->publisher->getConnectedNetworkNames();

        return $this->render('@c975LSocial/management/_social_calendar_panel.html.twig', [
            'post' => $card,
            'state' => $card['state'],
            'medias' => $post->getMedias(),
            'editable' => !$post->hasGoneOut(),
            // Each network's limit, the panel's text fields stopping there as the post's screen does
            'max_lengths' => array_map($this->publisher->getMaxLength(...), $post->getTargets()->map(static fn (SocialPostTarget $target): string => $target->getNetwork())->toArray()),
            'targets' => $post->getTargets(),
            'networks' => $post->getNetworks(),
            'texts_saved' => $textsSaved,
            'media_problems' => $this->problemsText($problems),
            // The networks whose own choices, made on the post's screen alone (TikTok's), are still undone - the panel linking there, a post otherwise staying a draft with no way to them from the calendar
            'options_networks' => array_values(array_map(static fn (SocialPostTarget $target): string => $target->getNetwork(), array_filter($post->getTargets()->toArray(), fn (SocialPostTarget $target): bool => $target->isPending() && [] !== $this->publisher->checkOptions($target)))),
            'series_drafts' => null === $post->getSeries() ? 0 : $this->postRepository->countComingDraftsBySeries($post->getSeries(), new \DateTimeImmutable()),
            // Its series' posts side by side, to be read one by one
            'series_url' => null === $post->getSeries() ? null : $this->generateUrl(self::SERIES_ROUTE, ['id' => $post->getSeries()->getId()]),
            'siblings' => $this->siblings($post, $view),
            'connected' => $connected,
            'offered_networks' => $this->offeredNetworks($connected),
            // What the panel's drop zone takes, its file picker offering these alone
            'accepted_types' => implode(',', SocialMedia::ACCEPTED_TYPES),
            'pick_media_url' => $this->mediaPicker->hasLibraries() ? $this->postUrl($post, 'pickMedia', $view) : null,
            'change_content_url' => null === $this->publisher->browsableSourceOf($post) ? null : $this->postUrl($post, 'changeContent', $view),
            // Sent at once on the networks it has not gone out on yet, carrying the token "Publish" checks
            'publish_url' => $post->getTargets()->exists(static fn (int $key, SocialPostTarget $target): bool => $target->isPending()) ? $this->postUrl($post, 'publishPost', $view, ['token' => $this->csrfTokenManager->getToken(SocialPostCrudController::PUBLISH_CSRF_TOKEN)->getValue()]) : null,
        ]);
    }

    // A post dropped on a moment - a quarter of an hour of the week, or a day of the month, keeping its time there - planned at it, its approval untouched; or the panel's approval, its withdrawal, and the approval of its series. A post gone out on every network moves no more
    #[AdminRoute(path: '/social-calendar/move', name: 'social_calendar_move', options: ['methods' => ['POST']])]
    public function move(Request $request): Response
    {
        $post = $this->postedPost($request);
        if ($post instanceof Response) {
            return $post;
        }

        $to = $request->request->getString('to');

        // Offered on any post of the series, one gone out as well
        if (self::TO_APPROVE_SERIES === $to) {
            return $this->approveSeries($post);
        }

        // The drafts checked on the series' page, a selection never empty: none would read as no post rather than as the whole series
        if (self::TO_APPROVE_PICKED === $to) {
            $ids = array_map(intval(...), $request->request->all('posts'));

            return [] === $ids ? new Response(null, Response::HTTP_BAD_REQUEST) : $this->approvePicked($post, $ids);
        }

        if ('published' === $post->getState()) {
            return new Response(null, Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        // A media a network does not take refuses the approval, its reasons said in the answer
        $problems = self::TO_APPROVE === $to ? $this->mediaChecker->check($post, true) : [];
        if ([] !== $problems) {
            return new Response($this->problemsText($problems), Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        if (\in_array($to, [self::TO_APPROVE, self::TO_UNAPPROVE], true)) {
            self::TO_APPROVE === $to ? $post->approve() : $post->unapprove();
        } else {
            // A moment already gone would only be sent at once, somewhere the editor did not drop it
            $plannedAt = $this->moment($to, $post->getPlannedAt());
            if (null === $plannedAt || $plannedAt <= new \DateTimeImmutable()) {
                return new Response(null, Response::HTTP_UNPROCESSABLE_ENTITY);
            }
            // Two posts never go out at the same minute on a site, whatever their networks: the holder said in the answer
            $held = $this->postRepository->findTakenAt([$plannedAt], [(int) $post->getId()]);
            if ([] !== $held) {
                return new Response($this->translator->trans('label.social_post_minute_held', ['%title%' => reset($held)], 'social'), Response::HTTP_UNPROCESSABLE_ENTITY);
            }
            $post->setPlannedAt($plannedAt);
        }
        $this->entityManager->flush();

        return new Response(null, Response::HTTP_NO_CONTENT);
    }

    // The series' coming drafts approved, each at its own moment
    private function approveSeries(SocialPost $post): Response
    {
        return $this->approveDrafts($this->seriesDrafts($post));
    }

    // The series' drafts among $ids approved, an id no longer one of them (approved meanwhile, refused by a network) said rather than dropped
    /** @param list<int> $ids */
    private function approvePicked(SocialPost $post, array $ids): Response
    {
        $drafts = array_values(array_filter($this->seriesDrafts($post), static fn (SocialPost $draft): bool => \in_array($draft->getId(), $ids, true)));

        return $this->approveDrafts($drafts, \count(array_unique($ids)) - \count($drafts));
    }

    // The drafts approved, one whose medias a network does not take staying a draft, its reasons said under its title - $skipped the posts asked for that were no longer drafts
    /** @param list<SocialPost> $drafts */
    private function approveDrafts(array $drafts, int $skipped = 0): Response
    {
        $refused = array_map(fn (array $refusal): string => $refusal['post']->getTitle() . "\n" . $this->problemsText($refusal['problems']), $this->approver->approveAll($drafts));
        if ($skipped > 0) {
            $refused[] = $this->translator->trans('label.social_series_review_skipped', ['%count%' => $skipped], 'social');
        }

        return [] === $refused ? new Response(null, Response::HTTP_NO_CONTENT) : new Response(implode("\n\n", $refused), Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    // The drafts of the post's series still to come, a moment gone being left alone: approved, it would go out at once. A post refused by a network is not one, retried by its own "Approve" only (see SocialPostRepository::countComingDraftsBySeries(), the panel's count)
    /** @return list<SocialPost> */
    private function seriesDrafts(SocialPost $post): array
    {
        $series = $post->getSeries();
        if (null === $series) {
            return [];
        }

        return array_values(array_filter($this->postRepository->findComingBySeries($series, new \DateTimeImmutable()), static fn (SocialPost $draft): bool => 'draft' === $draft->getState()));
    }

    // One line per network and problem, the way the post's screen says them
    /** @param array<string, list<TranslatableMessage>> $problems */
    private function problemsText(array $problems): string
    {
        $lines = [];
        foreach ($problems as $network => $messages) {
            foreach ($messages as $message) {
                $lines[] = $this->problemText($network, $message->trans($this->translator));
            }
        }

        return implode("\n", $lines);
    }

    // A network's problem, written the way the visitor's language puts a colon
    private function problemText(string $network, string $reason): string
    {
        return $this->translator->trans('label.social_calendar_text_refused', ['%network%' => ucfirst($network), '%reason%' => $reason], 'social');
    }

    // The networks offered to tick, the $connected ones in the site's order
    /**
     * @param list<string> $connected
     *
     * @return list<string>
     */
    private function offeredNetworks(array $connected): array
    {
        return array_values(array_intersect($this->publisher->getNetworkNames(), $connected));
    }

    // The view asked for, the week for anything else
    private function view(Request $request): string
    {
        $view = $request->query->getString('view');

        return \in_array($view, self::VIEWS, true) ? $view : self::WEEK;
    }

    // The screen a panel's links come back to: the series' or the drafts' page when it opened the panel, a view of the calendar otherwise
    private function panelView(Request $request): string
    {
        $view = $request->query->getString('view');

        return \in_array($view, self::REVIEWS, true) ? $view : $this->view($request);
    }

    // The day asked for, today for anything else
    private function date(string $date): \DateTimeImmutable
    {
        $day = 1 === preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? \DateTimeImmutable::createFromFormat('!Y-m-d', $date) : false;

        return false === $day ? new \DateTimeImmutable('today') : $day;
    }

    // The Monday of the week the day falls in
    private function monday(\DateTimeImmutable $day): \DateTimeImmutable
    {
        return $day->modify('-' . ((int) $day->format('N') - 1) . ' days');
    }

    // An ISO 8601 moment brought to the server's own time zone, the one the database stores and the planned run goes by. A day alone is a day of the month, the post keeping its time of day there; one with no offset is the panel's field, typed in that time zone and brought to the nearest quarter of an hour - a drop's moment staying exact
    private function moment(string $value, \DateTimeImmutable $current): ?\DateTimeImmutable
    {
        $day = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if (false !== $day) {
            return $day->setTime((int) $current->format('G'), (int) $current->format('i'));
        }

        try {
            $moment = '' === $value ? null : new \DateTimeImmutable($value)->setTimezone(new \DateTimeZone(date_default_timezone_get()));
        } catch (\Exception) {
            return null;
        }

        if (null !== $moment && false !== \DateTimeImmutable::createFromFormat('!Y-m-d\\TH:i', $value)) {
            $moment = $this->planner->round($moment);
        }

        return $moment;
    }

    // Every day of the grid with what it holds, in time order: the posts that went out, and the ones still to go out at their moment - $month the month shown, the days around it faded, null for a week, which also gets its quarters of an hour. $view is the one shown, which a card's screen comes back to
    /** @return list<array<string, mixed>> */
    private function days(\DateTimeImmutable $start, \DateTimeImmutable $end, ?\DateTimeImmutable $month, string $view = self::WEEK): array
    {
        $items = $this->publishedItems($start, $end, null !== $month, $view);
        foreach ([$this->comingItems($start, $end, $view), $this->sharedItems($start, $end)] as $byDay) {
            foreach ($byDay as $day => $dayItems) {
                $items[$day] = [...$items[$day] ?? [], ...$dayItems];
            }
        }

        $days = [];
        $today = new \DateTimeImmutable('today');
        for ($day = $start; $day < $end; $day = $day->modify('+1 day')) {
            $dayItems = array_values($items[$day->format('Y-m-d')] ?? []);
            usort($dayItems, static fn (array $a, array $b): int => $a['at'] <=> $b['at']);
            $days[] = [
                'date' => $day,
                // A day of the month still ahead takes a card dropped on it
                'open' => $day >= $today,
                'in_month' => null === $month || $day->format('m') === $month->format('m'),
                'today' => $day == $today,
                'items' => $dayItems,
                // The week's grid: the quarters of an hour a card may be dropped on, and the items by the quarter they stand at
                'cells' => null === $month ? $this->cells($day) : [],
                'rows' => null === $month ? $this->rows($dayItems) : [],
            ];
        }

        return $days;
    }

    // What is still to go out between the two days, by day: every post not published yet, at its planned moment
    /** @return array<string, list<array<string, mixed>>> */
    private function comingItems(\DateTimeImmutable $start, \DateTimeImmutable $end, string $view): array
    {
        $items = [];
        foreach ($this->postRepository->findPlannedBetween($start, $end) as $post) {
            if (!$post->isPublished()) {
                $at = $post->getPlannedAt();
                $items[$at->format('Y-m-d')][] = ['kind' => 'planned', 'at' => $at] + $this->card($post, $view);
            }
        }

        return $items;
    }

    // The other sites' posts between the two days, by day: read only, greyed, their site's name on them and a click opening them there (see SocialSharedCalendar)
    /** @return array<string, list<array<string, mixed>>> */
    private function sharedItems(\DateTimeImmutable $start, \DateTimeImmutable $end): array
    {
        $items = [];
        $timezone = new \DateTimeZone(date_default_timezone_get());
        foreach ($this->sharedCalendar->getEvents($start, $end) as $event) {
            $at = $event['start']->setTimezone($timezone);
            $items[$at->format('Y-m-d')][] = ['kind' => 'shared', 'at' => $at, 'site' => $event['site'], 'title' => $event['summary'], 'url' => $event['url'], 'networks' => $event['networks']];
        }

        return $items;
    }

    // The posts that went out between the two days, by day: one card per post and run, its networks gathered on it - a network sent more than a quarter of an hour after the card's first one getting its own. $byDay is the month, whose day holds one card per post
    /** @return array<string, array<string, array<string, mixed>>> */
    private function publishedItems(\DateTimeImmutable $start, \DateTimeImmutable $end, bool $byDay = false, string $view = self::WEEK): array
    {
        $items = [];
        foreach ($this->postRepository->findPublishedBetween($start, $end) as $post) {
            // The post's networks gone out in the period, the earliest first
            $targets = array_filter($post->getTargets()->toArray(), static fn (SocialPostTarget $target): bool => null !== $target->getPublishedAt() && $target->getPublishedAt() >= $start && $target->getPublishedAt() < $end);
            usort($targets, static fn (SocialPostTarget $a, SocialPostTarget $b): int => $a->getPublishedAt() <=> $b->getPublishedAt());

            $first = null;
            foreach ($targets as $target) {
                $publishedAt = $target->getPublishedAt();
                if (null === $first || $byDay || $publishedAt->getTimestamp() - $first->getTimestamp() > SocialPlanner::QUARTER) {
                    $first = $publishedAt;
                }

                $key = ($byDay ? '' : $first->format('H:i:s')) . '#' . $post->getId();
                $items[$first->format('Y-m-d')][$key] ??= ['kind' => 'published', 'at' => $first, 'networks' => [], 'state' => 'published'] + $this->card($post, $view);
                $items[$first->format('Y-m-d')][$key]['networks'][] = $target->getNetwork();
            }
        }

        return $items;
    }

    // The hours the week's grid shows, from "social-calendar-hour-start" to "social-calendar-hour-end" - 6 to 23 when unset or the wrong way round
    /** @return array{0: int, 1: int} */
    private function hourRange(): array
    {
        $start = (int) ($this->configService->get('social-calendar-hour-start') ?? self::HOUR_START);
        $end = (int) ($this->configService->get('social-calendar-hour-end') ?? self::HOUR_END);

        return $start >= 0 && $end <= 24 && $start < $end ? [$start, $end] : [self::HOUR_START, self::HOUR_END];
    }

    // The labels down the side of the week's grid, one per hour
    /** @return list<string> */
    private function hours(): array
    {
        [$start, $end] = $this->hourRange();

        return array_map(static fn (int $hour): string => sprintf('%02d:00', $hour), range($start, $end - 1));
    }

    // Every quarter of an hour of the day's grid, the ones gone by taking no card: the planned run would only send it at once
    /** @return list<array{at: \DateTimeImmutable, open: bool}> */
    private function cells(\DateTimeImmutable $day): array
    {
        [$start, $end] = $this->hourRange();
        $now = new \DateTimeImmutable();
        $cells = [];
        for ($minutes = $start * 60; $minutes < $end * 60; $minutes += 15) {
            $at = $day->setTime(intdiv($minutes, 60), $minutes % 60);
            $cells[] = ['at' => $at, 'open' => $at > $now];
        }

        return $cells;
    }

    // The day's items gathered by the quarter of an hour they stand at, counted from the top of the grid - one before or after the hours shown kept at its edge. A card is taller than a quarter of an hour, so groups whose heights overlap are laid side by side in lanes, the way an agenda does, rather than one hiding the other
    /**
     * @param list<array<string, mixed>> $items
     *
     * @return list<array{row: int, lane: int, lanes: int, items: list<array<string, mixed>>}>
     */
    private function rows(array $items): array
    {
        [$start, $end] = $this->hourRange();
        $byRow = [];
        foreach ($items as $item) {
            $at = $item['at'];
            \assert($at instanceof \DateTimeInterface);
            $quarter = intdiv((int) $at->format('G') * 60 + (int) $at->format('i') - $start * 60, 15);
            $byRow[max(0, min(($end - $start) * 4 - 1, $quarter))][] = $item;
        }
        ksort($byRow);

        // Each lane remembers the first row it is free again from
        $groups = [];
        $lanes = [];
        foreach ($byRow as $row => $rowItems) {
            $lane = 0;
            while (($lanes[$lane] ?? 0) > $row) {
                ++$lane;
            }
            $lanes[$lane] = $row + self::CARD_HEIGHT;
            $groups[] = ['row' => $row, 'lane' => $lane, 'lanes' => 1, 'items' => $rowItems];
        }

        // Every group as wide as the lanes the day needs, kept simple rather than widened where it is alone
        return array_map(static fn (array $group): array => ['lanes' => max(1, \count($lanes))] + $group, $groups);
    }

    // What a post shows on the calendar, wherever it sits, its screen coming back to $view
    /** @return array<string, mixed> */
    private function card(SocialPost $post, string $view): array
    {
        return [
            'id' => $post->getId(),
            'title' => $post->getTitle(),
            'image' => $post->getThumbnailUrl(),
            'video' => $post->hasVideo(),
            // The networks it still goes out on
            'networks' => $post->getTargets()->filter(static fn (SocialPostTarget $target): bool => $target->isPending())->map(static fn (SocialPostTarget $target): string => $target->getNetwork())->getValues(),
            'planned_at' => $post->getPlannedAt(),
            'state' => $post->getState(),
            'edit_url' => $this->postUrl($post, Action::EDIT, $view),
        ];
    }

    // A screen of the post: its own, or one of its actions', coming back to the calendar's $view, with $query on top
    /** @param array<string, string> $query */
    private function postUrl(SocialPost | int $post, string $action, string $view, array $query = []): string
    {
        $url = $this->adminUrlGenerator
            ->unsetAll()
            ->setController(SocialPostCrudController::class)
            ->setAction($action)
            ->setEntityId($post instanceof SocialPost ? $post->getId() : $post)
            ->set(self::FROM, $view);
        foreach ($query as $name => $value) {
            $url = $url->set($name, $value);
        }

        return $url->generateUrl();
    }

    // The posts of its series coming just before and just after, their panel a click away - none for a post outside a series, or gone by
    /** @return array{previous: ?array{id: int, edit_url: string}, next: ?array{id: int, edit_url: string}} */
    private function siblings(SocialPost $post, string $view): array
    {
        $ids = null === $post->getSeries() ? [] : $this->postRepository->findComingIdsBySeries($post->getSeries(), new \DateTimeImmutable());
        $index = array_search($post->getId(), $ids, true);
        $sibling = fn (?int $id): ?array => null === $id ? null : ['id' => $id, 'edit_url' => $this->postUrl($id, Action::EDIT, $view)];

        return [
            'previous' => $sibling(false === $index ? null : $ids[$index - 1] ?? null),
            'next' => $sibling(false === $index ? null : $ids[$index + 1] ?? null),
        ];
    }

    // A date as the visitor's language writes it
    private function format(\DateTimeImmutable $date, string $pattern, string $locale): string
    {
        return (string) new \IntlDateFormatter($locale, \IntlDateFormatter::NONE, \IntlDateFormatter::NONE, null, null, $pattern)->format($date);
    }
}
