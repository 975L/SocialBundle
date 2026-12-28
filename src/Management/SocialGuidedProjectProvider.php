<?php

/*
 * (c) 2026: 975L <contact@975l.com>
 * (c) 2026: Laurent Marquet <laurent.marquet@laposte.net>
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace c975L\SocialBundle\Management;

use c975L\ConfigBundle\Controller\Management\ConfigCrudController;
use c975L\ConfigBundle\Management\AbstractGuidedProjectProvider;
use c975L\ConfigBundle\Service\ConfigServiceInterface;
use c975L\SocialBundle\Controller\Management\ShareButtonsSettingsCrudController;
use c975L\SocialBundle\Controller\Management\SocialCalendarController;
use c975L\SocialBundle\Controller\Management\SocialConnectionsController;
use c975L\SocialBundle\Controller\Management\SocialLinksCrudController;
use c975L\SocialBundle\Controller\Management\SocialPostCrudController;
use c975L\SocialBundle\Controller\Management\SocialSlotsController;
use c975L\UiBundle\Controller\Management\ReviewCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGeneratorInterface;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

// This bundle's guided projects, running the 4000 block GuidedProjectProviderInterface reserves them - the same docblock stating every other bundle's, so a range is read there rather than recopied here. Only the opening step of each carries an url: from there the parcours walks the screen the user has been sent to, highlighting the button or the field they are meant to use next - one they click themselves, which brings the panel back on that very step (see ConfigBundle's assets/js/guided-project.js)
class SocialGuidedProjectProvider extends AbstractGuidedProjectProvider
{
    protected const string TRANSLATION_DOMAIN = 'social';

    public function __construct(
        private readonly ConfigServiceInterface $configService,
        private readonly AdminUrlGeneratorInterface $adminUrlGenerator,
        private readonly UrlGeneratorInterface $urlGenerator,
    ) {
    }

    public function getGuidedProjects(): array
    {
        // Every parcours whatever the site uses, the screens they walk being always in the sidebar. Google's split in two: connecting the listing is the agency's own job (the Google keys are restricted configs, see the readme on one Cloud application shared across client sites), reading the reviews the site's editor - and likewise Meta's
        return [
            $this->socialLinksProject(),
            $this->shareButtonsProject(),
            $this->googleConnectProject(),
            $this->googleReviewsProject(),
            $this->seriesProject(),
            $this->metaConnectProject(),
            $this->socialPostsProject(),
            $this->blueskyConnectProject(),
            $this->linkedinConnectProject(),
            $this->youtubeConnectProject(),
            $this->pinterestConnectProject(),
            $this->tikTokConnectProject(),
            $this->socialCalendarProject(),
            $this->instagramConnectProject(),
            $this->commentsAlertProject(),
            $this->slotsProject(),
        ];
    }

    // A connection parcours walks screens gated on three roles, none of them implying another: GuidedProjectBuilder requires every role listed
    private function restrictedConfigRoles(): array
    {
        return ['ROLE_SUPER_ADMIN', $this->configService->get('site-role-admin'), $this->configService->get('site-role-editor')];
    }

    // The "Connexions" entry of the sidebar's "Social" submenu, matched on the href rather than on a marker - the step a connection parcours takes before pointing at its tile's button
    private function connectionsStep(): array
    {
        return [
            'key' => 'open',
            'label' => 'label.guided_step_social_connections_open',
            'description' => 'description.guided_step_social_connections_open',
            'narration' => 'narration.guided_step_social_connections_open',
            'highlight' => 'a[href*="/social-connections"]',
        ];
    }

    // The only parcours whose first move happens outside the site: the Google side is left to the "afficher-avis-google" help procedure, which is text and can carry links to Google's own pages, where a step's description is inserted as plain text and could not
    private function googleConnectProject(): array
    {
        // The bar its own screens state, and the only project of this bundle not stopping at site-role-editor: the two OAuth keys of step two are "restricted" configs, which ConfigCrudController hides from every user below this role (see its createIndexQueryBuilder()). A literal, exactly as ConfigBundle states it on its own restricted actions - no config holds it. Joined by site-role-admin for step one and site-role-editor for step three, see restrictedConfigRoles()
        return [
            ...self::project('social_google', 4030, $this->restrictedConfigRoles(), [
                // Opens on ConfigBundle's own screen rather than on one of this bundle's: the two keys the connection needs are configs, and this is where the user will be working once Google has answered
                ['key' => 'prerequisites', 'url' => $this->indexUrl(ConfigCrudController::class)],
                // The slugs are named in the description and found with the screen's own search: a selector into another bundle's form would break on its next release
                ['key' => 'credentials'],
                $this->connectionsStep(),
                // The tile's own button, matched on the route it links to
                ['key' => 'connect', 'highlight' => 'a[href*="/social/google/connect"]'],
                // No highlight: consenting leaves the site entirely and comes back through the callback's own redirect, so there is no screen left for the panel to walk - and what follows happens on its own, nightly (see SocialMaintenanceTaskProvider)
                ['key' => 'sync'],
                // No highlight: the listing is ticked on a post's own screen, by hand only (see GoogleBusinessPublisher)
                ['key' => 'posts'],
            ]),
            'slug' => 'social-google-connect',
            'label' => 'label.guided_project_social_google_connect',
            'description' => 'description.guided_project_social_google_connect',
        ];
    }

    // What the site's own editor does with the reviews once the listing is connected - the screen is UiBundle's, this bundle only feeding it (see ReviewSynchronizer)
    private function googleReviewsProject(): array
    {
        // The bar ReviewCrudController states on its own rows, the three screens of this parcours all stopping there
        return [
            ...self::project('social_google', 4040, $this->configService->get('site-role-editor'), [
                // UiBundle's screen, not one of this bundle's: the reviews are its entity, whatever platform brought them in
                ['key' => 'reviews', 'url' => $this->indexUrl(ReviewCrudController::class)],
                // EasyAdmin's own edit action, renamed after the one thing the page behind it is for (see ReviewCrudController::configureActions()) - it keeps its action-edit class whatever the icon and the label become
                ['key' => 'reply', 'highlight' => '.action-edit'],
                // UiBundle's "displayed" switch, the one way to take an imported review off the site - its column named by EasyAdmin after the property
                ['key' => 'hide', 'highlight' => 'tr[data-id] td[data-column="displayed"]'],
                // No highlight: the "google_reviews" block is added from the page being composed, wherever the editor wants the reviews to show
                ['key' => 'display'],
            ]),
            'slug' => 'social-google-reviews',
            'label' => 'label.guided_project_social_google_reviews',
            'description' => 'description.guided_project_social_google_reviews',
        ];
    }

    // A series of drafts at a steady pace, walked down its form - the screen also opened from the calendar
    private function seriesProject(): array
    {
        // The bar SocialPostCrudController::generateSeries() states
        return self::project('social_series', 4050, $this->configService->get('site-role-editor'), [
            [
                'key' => 'open',
                'url' => $this->adminUrlGenerator
                    ->unsetAll()
                    ->setController(SocialPostCrudController::class)
                    ->setAction('generateSeries')
                    ->generateUrl(),
            ],
            // The fields' own ids, the form being named after SocialSeriesType
            ['key' => 'frequency', 'highlight' => '#social_series_frequency'],
            ['key' => 'mode', 'highlight' => '#social_series_mode'],
            // Required unless the site's contents write the posts, so walked through rather than left for the generation to refuse
            ['key' => 'text', 'description' => 'help.social_series_text', 'highlight' => '#social_series_text'],
            ['key' => 'media', 'description' => 'help.social_series_media', 'highlight' => '#social_series_media'],
            ['key' => 'generate', 'highlight' => 'form[name="social_series"] button[type="submit"]'],
            // The screen after generating is the calendar: its "Series" button, matched on the href, opens the series ending first - the one just generated when no other runs
            ['key' => 'review', 'highlight' => 'a[href*="/social-calendar/series"]'],
            // On the series' page the previous step opens: the first card's title, its picture being missing on a post without one
            ['key' => 'open_panel', 'highlight' => '.social-series-review-title'],
            // Shown while the series has drafts, which it has just after generating
            ['key' => 'approve_picked', 'highlight' => '[data-action="social-calendar#approvePicked"]'],
            // No highlight: the screen after generating is the calendar, and the button only shows on the series' page or on a post of a series
            ['key' => 'prolong'],
            // No highlight: the list only shows once a series has ended
            ['key' => 'ended'],
            // No highlight either, the button sitting on the series' page beside "Prolong the series"
            ['key' => 'delete'],
        ]);
    }

    // What the editor does with the posts, all from the calendar: prepare them, read them, correct them on their screen, approve or send them from their panel
    private function socialPostsProject(): array
    {
        // The bar SocialCalendarController and SocialPostCrudController state on their own actions
        return self::project('social_posts', 4070, $this->configService->get('site-role-editor'), [
            ['key' => 'open', 'url' => $this->urlGenerator->generate(SocialCalendarController::ROUTE)],
            // A series of drafts at a steady pace, from one text, the AI or the sources
            ['key' => 'series', 'highlight' => '.social-calendar-series'],
            // The calendar's button preparing a draft of any page by its address
            ['key' => 'prepare', 'highlight' => '.social-calendar-prepare'],
            // The panel's link to the post's screen, there once a post is clicked
            ['key' => 'edit', 'highlight' => '.social-calendar-edit'],
            // Matches nothing on a post written by hand, the same as publishPost on a post gone out
            ['key' => 'change_content', 'highlight' => '.action-changeContent'],
            // The fields' own ids, EasyAdmin naming the form after the entity - each described by the help its screen shows
            ['key' => 'planned_at', 'description' => 'help.social_post_planned_at', 'highlight' => '#SocialPost_plannedAt'],
            ['key' => 'medias', 'description' => 'help.social_post_medias', 'highlight' => '#SocialPost_medias'],
            ['key' => 'networks', 'description' => 'help.social_post_send_on', 'highlight' => '#SocialPost_networks'],
            // No highlight: the field's id depends on the network's place among the post's, and only networks taking one show it
            ['key' => 'comment', 'description' => 'help.social_post_comment'],
            // No highlight either, the field shown on a network posting as a Page alone
            ['key' => 'reshare', 'description' => 'help.social_post_reshare'],
            // No highlight either, the box shown on a network taking stories alone
            ['key' => 'story', 'description' => 'help.social_post_story'],
            [
                // The block shown on a post going to TikTok alone, the TikTok parcours' own step said again where its screen is
                'key' => 'options',
                'label' => 'label.guided_step_social_tiktok_options',
                'description' => 'description.guided_step_social_tiktok_options',
                'narration' => 'narration.guided_step_social_tiktok_options',
                'highlight' => '.social-post-options-tiktok',
            ],
            // The block shown on a post going to YouTube alone, whether its video is made for kids
            ['key' => 'youtube_options', 'highlight' => '.social-post-options-youtube'],
            ['key' => 'save', 'description' => null, 'highlight' => '.action-saveAndReturn'],
            // The way a post goes out at its moment, before "Publish" sending it at once - both in the panel, opened again once back on the calendar
            ['key' => 'approve', 'highlight' => '[data-action="social-calendar#place"][data-to="approve"]'],
            // Matches nothing on a post every network already took
            ['key' => 'publish', 'highlight' => '.social-calendar-publish'],
        ]);
    }

    // Google's connection parcours again, for Meta: the app is created on developers.facebook.com, its two keys are restricted configs, then consenting fills the Page, its token and the Instagram account
    private function metaConnectProject(): array
    {
        // The two keys are restricted configs, with the same three roles as Google's (see googleConnectProject())
        return [
            ...self::project('social_meta', 4060, $this->restrictedConfigRoles(), [
                ['key' => 'prerequisites', 'url' => $this->indexUrl(ConfigCrudController::class)],
                ['key' => 'credentials'],
                $this->connectionsStep(),
                ['key' => 'connect', 'highlight' => 'a[href*="/social/meta/connect"]'],
            ]),
            'slug' => 'social-meta-connect',
            'label' => 'label.guided_project_social_meta_connect',
            'description' => 'description.guided_project_social_meta_connect',
        ];
    }

    // Meta's parcours without its first half: no app to create nor key to paste, the site being its own OAuth client (see BlueskyOAuthClient) - so it opens on the connections screen, the handle left to an optional last step
    private function blueskyConnectProject(): array
    {
        // site-role-admin for the configs screen, site-role-editor for the connections screen - neither implying the other, both required
        return [
            ...self::project('social_bluesky', 4080, [$this->configService->get('site-role-admin'), $this->configService->get('site-role-editor')], [
                // The screen opened at once, a route of its own rather than a CRUD index
                [...$this->connectionsStep(), 'highlight' => null, 'url' => $this->urlGenerator->generate(SocialConnectionsController::ROUTE)],
                ['key' => 'connect', 'highlight' => 'a[href*="/social/bluesky/connect"]'],
                // No highlight: consenting leaves the site, and the handle is a config found with the screen's own search
                ['key' => 'handle'],
                // No url nor highlight: the same connection step again, once the tile or the reminder email flags outdated permissions, or for a site to repost
                ['key' => 'outdated'],
            ]),
            'slug' => 'social-bluesky-connect',
            'label' => 'label.guided_project_social_bluesky_connect',
            'description' => 'description.guided_project_social_bluesky_connect',
        ];
    }

    // LinkedIn's parcours again, for YouTube: no app of its own, the Google OAuth client the reviews use being enabled for the YouTube API and given a second redirect address, then consenting fills the refresh token and the channel
    private function youtubeConnectProject(): array
    {
        // The Google client's keys and the "made for kids" setting are configs, with the same three roles as Google's (see googleConnectProject())
        return [
            ...self::project('social_youtube', 4100, $this->restrictedConfigRoles(), [
                ['key' => 'prerequisites', 'url' => $this->indexUrl(ConfigCrudController::class)],
                ['key' => 'credentials'],
                $this->connectionsStep(),
                ['key' => 'connect', 'highlight' => 'a[href*="/social/youtube/connect"]'],
            ]),
            'slug' => 'social-youtube-connect',
            'label' => 'label.guided_project_social_youtube_connect',
            'description' => 'description.guided_project_social_youtube_connect',
        ];
    }

    // Meta's parcours again, for LinkedIn: the app is created on linkedin.com/developers, its two keys are restricted configs, then consenting fills the token and the member, and the Page when it is a Page app - for 60 days on a profile, a Page app's token renewing itself for a year
    private function linkedinConnectProject(): array
    {
        // The two keys are restricted configs, with the same three roles as Google's (see googleConnectProject())
        return [
            ...self::project('social_linkedin', 4090, $this->restrictedConfigRoles(), [
                ['key' => 'prerequisites', 'url' => $this->indexUrl(ConfigCrudController::class)],
                ['key' => 'credentials'],
                $this->connectionsStep(),
                ['key' => 'connect', 'highlight' => 'a[href*="/social/linkedin/connect"]'],
            ]),
            'slug' => 'social-linkedin-connect',
            'label' => 'label.guided_project_social_linkedin_connect',
            'description' => 'description.guided_project_social_linkedin_connect',
        ];
    }

    // LinkedIn's parcours for Pinterest, with a last step of its own: the pins go on one board of the account, picked once connected
    private function pinterestConnectProject(): array
    {
        // The two keys are restricted configs, with the same three roles as Google's (see googleConnectProject())
        return [
            ...self::project('social_pinterest', 4110, $this->restrictedConfigRoles(), [
                ['key' => 'prerequisites', 'url' => $this->indexUrl(ConfigCrudController::class)],
                ['key' => 'credentials'],
                $this->connectionsStep(),
                ['key' => 'connect', 'highlight' => 'a[href*="/social/pinterest/connect"]'],
                // On the screen the connection lands on when the account holds several boards - a single one is picked by the connection itself
                ['key' => 'board', 'highlight' => 'button[name="board"]'],
            ]),
            'slug' => 'social-pinterest-connect',
            'label' => 'label.guided_project_social_pinterest_connect',
            'description' => 'description.guided_project_social_pinterest_connect',
        ];
    }

    // Pinterest's parcours for an Instagram account connected by itself, with no Facebook Page and no board
    private function instagramConnectProject(): array
    {
        // The two keys are restricted configs, with the same three roles as Google's (see googleConnectProject())
        return [
            ...self::project('social_instagram', 4140, $this->restrictedConfigRoles(), [
                ['key' => 'prerequisites', 'url' => $this->indexUrl(ConfigCrudController::class)],
                ['key' => 'credentials'],
                $this->connectionsStep(),
                ['key' => 'connect', 'highlight' => 'a[href*="/social/instagram/connect"]'],
            ]),
            'slug' => 'social-instagram-connect',
            'label' => 'label.guided_project_social_instagram_connect',
            'description' => 'description.guided_project_social_instagram_connect',
        ];
    }

    // Pinterest's parcours for TikTok, with a last step of its own: TikTok asks its choices post by post, on the post's screen
    private function tikTokConnectProject(): array
    {
        // The two keys are restricted configs, with the same three roles as Google's (see googleConnectProject())
        return [
            ...self::project('social_tiktok', 4120, $this->restrictedConfigRoles(), [
                ['key' => 'prerequisites', 'url' => $this->indexUrl(ConfigCrudController::class)],
                ['key' => 'credentials'],
                $this->connectionsStep(),
                ['key' => 'connect', 'highlight' => 'a[href*="/social/tiktok/connect"]'],
                // Made on each post's screen, which this parcours does not open: said here, the post's own parcours walking that screen
                ['key' => 'options'],
            ]),
            'slug' => 'social-tiktok-connect',
            'label' => 'label.guided_project_social_tiktok_connect',
            'description' => 'description.guided_project_social_tiktok_connect',
        ];
    }

    // Every post at its moment, moved with a drag - the screen is a route of its own, not a CRUD index
    private function socialCalendarProject(): array
    {
        // The bar SocialCalendarController states on its own actions
        return self::project('social_calendar', 4130, $this->configService->get('site-role-editor'), [
            ['key' => 'open', 'url' => $this->urlGenerator->generate(SocialCalendarController::ROUTE)],
            // The button and the double click both open the screen of a new post, the double click planning it where it was made
            ['key' => 'new', 'highlight' => '.social-calendar-new'],
            // The coming quarters of an hour of the week, or days of the month, a card is dropped on
            ['key' => 'move', 'highlight' => '[data-social-calendar-target="zone"]'],
            // No highlight: the calendar may hold no post to point at
            ['key' => 'panel'],
            // No highlight either: the texts are in the panel, open only once a post is clicked
            ['key' => 'texts'],
            // Nor here: the networks are ticked in the panel as well
            ['key' => 'networks'],
            ['key' => 'feed', 'highlight' => '.social-calendar-feed'],
            // Last, its link leaving the calendar: every coming post, every series mixed, read and approved in one go up to a day
            ['key' => 'drafts', 'highlight' => '.social-calendar-drafts'],
        ]);
    }

    // The communication plan: its slots laid, a series tied to them, their instructions, the highlights of the year, and a series' drafts laid again once a slot moved
    private function slotsProject(): array
    {
        // The bar SocialSlotsController states on its own actions
        return self::project('social_slots', 4160, $this->configService->get('site-role-editor'), [
            ['key' => 'open', 'url' => $this->urlGenerator->generate(SocialSlotsController::ROUTE)],
            ['key' => 'new', 'highlight' => '.social-slot-new'],
            ['key' => 'series', 'highlight' => '#social_slot_series'],
            ['key' => 'instructions', 'highlight' => '#social_slot_instructions'],
            // The highlights are folded under the week, their summary showing until unfolded
            ['key' => 'highlights', 'highlight' => '.social-plan-highlights > summary'],
            // No highlight: the button only shows once a series' drafts stand off its slots
            ['key' => 'relay'],
        ]);
    }

    // Being told of the comments the networks send no email for: the setting is on the configs screen, hence the role of that screen and not of the calendar
    private function commentsAlertProject(): array
    {
        return [
            ...self::project('social_comments', 4150, $this->configService->get('site-role-admin'), [
                ['key' => 'days', 'url' => $this->indexUrl(ConfigCrudController::class)],
                // No highlight: an email, nothing on this screen
                ['key' => 'email'],
            ]),
            'slug' => 'social-comments-alert',
            'label' => 'label.guided_project_social_comments_alert',
            'description' => 'description.guided_project_social_comments_alert',
        ];
    }

    // One list of links for the whole site, rendered wherever the block is put - not one per page
    private function socialLinksProject(): array
    {
        // The role the screen itself demands (see SocialLinksCrudController's setEntityPermission/setPermission), not the dashboard's own: the two are separate roles, neither implying the other, so an admin without it would otherwise be offered a parcours whose very first step answers 403
        return self::project('social_links', 4010, $this->configService->get('site-role-editor'), [
            ['key' => 'open', 'url' => $this->indexUrl(SocialLinksCrudController::class)],
            // Both at once: the list is a singleton, so the index offers "create" until it exists and "edit" ever after - whichever is on screen is the one to click
            ['key' => 'edit', 'highlight' => '.action-new, .action-edit'],
            // The four steps below follow SocialLinksType's own field order, so the panel walks down the form instead of sending the user back up it - the list of links being the last field rendered, it is also the last one pointed at
            // The <trix-editor> the field's own textarea is replaced by, not its id: TrixEditorType renders that textarea "d-none" (see UiBundle's block_theme.html.twig), so #Block_data_intro would point at something nobody sees. It's the form's only rich-text field
            ['key' => 'intro', 'highlight' => 'trix-editor'],
            ['key' => 'icon_style', 'highlight' => '[data-social-links-icon-style-select]'],
            ['key' => 'display_label', 'highlight' => '[data-social-links-display-label-checkbox]'],
            ['key' => 'entries', 'highlight' => '[data-ea-collection-field]'],
            ['key' => 'save', 'description' => null, 'highlight' => '.action-saveAndReturn'],
            ['key' => 'place'],
        ]);
    }

    // Which networks the buttons offer, and how they look - the band switched off saying so on the screen itself
    private function shareButtonsProject(): array
    {
        return self::project('social_share_buttons', 4020, $this->configService->get('site-role-editor'), [
            ['key' => 'open', 'url' => $this->indexUrl(ShareButtonsSettingsCrudController::class)],
            ['key' => 'edit', 'highlight' => '.action-new, .action-edit'],
            ['key' => 'networks', 'highlight' => '[data-share-networks-sortable]'],
            ['key' => 'shape', 'highlight' => '[data-share-shape-select]'],
            ['key' => 'fill', 'highlight' => '[data-share-fill-select]'],
            ['key' => 'display_intro', 'highlight' => '[data-share-display-intro-checkbox]'],
            // The field's own id, no data-* of its own: EasyAdmin names the form after the entity (see EntityDto::getName()), and "anchor" hangs under the "data" HiddenField the settings form is plugged into
            ['key' => 'anchor', 'highlight' => '#Block_data_anchor'],
            ['key' => 'save', 'description' => null, 'highlight' => '.action-saveAndReturn'],
            ['key' => 'check'],
        ]);
    }

    private function indexUrl(string $controllerFqcn): string
    {
        return $this->adminUrlGenerator
            ->unsetAll()
            ->setController($controllerFqcn)
            ->setAction(Action::INDEX)
            ->generateUrl();
    }
}
