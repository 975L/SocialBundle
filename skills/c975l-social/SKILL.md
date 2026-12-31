---
name: c975l-social
description: "Use this skill when working with social links, share buttons, customer reviews or the publication on the social networks in a Symfony application built on the c975L ecosystem with c975l/social-bundle. Covers the site-wide social links row, the share buttons band and its shapes and fills, the four block kinds, the network icons, the site-wide auto-display, the CSS tokens, the Google Business Profile review import with its pluggable sources, and the scheduled posts on Bluesky, Facebook, Instagram, LinkedIn, YouTube, Pinterest, TikTok and the Google listing, the publications calendar and the AI-written texts. Triggers on: social_links, social_links_display, share_buttons_display, share_buttons, share_buttons_default, share_buttons_edit_url, social_link_block, social_link_icon, social_link_label, social_links_with_listing, social-enable-share-buttons, ui-enable-reviews, ReviewsSourceInterface, ReviewsReplySourceInterface, ReviewSynchronizer, ReviewReplyPublisher, c975l:social:reviews:sync, social-google-oauth-client-id, block-thumbs, BundleStylesheetManagementProviderInterface, ui.management_stylesheet, SocialBlockCacheTagProvider, BlockCacheTagProviderInterface, startStimulusApp, c975lStimulusApp, label.group_social, social config group, social links, share buttons, network icon, brand color, customer reviews, Google reviews, google_reviews, social_google_reviews, GoogleReviewsExtension, GoogleReviewsCacheInvalidationListener, Displayed switch, hide a review, Google Business Profile, c975l:social:publish, c975l:social:bluesky:reminder, SocialPublisher, SocialPost, SocialPostTarget, SocialPostCrudController, NetworkPublisherInterface, SocialContentSourceInterface, DatedSocialContentSourceInterface, getContentForDate, hasDatedSource, SocialContent, social-publish-template, social-meta-app-id, social-bluesky-oauth-session, SocialConnectionsController, Connexions, BlueskyOAuthClient, Es256Signer, DPoP, MetaGraphClient, SocialImageExporter, post on Bluesky, post on Facebook, post on Instagram, LinkedInClient, LinkedInPublisher, social-linkedin-client-id, post on LinkedIn, SocialPlanner, plannedAt, SocialCalendarController, SocialPostWriter, social-ai-guidelines, social publishing, SocialSeries, prolong a series, c975l:social:series:ending, changeContent, retryFailed, SocialCalendarFeed, iCal feed, SocialMedia, SocialMediaPicker, social_calendar_medias, sortMedias, getMediasFor, medias per network, hasGoneOut, approve-series, findComingBySeries, SocialPostApprover, social-meta-page-name, social-meta-instagram-username, calendar day view, social_calendar_texts, SocialCalendarController::FROM, YoutubeClient, YoutubePublisher, YoutubeHealthCheckProvider, social-youtube-made-for-kids, post on YouTube, Facebook Reel, videoRequired, GoogleOAuthClient, FirstCommentPublisherInterface, first comment, isCommentPending, ProfileResharePublisherInterface, reshare, isResharePending, StoryPublisherInterface, story, isStoryPending, isFollowUpPending, storyUrl, LinkedIn Page, social-linkedin-organization-id, SocialLinkedInPageController, Community Management API, c975l:social:draft, SocialDraftImporter, imported drafts, importKey, isFree, isHeldOutside, dropSource, findLastKeyedImport, c975l:social:series:prolong, SeriesProlongCommand, c975l:social:contents, ContentsCommand, freeContents, takeSource, prolongMoments, c975l:social:linkedin:reminder, c975l:social:linkedin:refresh, LinkedInRefreshCommand, social-linkedin-refresh-token, SocialPostDuplicator, social_calendar_upload, social_calendar_networks, social_calendar_duplicate, social-bluesky-label, SocialPost::$locale, hasVideo, c975LUi:Image:Zoom, panel zoom, social_calendar_series, SocialCalendarController::SERIES, getVideoUrl, series review page, approve-picked, social_calendar_drafts, social_calendar_drafts_approve, SocialCalendarController::DRAFTS, findComingBefore, drafts to approve, SocialDraftAlertProvider, AlertProviderInterface, SocialSharedCalendar, SocialCalendarParser, SocialSharedCalendarAlertProvider, social-calendar-shared-feeds, shared calendar, X-SOCIAL-SHARED, findDraftsPlannedBetween, findComingIdsBySeries, findComingWithTargetsBySeries, data-panel-card, social_calendar_retry, retry from the calendar, PinterestClient, PinterestPublisher, PinterestOAuthController, SocialPinterestBoardController, PinterestHealthCheckProvider, c975l:social:pinterest:refresh, social-pinterest-client-id, social-pinterest-board-id, social-pinterest-sandbox, Pinterest sandbox, post on Pinterest, pin, Pinterest board, TikTokClient, TikTokPublisher, TikTokOAuthController, TikTokOptionsType, TikTokHealthCheckProvider, c975l:social:tiktok:refresh, social-tiktok-client-key, PostOptionsPublisherInterface, SocialPostTarget::$options, creator_info, TikTok sandbox, TikTok audit, post on TikTok, RepostPublisherInterface, BlueskyPublicReader, repost, takeDroppedRepost, CommentCountPublisherInterface, PostComment, latestComments, SocialCommentChecker, c975l:social:comments:check, social-comments-alert-days, new comments, InstagramLoginClient, InstagramOAuthController, InstagramHealthCheckProvider, c975l:social:instagram:refresh, social-instagram-app-id, Instagram without a Page, c975l:social:drafts:reminder, DraftsReminderCommand, SocialSeriesDeleter, delete a series, social_calendar_series_delete, ended series, GoogleBusinessPublisher, GoogleBusinessClient, OnDemandPublisherInterface, getDefaultNetworkNames, localPosts, post on the Google listing, SocialMcpProvider, McpToolProviderInterface, social_list, social_get, social_create, social_edit, social_change_content, social_media_libraries, social_media_attach, social_media_remove, SocialMediaTools, social_slot_save, social_slot_delete, social_slot_relay, social_plan, c975l:social:plan, SocialSlotPlan, freeContentsOf, SocialSlotTools, social_series, social_series_get, social_series_prolong, social_series_delete, SocialSeriesTools, SocialSeriesProlonger, SocialMcpAccess, MCP tools, AI agent writing a draft, SocialSlot, template week, SocialSlotsController, social_slots, SocialSlotCalendar, SocialSlotFinder, SocialSlotRelayer, findTakenAt, FreeMinute, slotKey, slot of an imported draft, same minute refused, every other week, once a month by rank, communication plan, SocialHighlight, highlights of the year, social_highlights, social_highlight_save, social_highlight_delete, SocialHighlightTools, slot instructions, withoutPost."
---

# c975L SocialBundle

> The social side of a c975L site — one site-wide list of social links, and share buttons for 20 networks, both placed anywhere as blocks, the Google reviews feed, and the site's contents posted on its networks. Replaces the former ShareButtonsBundle.

**Package:** `c975l/social-bundle` · **Namespace:** `c975L\SocialBundle\` · **Twig namespace:** `@c975LSocial` · **Translation domain:** `social`

**Key source paths** (relative to the package root):
`src/Service/ShareButtonsService.php`, `src/Twig/`, `src/Form/Block/`, `src/Controller/`, `src/Controller/Management/`, `src/Management/`, `src/Contract/`, `src/Command/ReviewsSyncCommand.php`, `src/Command/PublishCommand.php`, `src/Service/SocialPublisher.php`, `src/Entity/`, `templates/blocks/`, `templates/components/SocialLinks.html.twig`, `templates/shareButtons/`, `config/configs.json`, `config/services.yaml`, `translations/config.en.xlf`, `public/icons/`, `sass/_social-brand-colors.scss`, `sass/block-thumbs.scss`, `scaffold/assets/styles/themes/social.css`

**Related documentation:** this package's `README.md` is the exhaustive reference. The block system, the icon service and the media library it builds on live in `c975l/core-bundle`.

## Quick start

```bash
composer require c975l/social-bundle
php bin/console c975l:config:load-all
php bin/console assets:install --symlink
php bin/console c975l:scaffold:install     # copies assets/styles/themes/social.css into the app
```

Social links and share buttons need **no route, no entity and no migration**: both are stored as a
singleton UiBundle `Block`, edited from their own dashboard screens.

Customer reviews need the routes — see [Customer reviews](#customer-reviews). The publication needs
the routes and a migration too — see [Publishing on the networks](#publishing-on-the-networks).

## The two singleton features, and where their data lives

| Feature | Stored as | Edited in |
| --- | --- | --- |
| Social links | one `social_links` block | **Réseaux sociaux** (`SocialLinksCrudController`, its list one link per line: glyph, name, address linked when http(s), `social_links_field.html.twig`) |
| Share buttons settings | one `share_buttons_settings` block | **Boutons de partage** (`ShareButtonsSettingsCrudController`) |

A `Block` can normally only be created by attaching it to a page, so each screen is a small dashboard
CRUD scoped to its own kind. Both sit behind ConfigBundle's `site-role-editor` setting.

## Block kinds

| Kind | Pickable | What it does |
| --- | --- | --- |
| `social_links` | no | the singleton itself: an ordered list of `network` + `url` (rows dragged into order, their `position` dropped on submit, the array order stored), an optional rich-text intro, the icon style and the label visibility; the Google listing (`social-google-listing-url`) is appended as the last link by `social_links_with_listing()`, unless already linked |
| `social_links_display` | yes | a thin pointer dropping the same site-wide links into any page's block flow |
| `share_buttons_display` | yes | the same, for the dashboard-defined share buttons; its one field is an anchor |
| `google_reviews` | yes | the imported Google reviews left displayed, as a carousel (UiBundle's `slider` controller, 1/2/3 cards in view) with their average, the mention of the Google listing and a link to all of them; renders nothing while none is displayed |

The two `*_display` kinds **store no data of their own** — their form has no display field and their
template renders the singleton. That is the point: one list, edited once, shown wherever it is needed,
never re-entered per page.

## Rendering

```twig
{# the social links row, anywhere in a layout - footer, navbar, a page of your own #}
<twig:c975LSocial:SocialLinks/>

{# share buttons, always-manual entry point, independent of the site-wide setting #}
{{ share_buttons() }}
{{ share_buttons(['facebook', 'linkedin', 'email'], 'ellipse') }}
{{ share_buttons('main', 'circle', 'outline') }}
```

`share_buttons(networks, shape, fill, alignment, displayIcon, displayText, url, id, displayIntro)` —
`networks` defaults to `'main'` (facebook, bluesky, linkedin, pinterest, email), `shape` to `'wide'`,
`fill` to `'solid'`, `url` to the current page.

**Shape and fill are independent.** Shape is the box (`wide`, `ellipse`, `square`, `rounded`,
`circle`), fill is what paints it (`solid` brand color, `outline` ring, `minimal` icon alone,
`transparent` veil) — the 20 combinations are all reachable. They replaced a single `style` parameter
whose values are **gone, not mapped**: a call still passing one renders at the defaults.

Other Twig functions: `social_link_block()` (the singleton block), `social_link_icon()`, `social_link_label()` (the network's brand spelling, else its key capitalized),
`share_buttons_default(id, url)` (the dashboard-defined band, `url` replacing the page's address; the band's template takes it as `shareUrl`), `share_buttons_edit_url()`.

## Site-wide auto-display

Two pieces: the **Boutons de partage** screen picks the networks, their order, the shape, the fill, the
invitation line and an optional anchor; the `social-enable-share-buttons` config key (bool, `false` by
default) turns the band on for every page. The reviews have the same kind of switch, `ui-enable-reviews`
(see [Customer reviews](#customer-reviews)).

Off, the settings screen stays in the sidebar and its index says the band is off, with a link to that
config's own edit form (UiBundle's `ConfigEditUrlResolver`) for `site-role-admin`, the bar
`ConfigCrudController` states. Never hide a screen: one governing nothing yet says so itself.

The band itself is this bundle's `templates/shareButtons/default.html.twig`, and a layout includes it:

```twig
{{ include('@c975LSocial/shareButtons/default.html.twig', ignore_missing: true) }}
```

**That path is a public contract** — renaming it is a BC break. The `include` is what keeps this bundle
optional: it resolves at runtime, where a direct `share_buttons_default()` call would fail at compile
time on a site not installing it. SiteBundle's layout already carries this line, outside `<main>`.

Hovering the band as an editor raises UiBundle's floating **Editer** button, pointing at the settings
screen.

## Icons

Networks are resolved by key through UiBundle's `IconServiceInterface`, which merges every bundle's
`icons/` directory by filename. This bundle ships 37 flat single-color SVG glyphs under `public/icons/`
(Font Awesome Free 6.5.1, CC BY 4.0 — keep the attribution if you redistribute them).

- **To override one**, drop your own `public/icons/{network}.svg` in the app: the app's directory is
  read last and wins over every bundle's.
- Between bundles, the last `public/bundles/*/icons/` in alphabetical order wins, so a same-named file
  in a package sorting after `c975lsocial` silently shadows the one shipped here.
- There is no pre-colored "official logo" asset: the colored badge is CSS, inverting the black glyph to
  white over a brand-colored background. Every icon exists once.

## Styling

The links row carries `.social-links--minimal` / `--colored` / `--outline` / `--text` and each entry a
`.social-link--{network}` hook. Brand colors for both features come from
`sass/_social-brand-colors.scss`.

The share band is retuned through custom properties, each read with its shipped default as its own
fallback: `--page-share-margin-top`, `--social-share-display`, `--social-share-background`,
`--social-share-padding`, `--social-share-gap`, `--social-share-btn-width` / `-height` / `-radius` /
`-margin`, `--social-share-btn-background` / `-hover`, `--social-share-icon-filter`.

The four box tokens have a **per-variant default**, one value per shape or fill: declaring one in
`:root` collapses every variant into a single look and the dashboard's shape and fill then change
nothing visible. `scaffold/assets/styles/themes/social.css` is the catalogue of what is meant to be set
site-wide, every line shipped commented out at its default.

`sass/block-thumbs.scss` is a sheet apart, and no part of the site's look: it draws the two pickable
kinds at thumbnail size for the back-office's visual block picker, through EasyAdmin's own `--bs-*`
variables, so a site has nothing to retune there. `StylesheetProvider` serves it through
`getManagementStylesheets()` (`ui.management_stylesheet`), the management screens only — a site
wanting the same silhouettes on a public showcase page contributes the file from its own provider.

## Customer reviews

**The reviews themselves live in UiBundle** (`c975L\UiBundle\Entity\Review`, table `site_review`),
alongside what visitors write on the site: the two are the same thing seen from two sides, and only
`source` tells them apart. Moderation, the `collection` source and the `ui-enable-reviews` switch are all UiBundle's —
see the `c975l-blocks` skill. This bundle owns **the feed**: connecting a platform, pulling its
reviews in, pushing an answer back out - and the `google_reviews` block, which `ui-enable-reviews` does
not govern (that key is about what visitors write here).

| Piece | Class |
| --- | --- |
| Source contract | `Contract\ReviewsSourceInterface` (`getName()`, `isConfigured()`, `fetch()`) |
| Reply capability | `Contract\ReviewsReplySourceInterface` (adds `reply()`) |
| Normalized payload | `Model\ReviewData` |
| Google source | `Service\GoogleBusinessProfileSource`, on the v4 host through `Service\GoogleBusinessClient` (shared with `GoogleBusinessPublisher`) |
| OAuth | `Service\GoogleOAuthClient`, `Controller\GoogleOAuthController` |
| Import | `Service\ReviewSynchronizer`, `Command\ReviewsSyncCommand` |
| Reply out | `Service\ReviewReplyPublisher` |
| Display | `google_reviews` block, `Twig\GoogleReviewsExtension` (`social_google_reviews(limit)`), `templates/reviews/GoogleReviews.html.twig` |

Sources are auto-tagged by interface (`social.reviews_source`, see `c975LSocialBundle::build()`), so a
new platform is a class implementing `ReviewsSourceInterface` and nothing else.

A run upserts on `(source, external_id)`, marks a newly imported row `published` — the platform moderated
it already — never touches the status of a row it already holds (a review hidden with UiBundle's
**Displayed** switch, `Review::setDisplayed()`, stays hidden), and removes the reviews its source no longer returns (`ReviewRepository::findMissing()`),
so a review deleted on the platform goes here too. Unless the run brought nothing back at all: an empty
answer is what a revoked token or an exhausted quota looks like, and wiping the wall on one is worse
than showing it stale.

`GoogleBusinessProfileSource` hands every review over with `verified: false`: Google Maps says its
reviews are not verified, and the card's badge must not contradict it (L111-7-2).

`ReviewReplyPublisher` implements **UiBundle's** `ReviewReplyPublisherInterface`, which is how the
moderation screen reaches it without this bundle owning the screen. Its `supports()` answers false for
a review written on the site and for a source no longer connected, which is what hides the reply field.

The `ui-enable-reviews` key only governs the public side; this bundle's two Google guided projects are always listed — connecting the listing being the agency's own job
(`ROLE_SUPER_ADMIN`, the OAuth keys being `restricted` configs, its `role` key also listing
`site-role-admin` and `site-role-editor`, the three screens that parcours walks demanding one each,
all required by `GuidedProjectBuilder`), reading and displaying the reviews the site's editor. The sync command is deliberately left running while it is off, so a reactivation
shows the reviews imported meanwhile.

**Setup in the consuming app**, on top of the usual `c975l:config:load-all`:

```yaml
# config/routes.yaml — this bundle's only routes
c975l_social:
    resource: '@c975LSocialBundle/src/Controller/'
    type: attribute
```

The `Review` table travels with UiBundle — this bundle's own entities are the publication's — and the sync needs no cron
entry of its own: `Scheduler\SocialMaintenanceTaskProvider` declares it nightly, so it is in the
scaffolded `MaintenanceSchedule` as soon as the bundle is installed. The five config slugs are
`social-google-oauth-client-id`, `social-google-oauth-client-secret`,
`social-google-oauth-refresh-token`, `social-google-business-account-id` and
`social-google-business-location-id` — only the first two are typed, `/social/google/connect` writing
the rest.

**All the settings of this bundle are filed under a `social` group of its own**, not under ConfigBundle's
shared `general`. A drawer named by a bundle is labelled by that bundle: `label.group_social` in the `config`
domain, shipped in `translations/config.<locale>.xlf`. Unlabelled, the "pick a group" screen shows the raw
key. `ConfigsJsonTest::testGroupsAreEitherSharedOrLabelledByThisBundle` locks that in. Needs
`c975l/core-bundle` `^1.23`, which no longer refuses a bundle-named group, and a
`c975l:config:load-all` for rows already in the database.

Google's reviews endpoints need the Cloud project to be **allowlisted** (7-10 business days) and the
OAuth app **published in production**, or its refresh tokens expire every seven days.

The connection is started from the Google tile of **"Connexions"** (`Controller\Management\SocialConnectionsController`,
an `#[AdminRoute]` screen linked from the sidebar's "Social" submenu), which draws one tile per network, with the accounts it reaches linked to their network - the "Instagram without a Page" tile only once `social-instagram-app-id` and `social-instagram-app-secret` are set, or while an account is connected.

`Service\SameAsProvider` implements UiBundle's `SameAsProviderInterface`, so a `contact_details` block
publishes the listing (`social-google-listing-url`, a `maps?cid=…` address) and the social links in its
`sameAs` (each address once) — the property stating the site and those profiles are one business, where the block's own
`mapUrl` publishes `hasMap` and only says a map exists. Nothing is retyped into the contact form.

## Publishing on the networks

The site's contents posted on **Bluesky**, its **Facebook** Page, the **Instagram** professional
account linked to that Page and a member's **LinkedIn** profile or a LinkedIn Page they administer (`LinkedInClient`, `LinkedInPublisher`: a
self-serve app for a profile, a Community Management API app of its own for a Page, a 60-day token to connect again on a profile and renewed by `c975l:social:linkedin:refresh` on a Page, watched by `LinkedInHealthCheckProvider`), plus a
**YouTube** channel for the posts carrying a video (`YoutubeClient`, `YoutubePublisher`: the reviews' `GoogleOAuthClient`
given its own scopes and refresh token slug, watched by `YoutubeHealthCheckProvider`, `social-youtube-made-for-kids` declaring
every upload unless the post answers otherwise (`YoutubeOptionsType`, `SocialPostTarget::getMadeForKids()`), 100 uploads a day for a project, a video kept private by the channel's own settings logged as a warning), and a **Pinterest** board for the posts carrying a picture or a video (a video uploaded by `PinterestClient::uploadVideo()`, the content's picture or the default `og-image` as cover; `PinterestClient`, `PinterestPublisher`: an app on a business account, Trial access pinning for the app owner alone, and only in the sandbox (`social-pinterest-sandbox`: every call, the token exchange included, on `api-sandbox.pinterest.com`, the account reconnected after each switch, a "Sandbox" board created there when the board is picked), until Standard access is granted, one picture per pin served as a JPEG, the text's first line its title, the content's address its link; the 30-day access token and 60-day refresh token renewed nightly by `c975l:social:pinterest:refresh` (a call refreshing only an access token already over, so the two never spend the same refresh token), watched by `PinterestHealthCheckProvider`, the board picked on `SocialPinterestBoardController`), and a **TikTok** account for the posts carrying a video (`TikTokClient`, `TikTokPublisher`: an app with Login Kit and the Content Posting API's Direct Post, the video fetched by TikTok from the site (`PULL_FROM_URL`, its domain verified in the app), the caption its text; TikTok's own screen post by post, `TikTokOptionsType` on the post's screen through `PostOptionsPublisherInterface` - privacy among the account's options with none preselected, interactions off, commercial disclosure, consent - kept in `SocialPostTarget::$options` and checked before approval (`checkOptions($live)`: the account's `creator_info` asked at the approval only, never on a save; the calendar's panel links to the post's screen while they are undone; asked again just before posting, a privacy no longer offered refusing it, an interaction turned off sent off); posts private from a private account, in a sandbox of the app, until TikTok audits it; the 2-hour access token and 180-day refresh token renewed nightly by `c975l:social:tiktok:refresh`, each refresh under a lock as it kills the previous refresh token, in `prod` only (`renewsHere()`, through `ProductionGuard`, which also keeps Bluesky's and Pinterest's single-use refresh tokens and `c975l:social:publish` - unless `--force` - to production) as an imported database holds production's tokens, watched by `TikTokHealthCheckProvider`). A network declaring
`MediaRules::$videoRequired` is left out of the drafts prepared from a content and of a new post, ticked by hand once a video is added. A network implementing the empty `OnDemandPublisherInterface` is ticked by hand only: left out of the drafts, of a new post and of a series' first choices (`SocialPublisher::getDefaultNetworkNames()`) - the **Google listing** (`GoogleBusinessPublisher`, network `google`), posted on through the reviews' connection, a standard `localPosts` post of 1,500 characters in the content's language or the site's default one (`SiteLocales`), one picture as a JPEG, the content's address behind a "Learn more" button. A vertical Facebook video of 3 to 90 s goes out as a Reel (`/video_reels`) — on as soon as one of them is connected (`SocialPublisher::hasConnectedNetwork()`), no switch besides.

| Piece | Class |
| --- | --- |
| Content contract | `c975L\UiBundle\Contract\SocialContentSourceInterface`, handing out `c975L\UiBundle\Model\SocialContent`; `DatedSocialContentSourceInterface` for a content chosen by the post's planned date |
| Network contract | `Contract\NetworkPublisherInterface` (`getName()`, `isConfigured()`, `getMaxLength()`, `getMediaRules()`, `publish()`, `preview()`), `Contract\PostOptionsPublisherInterface` for choices asked post by post (`getOptionsType()`, `checkOptions()`, `withOptions()`), `Contract\OnDemandPublisherInterface` for a network ticked by hand only |
| Networks | `Service\BlueskyPublisher`, `Service\FacebookPublisher`, `Service\InstagramPublisher`, `Service\LinkedInPublisher`, `Service\YoutubePublisher`, `Service\PinterestPublisher`, `Service\TikTokPublisher`, `Service\GoogleBusinessPublisher` |
| YouTube connection | `Service\YoutubeClient`, `Controller\YoutubeOAuthController` (`/social/youtube/connect`, `/social/youtube/callback`) |
| Instagram connection without a Page | `Service\InstagramLoginClient`, `Controller\InstagramOAuthController` (`/social/instagram/connect`, `/social/instagram/callback`), `Command\InstagramRefreshCommand` (nightly, the 60-day token renewed from 30 days before its end), `Management\InstagramHealthCheckProvider`; once connected it takes over from the Page's account in `InstagramPublisher` |
| Pinterest connection | `Service\PinterestClient`, `Controller\PinterestOAuthController` (`/social/pinterest/connect`, `/social/pinterest/callback`), `Controller\Management\SocialPinterestBoardController` (the board, read from the account each time, a single one taken at once), `Command\PinterestRefreshCommand` (`c975l:social:pinterest:refresh`, nightly) |
| TikTok connection | `Service\TikTokClient`, `Controller\TikTokOAuthController` (`/social/tiktok/connect`, `/social/tiktok/callback`), `Form\TikTokOptionsType` (TikTok's choices on the post's screen, read live from `creator_info`), `Command\TikTokRefreshCommand` (`c975l:social:tiktok:refresh`, nightly) |
| Meta connection | `Service\MetaGraphClient`, `Controller\MetaOAuthController` (`/social/meta/connect`, `/social/meta/callback`), `Controller\Management\SocialMetaPageController` (the Page picked, held 10 minutes in the session) |
| LinkedIn connection | `Service\LinkedInClient`, `Controller\LinkedInOAuthController` (`/social/linkedin/connect`, `?page=1` for a Page, `/social/linkedin/callback`), `Controller\Management\SocialLinkedInPageController` (the Page picked, held 10 minutes in the session) |
| Bluesky connection | `Service\BlueskyOAuthClient` (every request through `PublicWeb::guard()`, servers over https only, the handle a domain name), `Service\Es256Signer`, `Controller\BlueskyOAuthController` (`/social/bluesky/connect`, `/social/bluesky/callback`, a transport failure flashed as `flash.bluesky_unreachable`) |
| Orchestration | `Service\SocialPublisher`, `Command\PublishCommand` (`c975l:social:publish`) |
| Stored posts | `Entity\SocialPost`, one `Entity\SocialPostTarget` per network, `Enum\SocialPostStatus` |
| Post screen | `Controller\Management\SocialPostCrudController` (`site-role-editor`), opened from the calendar, no list (`Action::INDEX` disabled, no search), every action of it coming back to the calendar |
| AI texts | `Service\SocialPostWriter` (Donovan's writer key, `social-ai-guidelines`), the template as fallback |
| Calendar | `Controller\Management\SocialCalendarController` ("Calendrier", `site-role-editor`, the one sidebar entry of the posts: its buttons open a new post, "Depuis une adresse", a series' generation, "Séries" and "Brouillons à valider", its panel "Publier"), `Service\SocialPlanner`, `assets/js/social-calendar.js` |
| Calendar feed | `Service\SocialCalendarFeed`, `Controller\SocialCalendarFeedController` (`/social/calendar/{token}.ics`, secret `social-calendar-ics-token`) |
| Shared calendar | `Service\SocialSharedCalendar` (`social-calendar-shared-feeds`, json `{"Name": "feed address"}`, read with `?own=1`, off the private network (`PublicWeb::guard()`), all feeds asked at once, 3 s timeout, 10 min in `cache.app`, failures `unreachable`/`refused` (4xx)/`invalid`/`malformed`), `Service\SocialCalendarParser` (reads only what `SocialCalendarFeed` writes, skips `X-SOCIAL-SHARED`), `Management\SocialSharedCalendarAlertProvider` (last failures, from the cache) |
| Series | `Entity\SocialSeries` (`$story` ticking each draft's story, prolongations included), `Service\SocialSeriesGenerator`, `Command\SeriesEndingCommand` (`c975l:social:series:ending`, `social-series-ending-days`), `Command\SeriesProlongCommand` (`c975l:social:series:prolong --until`, `prolong($series, $until)`), `Service\SocialSeriesDeleter` (`count()`, `delete()`: posts not gone out cancelled, gone out kept with `series` NULL, media unlinked once no `SocialMedia` references it, `null` while a post is being sent; route `social_calendar_series_delete`, GET confirms, POST `token` deletes) |
| Refusals | `Service\SocialAdminMailer` (emails `email-to`), `SocialPostCrudController::retryPost()` → `SocialPublisher::retryFailed()` |
| First comment | `Contract\FirstCommentPublisherInterface` (`comment()`, LinkedIn alone), `SocialPostTarget::$comment`, `isCommentPending()` |
| Profile reshare | `Contract\ProfileResharePublisherInterface` (`canReshare()`, `reshare()`, LinkedIn on a Page), `SocialPostTarget::$reshare`, `isResharePending()` |
| Story | `Contract\StoryPublisherInterface` (`story()`, the post's video first - `/video_stories` on Facebook, a `STORIES` container's `video_url` on Instagram - its picture otherwise, Facebook and Instagram), `SocialPostTarget::$story`, `isStoryPending()`, `SocialImageExporter::storyUrl()`, `SocialStoryComposer` (title and site's name in the theme's fonts and colours, in a band across a picture narrower than 0.6), `SocialFontProvider` (the family's TTF from Google Fonts, under `var/social-fonts`) |
| A text per network | a drafts file's `texts` (`{"bluesky": "..."}`) written on the target by `SocialDraftImporter::write()`, `text` being cut for the other networks; `textsErrors()` refuses a network not among `networks`, an empty or too long text |
| Medias per network | `SocialMedia::$network` (null for every network), `SocialPost::getMediasFor($network)`: a network's own medias replace the others there, read by `SocialPublisher::mediasOf($target)` (post, preview, story), `SocialMediaChecker` and `TikTokPublisher`'s account check, copied by `SocialPostDuplicator`; a drafts file's `medias` (`{"bluesky": "board.jpg"}`, `SocialDraftImporter::mediaPaths()`, `mediasErrors()`), the post's screen's `network` choice (`SocialMediaType`, option `networks`), the panel's list (`networks[<id>]` posted to `social_calendar_medias`, `keepForNetworks()` ignoring a network the post does not go to) |
| Deleting a post | the list, the post's page (`Action::DELETE`, hidden once gone out) and the panel (`SocialCalendarController::delete()`, route `social_calendar_delete`, refused once gone out), all through `SocialPublisher::delete()`, refused while a "Publish" holds the post's lock |
| Reposts | `Contract\RepostPublisherInterface`, `Service\BlueskyPublicReader`, the `repost` of a drafts file kept in `SocialPostTarget::getRepost()`, reposted from the post carrying its `url`, never one the account itself reposted; unticked then ticked again it stays a repost (`SocialPost::takeDroppedRepost()`), and `findPublishedTexts()` leaves it out; the permission asked at the next consent only (`BlueskyOAuthClient::canRepost()`) |
| Made for kids | `Form\YoutubeOptionsType` under YouTube's text on the post's screen, the `made_for_kids` (true or false) of a drafts file and the `madeForKids` of `social_edit`, kept in `SocialPostTarget::getMadeForKids()`, null following `social-youtube-made-for-kids`, given back when YouTube is unticked then ticked again (`SocialPost::takeDroppedMadeForKids()`), refused in a drafts file on a post not going to YouTube; `SocialPublisher::supportsMadeForKids($network)` says where it applies. A video aimed at children stays "made for kids", whatever its length |
| New comments | `Contract\CommentCountPublisherInterface` (`commentCount()`, `latestComments()` quoted in the email as `Model\PostComment` with its own `url`, `latestComments()` receiving the post's address from `commentCount()`, null when refused - the "Connections" address given instead), `Service\SocialCommentChecker`, `Command\CommentsCheckCommand` (`c975l:social:comments:check`, every three hours), `SocialPostTarget::getCommentCount()`, off while `social-comments-alert-days` is 0; a first reading counts from nothing within `SocialCommentChecker::FIRST_READING_WINDOW`, a post no longer shown throws. Not on Facebook: Meta asks a permission more for a Page post's count |
| Communication plan | `Entity\SocialSlot` (`pace`: `week`, `fortnight` from `startsOn`, `month_rank` with `rank` 1-4 or `LAST`, `month_day` with `monthDay`; `time` on the quarter hour, `slotKey` for imports, `series` prolonged on it, `instructions` for what goes out on it), `Entity\SocialHighlight` (`title`, `day`, `yearly`, `instructions`; `daysBetween()`, `SocialHighlightRepository::findBetween()`), the tone read from `social-ai-guidelines`, `Service\SocialSlotCalendar` (`occursOn()`, `occurrences()`, `slotAt()`, `clashes()`), `Service\SocialSlotFinder::free()` and `split()` (moments no post holds, `SocialPostRepository::findTakenAt()`), `Validator\FreeMinute` (class constraint on `SocialPost`: two posts never at the same minute), `Service\SocialSlotRelayer` (`countOffSlot()`, `relay()`: drafts only, read by `SocialPostRepository::findComingWithTargetsBySeries()`, their medias left unread), `Controller\Management\SocialSlotsController` (routes `social_slots` with `?slot=` or `?highlight=` for the editor below the plan, `social_slots_delete`, `social_slots_relay`, `social_slots_highlight_delete`, POST `token`) |
| Imported drafts | `Service\SocialDraftImporter`, `Command\DraftCommand` (`c975l:social:draft`), a series of mode `SocialSeriesGenerator::MODE_IMPORT`, a keyed post imported again (`SocialPost::$importKey`, `$importHash`), one whose key left the file unapproved only between the file's first and last moments (one file a month under the same title), the approved ones outside them kept and named by a note, `"media"` a path or a list of paths giving the post its pictures in order (a carousel) |
| Drafts reminder | `Command\DraftsReminderCommand` (`c975l:social:drafts:reminder`, each morning, the posts due until the day after tomorrow in draft with their networks still in draft, `DraftsReminderCommand::DAYS_AHEAD`) |
| LinkedIn reminder | `Command\LinkedInReminderCommand` (`c975l:social:linkedin:reminder`, nightly, 14 then 3 days ahead) |
| LinkedIn renewal | `Command\LinkedInRefreshCommand` (`c975l:social:linkedin:refresh`, nightly, `LinkedInClient::REFRESH_BEFORE` ahead, `--force` at once), `LinkedInClient::canRefresh()`, `needsRefresh()`, `refresh()`, a Page app alone holding a refresh token |
| Bluesky reminder | `Command\BlueskyReminderCommand` (`c975l:social:bluesky:reminder`, nightly, once per `BlueskyOAuthClient::SCOPE`) |

A bundle owning contents implements `SocialContentSourceInterface`, declared in UiBundle so it needs no
dependency on this one; both contracts are auto-tagged by interface (`social.content_source`,
`social.network_publisher`). Every `SocialPost` holds a mandatory `plannedAt` from its construction, a
draft included: there is no queue and no post without a moment. A post is prepared as a draft, one text
per network written from `social-publish-template` (`{name}` placeholders) and cut to `getMaxLength()`,
never sent on preparation. "Valider" turns its targets `approved`; `c975l:social:publish`, every 15 minutes, sends the approved
targets whose `plannedAt` has come. "Publier" sends every target not out yet at once, under a per-post lock,
and is offered on the list only. `--url` prepares a draft of a page at `--at` (the next quarter of an hour
by default), `--dry-run` never calls the AI. `SocialPublisher::prepareDrafts()` takes one moment per draft
and source keys from `getSourceChoices()` (`gallery_media` or a group `gallery_media:3`, from
`ScopedSocialContentSourceInterface`). A `DatedSocialContentSourceInterface` source is asked `getContentForDate()` for each moment, in place of `getNextContent()` and of its groups: a moment no source can fill is passed over rather than ending the batch (`SocialPublisher::hasDatedSource()`), and `SocialSeriesGenerator::prolong()` looks on past an empty stretch, up to `--until` or a year; sources without dates stop at the first empty moment. A content with neither `imagePath` nor `imageUrl` is passed over for the next one (`SocialPublisher::askContent()`, `MAX_PICTURELESS` in a row at most), in `prepareDrafts()`, `createFromSources()` - unless its `$pictured` is false, a series giving every draft its own media - and `redraw()` on a post without medias of its own; `freeContentsOf()` lists only the contents with a picture. A post written on its screen (`SocialPost::isManual()`, `SocialPublisher::createManual()`, the CRUD's
"new" with `?at=`, which the calendar's double click opens) holds a `text`, Donovan on it; each network's
text is cut from it (`SocialPostTextBuilder::cut()`), and written again by `rewriteTargets()` when the text
changes. Its `url` may be empty. A post's own pictures and videos are `Entity\SocialMedia` (Vich mapping
`social_media`, `Namer\SocialMediaNamer`, a picture rewritten as one JPEG by `Service\SocialMediaFile` from
`Listener\SocialMediaUploadListener`, which also refuses to delete a file only referenced, an upload over a
reference included, `reference` cleared on `POST_UPLOAD` only); they reach each
network as `Model\PostMedia`, those kept for it in place of the others (`SocialPost::getMediasFor()`), checked against `Model\MediaRules` by `Service\SocialMediaChecker` before
approval. `Service\SocialMediaPicker` adds the medias of UiBundle's `PickableMediaProviderInterface` libraries
(tag `social.pickable_media`, action `pickMedia`): a picture copied as the post's JPEG, a video referenced,
each keeping the content it was picked from (`SocialMedia::setSource()`), which the post holds like its own.
`Service\SocialSeriesGenerator` makes a series of drafts (one text, `SocialPostWriter::variants()`, or
the sources), every N days, some weekdays or every month (counted from the first moment, the last day of a
shorter month), keeping nothing when no draft is made; `prolong()` makes as many again after its last post,
and `c975l:social:series:ending` emails the series ending soon, once per end, each linking to its `social_calendar_series` page (an imported one to the calendar's week of its last post). On a draft from a
`BrowsableSocialContentSourceInterface` source, `SocialPublisher::redraw()`/`changeContent()` move it to
another free content and write its texts again (a post with its own text keeps it);
`Service\SocialContentStatusProvider` tells the owning bundle which contents are reserved or published,
a post's own and its medias' alike, a published one never read as reserved again.
A refused target is emailed with a retry address, which sends the failed targets only - a draft stays a
draft. A target's first comment goes right after its post on a `FirstCommentPublisherInterface` network, the post then sent without its link; a refused comment leaves the post published, `retryFailed()` sending the comment alone, and `LinkedInClient::createComment()` posts to the unversioned `/v2/socialActions` (the versioned `/rest` one answers 403 to a self-serve app) and asks again on a 404 only (the post not found yet). On a Page, a target's reshare goes out next, as the member, on their own profile (`LinkedInClient::createReshare()`, a missing id never sent again), then its story on a `StoryPublisherInterface` network (the post's first own picture or the content's, drawn 9:16 with the title and the site's name; a post without any picture unticks it, its reason kept, and the site's default `og-image` unticks it silently unless the post has a video); each refused one is sent again alone (`SocialPostTarget::isFollowUpPending()`), and its field stays on the form while it holds a text the network no longer takes. `c975l:social:draft` reads a JSON file (`at` written `Y-m-d H:i` and to come, or `Y-m-d` with `slot` naming a `SocialSlot` by its `slotKey`, its time taken that day; a post made or moved to a minute another one holds on the site or in the file refused, as `social_create` on the MCP endpoint is, `url` http or https, `PublicWeb::isAddress()`) into one series of drafts, never prolonged, `reshare` and `story` kept only where the network offers them; a post's `key` makes a new import of the file update it (unchanged left, changed back to a draft, gone out untouched), the series of the same title taken up again - a file without any key making a new one, `read()`'s `notes` saying so; a keyed file keys every post, `SocialSeriesRepository::findLastKeyedImport()` picks the series, and a keyed post to come whose key left the file is unapproved. A post's `source` (`book:12`) holds that content (`SocialPost::takeSource()`, refused when `SocialPublisher::isHeldOutside()` finds a post to come of another series holding it, the posts of the file sharing one at will, a source removed undone by `SocialPost::dropSource()`, the content's picture taken with it), `c975l:social:contents` (`SocialPublisher::freeContents()`) listing the free ones. `SocialMediaChecker` requires a media on any post with neither one nor `imageUrl`. `c975l:social:series:prolong --until=Y-m-d` prolongs the running series (or the ids given) until that day, `SocialSeriesGenerator::prolong()` making none past it; a prolongation never makes a draft in the past: on slots it goes on from `max($last, now)`, at a pace through `comingPaceMoments()` in the series' rhythm (the `ClockInterface` the generator takes); `--dry-run` counts `prolongMoments()` instead (a series with `SocialSlot`s on their free moments, `skippedMoments()` listing the minutes another post holds, said as a note, never a failure), an id unknown or imported is warned of, and so is a series the 100 rounds leave short of the day. A post carries its language (`SocialPost::$locale`, from `SocialContent::$locale`, picked on a multilingual site), which Bluesky files it under; `social-bluesky-label` self-labels every Bluesky post. `c975l:social:media:purge` frees the uploads past `social-media-retention-days`. A post with no target is never published (`SocialPost::isPublished()`), and the CRUD requires one network.
The calendar lays every post not published yet at its
`plannedAt` (`SocialPostRepository::findPlannedBetween()`); a drag changes the moment only, never the
approval. Three views, `view=week` (default), `day` and `month`, a day's date opening its day. A post gone out shows one card per run in the week - its networks sent within a quarter of an
hour of the first - and one per day in the month (`SocialCalendarController::publishedItems()`). A card's panel also orders, keeps for one network and removes the post's medias (`SocialCalendarController::medias()`,
route `social_calendar_medias`, `SocialPost::sortMedias()`, `networks[<id>]`), its refusals and confirmations in EasyAdmin's modal (`_social_calendar_dialogs.html.twig`, `say()`/`ask()` of the Stimulus controller, the reload waiting for `hidden.bs.modal`), until the post has gone out on a network
(`SocialPost::hasGoneOut()`), opens a picture in UiBundle's `c975LUi:Image:Zoom` lightbox and plays a video in its own `<dialog>`, a card showing a film glyph when `SocialPost::hasVideo()`, and saves each network's text not out yet (`SocialCalendarController::texts()`, route
`social_calendar_texts`, an empty or too long text refusing the whole save), takes dropped files (`upload()`, route `social_calendar_upload`, `SocialMedia::ACCEPTED_TYPES`), ticks the connected networks (`networks()`, route `social_calendar_networks`) - both warning of what `SocialMediaChecker` finds, without refusing - and duplicates the post to the next day (`duplicate()`, route `social_calendar_duplicate`, `Service\SocialPostDuplicator`, texts, first comments and medias copied, reshares, stories and the "made for kids" answer where the network still offers them, a draft again). A refused network, or its refused first comment, is sent again alone from the panel (`retry()`, route `social_calendar_retry`, `network` posted, `retryFailed($post, $network)`; 409 while a "Publish" holds the post, 422 when nothing was sent), the panel's changed texts saved through `texts()` first. A post's screen opened from the calendar
carries the view in `SocialCalendarController::FROM` (`calendar=week|day|month`) and comes back to it once saved. It also approves the series' coming drafts at once (`to=approve-series`,
`SocialPostRepository::findComingBySeries()`, counted by `countComingDraftsBySeries()`), a moment gone or a post refused by a
network left alone, every draft checked by `SocialMediaChecker` through `SocialPostApprover::approveAll()` - the pages'
"Valider la sélection" going through it too. Its "Voir la série" opens `SocialCalendarController::series()` (route
`social_calendar_series`, `?id=` the series; with none, the calendar's "Séries" button, the running series ending first per
`SocialSeriesRepository::findWithLastPlannedAt()`, else the one ended last; `ended` lists the others ended, last first,
folded in `.social-series-review-ended`): the coming posts side by side, approved through the same move, the drafts
checked approved together (`to=approve-picked`, a non-empty `posts[]`, the ids no longer drafts answered 422), their
networks ticked through `networks()` with `bare=1` (answered 204, no panel rendered), a video found by
`SocialPost::getVideoUrl()`, a picture or title opening the panel there (`[data-panel-card]` marks the card the panel's
answer updates, a `.social-series-review-no-image` always rendered and hidden by an `img` before it). The panel's routes
carry `view=series` from that page, `duplicate()` then answering the series' page with `?post=` the copy; a post approved
from its panel there reloads the page with `?post=` the next `.is-draft` card of the grid. `SocialCalendarController::drafts()`
(route `social_calendar_drafts`, `?until=YYYY-MM-DD`, the 5th of next month by default) lays every post coming until the
end of that day, every series mixed (`SocialPostRepository::findComingBefore()`, one gone out everywhere left out), in
the same `_social_calendar_review.html.twig` grid, a `.social-series-review-day` heading each day; its "Approve all"
(`all=1`) and "Approve the selection" (a non-empty `posts[]`) post to `approveListed()` (route
`social_calendar_drafts_approve`, `?until=` the period, the X-CSRF-Token of the move), the scope read again on the
server and approved through `SocialPostApprover::approveAll()`. Its panel's routes carry `view=drafts` and `until`,
and a post's screen opened from it carries `calendar=drafts` (`SocialCalendarController::DRAFTS`). A post's
panel names its series' previous and next coming posts (`findComingIdsBySeries()`, ordered `plannedAt, id` as
`findComingBySeries()`). A post's screen or "Prolonger" opened from it carries `calendar=series`
(`SocialCalendarController::SERIES`) and comes back to that page. `Management\SocialDraftAlertProvider` (ConfigBundle's
`AlertProviderInterface`) warns on the dashboard of the posts due within 24 hours with a network still `Draft`
(`findDraftsPlannedBetween()`), a rule per target rather than `SocialPost::getState()`, and
`c975l:social:drafts:reminder` emails each morning those due until the day after tomorrow, with their networks still in draft.

Bluesky's tile is the AT Protocol's OAuth with the site as its own confidential client: no app, no
password. The session sits in `social-bluesky-oauth-session`, the client key in `social-bluesky-oauth-key`;
the single-use refresh token is renewed under a lock, from a fresh read of the session. The key id is the
key's RFC 7638 thumbprint, and the connection only starts from the `site-url` host (Bluesky reads the
client there, so another host's key would be refused). There is no app-password fallback. The session keeps
the `SCOPE` consented to: changing `SCOPE` flags every connection as to connect again (`needsReconnection()`).

The Meta keys `social-meta-app-id` and `social-meta-app-secret` are `restricted`; the Meta tile fills
the Page, its token, the Instagram id and their names (`social-meta-page-name`, `social-meta-instagram-username`, shown and linked on the tile), an account managing several Pages picking the site's one on
"Choisir la Page" (`SocialMetaPageController::index()`). Meta gets a JPEG copy written by
`SocialImageExporter` under `public/medias/social/`, never the site's WebP; an SVG picture is first drawn as a PNG by UiBundle's `SvgRasterizer` (`ext-imagick` with SVG support), never one naming a file, an address or an entity outside itself.

LinkedIn's tile offers "Connect a profile" and "Connect a Page", both on the same `social-linkedin-client-id`: a Page's consent asks `LinkedInClient::PAGE_SCOPES`, the member read through `/v2/me` and the Pages they administer or post for as content administrator through `/rest/organizationAcls`, their names in one `/rest/organizations?ids=List(...)` call. A single Page is stored at once in `social-linkedin-organization-id` and `social-linkedin-organization-name`, several picked on "Choisir la Page LinkedIn"; connecting a profile empties both. A consent refused with `unauthorized_scope_error` says the app is the wrong one for that button.

## What the bundle already contributes

Nothing below is declared in the app: `MenuProvider` (the dashboard entries, each declaring
`site-role-editor` as the bar its own screen states, plus the "Connexions" link drawn under "Social", every entry listed whatever the site uses), `ProcedureProvider`
(the admin help procedures), `SocialGuidedProjectProvider` (the guided walk-through of each screen,
offered only to who can open it), `WhatsNewProvider`, `ImportmapProvider`, `Service\ScriptProvider`,
`Service\StylesheetProvider` (the public sheet and the back-office silhouettes both),
`Service\BlockFixtureProvider`, `Service\SocialDemoFixtureProvider` (the two Google reviews a demo
site shows, UiBundle's entity carrying this bundle's rows), `Service\SocialBlockCacheTagProvider` (the
`singleton_block_social_links` tag the `social_links_display` entry carries on top of its own), an
export/import provider per
singleton (`SocialLinksExportProvider`, `ShareButtonsSettingsExportProvider` and their import twins),
`Management\GoogleReviewsHealthCheckProvider` (one row on the health check page, saying whether the
Google connection still answers - the import and the listing's posts being what stops silently, checked whether the reviews are on or off) and
`Scheduler\SocialMaintenanceTaskProvider` (the nightly review sync and LinkedIn and Bluesky reminders, the morning drafts reminder, and the publication run every 15 minutes).

## Do not

- **Do not create an entity or a table for social links or share settings.** Both are singleton blocks;
  adding a table duplicates data the dashboard already owns.
- **Do not call `share_buttons_default()` from a layout.** Use the documented `include` with
  `ignore_missing`, or the site breaks for anyone not installing this bundle.
- **Do not rename `templates/shareButtons/default.html.twig`** — a layout elsewhere includes it by path.
- **Do not pass the old `style` argument** to `share_buttons()`. Pass `shape` and `fill`.
- **Do not re-ship a `{network}.svg` another bundle already carries** — one of the two is shadowed,
  silently, on nothing but the directory order.
- **Do not set `--network-color` in `:root`.** It is declared per network; one value paints every
  button alike.
- **Do not give the `*_display` blocks fields of their own.** They are pointers on purpose; storing a
  copy is what makes a page's links drift from the site's.
- **Do not copy Google's OAuth into another client.** `GoogleOAuthClient` takes the scope and the refresh token
  slug; a new Google API passes its own, as `YoutubeClient` does.
- **Do not retry a first comment or a reshare on any error.** A timeout after LinkedIn created it posts it twice; only a 404 (the post not found yet) is asked again, and a missing id still marks it sent.
- **Do not send failed targets with `SocialPublisher::publish()`.** It sends drafts too; a retry goes
  through `retryFailed()`.
- **Do not file a setting under a drawer without labelling it.** A `group` outside `Config::GROUPS` needs its
  `label.group_<slug>` in `translations/config.*.xlf`, in each of the locales the bundle ships, or the back office shows
  the key.
- **Do not fetch an address an editor typed or a page named with the HTTP client directly.** `PublicWeb::get()`
  keeps the server on http and https and off the private network, redirects included; a client making several
  requests goes through `PublicWeb::guard()`, as `BlueskyOAuthClient` and `SocialSharedCalendar` do.
- **Do not print a links block's `intro` with `|raw`.** It goes through `sanitize_html('c975l.rich')`, in the block
  and in its back-office preview alike.
- **Do not add a page layout to this bundle.** A satellite never ships one.
- **Do not clear `SocialMedia::$reference` before Vich has handled the old file.** `PRE_REMOVE` reads it
  to spare a file of the site's own (media library, gallery); cleared in `setFile()`, an upload deletes it.
- **Do not call `startStimulusApp()` bare in a barrel.** Each call also registers whatever the app's
  `controllers.json` enables, so a second application builds the `live` controller a second time and a
  Live Component answers twice. Join the page's one application with
  `globalThis.c975lStimulusApp ??= startStimulusApp()`.
- **Do not map a review entity of your own here.** The rows belong to UiBundle, which holds what
  visitors write on the site in the same table; a second one would split the wall in two.
- **Do not edit, delete or hide an imported review anywhere.** A review is its author's statement:
  rewriting it falsifies it, and dropping the ones that displease is what art. L111-7-2 of the French
  consumer code forbids — while the review stays published on the platform anyway. Only the public
  reply is writable, and it goes to the platform before it is stored.
- **Do not call a review platform from a page render.** Quotas are counted per call and the site must
  keep serving its reviews while the platform is down — `c975l:social:reviews:sync` runs on cron.
- **Do not add an `extra` section to the status report.** This bundle holds two back-office
  singletons and no queue of its own, so it has no figure a maintainer would act on that morning.
- **Do not raise a back-office alert on the Google connection.** `GoogleReviewsHealthCheckProvider`
  already states both failing cases, and an alert cannot call Google from a page render.
- **Do not register a `FormThemeProviderInterface` or a `BlockEditUrlProviderInterface` here.** The two
  CRUD form themes are local, passed through `Crud::addFormTheme()`; and the share band is no `Block`
  on a page, its edit url already served by `share_buttons_edit_url()`. Nothing is offered to the
  sitemap or the linkable routes either: every route is an editor-only redirection.
- **Do not make a content bundle require this one to be posted.** Implement UiBundle's
  `SocialContentSourceInterface`; the ids already posted are this bundle's to track, not the source's.
- **Do not call a network from a page render or a listener.** Posts go out from `c975l:social:publish`
  or the screen's "Publier", which keep the network's refusal on the target.
- **Do not offer "Publier" on the post's edit page.** A link does not submit the form: the text sent
  would be the saved one, not the one just corrected.
- **Do not hand a network the picture's bytes without `SocialImageExporter::bytes()`.** With
  `social-image-format` set to `square`, every network has to show the same 1080 x 1080 visual.
- **Do not change the medias of a post gone out on a network.** Removing one deletes its file and frees
  its content while a network already shows it; guard with `SocialPost::hasGoneOut()`, not the
  `published` state.
- **Do not create a `SocialPost` without a moment, nor approve on a drag.** The calendar shows every post
  at its `plannedAt`, and the planned run is the only clock; a drag moves, "Valider" approves.
- **Do not read another site's feed but through `SocialSharedCalendar`.** It asks `?own=1` and the parser
  skips `X-SOCIAL-SHARED`, which keeps two sites listing each other from looping; a dashboard provider
  reads `getKnownErrors()`, never a feed.
- **Do not hand Meta the site's WebP url.** Go through `SocialImageExporter::jpegUrl()`. It also draws the post's title and the site's name on the default `og-image` (`SocialStoryComposer::composePost()`, `SocialImageExporter::isDefaultImage()`).
- **Instagram's grid crops its tiles to 3:4.** `InstagramPublisher` frames its pictures to 4:5 and takes a reel's cover 2 s in (`thumb_offset`), which the API cannot change once published.
- **Do not make `share_buttons_display` cacheable.** Its render carries the current page's url, so the
  first page's share links would be served on every other page holding that block.
  `social_links_display` is the opposite case and is cached, the singleton's own tag added on top of
  its own - see `Service\SocialBlockCacheTagProvider`.

## An agent writing a draft

`Mcp\SocialMcpProvider` (key `social`, `McpToolProviderInterface` of c975l/core-bundle) gives the site's `/api/mcp` five tools of its own behind `site-role-editor`: `social_list` and `social_get` read the calendar (`SocialPostRepository::findPlannedBetween()`, every network's status); `social_create` writes a post through `SocialPublisher::createManual()`, `rewriteTargets()` and `addTargets()` as the post's screen does, at a moment to come, a draft, a network of videos alone refused; `social_edit` changes the text of a draft holding a text of its own (`SocialPost::hasOwnText()`), its networks' texts written again by `rewriteTargets()`, `madeForKids` answering for its YouTube video, an approved post refused. Both take a `source` (`<source type>:<id>`) the post then holds through `SocialPost::takeSource()`, checked by `SocialPublisher::findContentOf()` and `isHeldOutside()` as `SocialDraftImporter` does, its picture taken with it, so that a content an agent posted no longer reads as free. `social_change_content` ties a draft to another content of its source as its "Change the content" screen does, `SocialPublisher::changeContent()` for the one named (the content it already holds read again, a picture given to it since taken), `redraw()` when none is, an approved post refused as `social_edit` refuses it, and one `browsableSourceOf()` finds no source for. `Mcp\SocialMediaTools` gives a draft its pictures and videos as "Add from the site" does: `social_media_libraries` (`SocialMediaPicker::libraries()`, each label translated), `social_media_attach` (`SocialMediaPicker::attach()` over the paths offered for the same search, nothing added refused) and `social_media_remove` (`destroys`), an approved post or one gone out refused, `social_get` listing the medias through `SocialMediaTools::medias()`; an upload stays on the back office. Only an administrator's token approves, sends or deletes a post: the planned run only sends what was approved. `Mcp\SocialSlotTools` adds the template week under the same key: `social_slots` (each slot with the ids it meets, `SocialSlotCalendar::clashes()`, its next three moments and its instructions), `social_slot_save` (a new slot or the one given rewritten whole but its instructions, kept when not given, the entity's constraints run by the validator, a series in import mode refused), `social_slot_delete` (`destroys`), `social_plan` (`Service\SocialSlotPlan::read()`, read only: each moment of the slots up to a day with its post or `null`, the posts off the slots, `dayCount`, `SocialMediaChecker::check()` problems translated, a post with neither picture nor video (`getThumbnailUrl()`, `hasVideo()`) flagged among them, the source series on the slots with `toFill` against `SocialPublisher::freeContentsOf()`, and the `highlights` of the period with `withoutPost`, the day 92 days ahead at most) and `social_slot_relay` (`SocialSlotRelayer::relay()`); `Mcp\SocialHighlightTools` adds the highlights of the plan: `social_highlights`, `social_highlight_save` (validated as the screen's form) and `social_highlight_delete` (`destroys`); `Mcp\SocialSeriesTools` adds the series: `social_series` (each with its pace, networks, posts to come and drafts, `SocialPostRepository::countComingBySeries()` counting every series in two queries, its last moment and the slots it is prolonged on), `social_series_get` (its settings and posts to come, id, moment and state) and `social_series_prolong` (until a day, through `Service\SocialSeriesProlonger::until()`, the rounds `c975l:social:series:prolong` runs as well: drafts only, the minutes passed over said, an imported or ended series refused) and, for an administrator, `social_series_delete` (`SocialSeriesDeleter::delete()`, as the series' page deletes it, refused while one of its posts is being sent); the series' texts stay on the back office. `Mcp\SocialAdminTools` gives the administrator's gestures: `social_approve` (refused while `SocialMediaChecker::check()` finds a problem, as the calendar's `move()` does), `social_publish_now` (`SocialPublisher::publish()`), `social_delete` (`destroys`, `SocialPublisher::delete($post, true)`), and `social_settings`/`social_settings_edit`, the `social_links` and `share_buttons_settings` singleton blocks written through `SocialLinksType` and `ShareButtonsSettingsType`. `Mcp\SocialMcpAccess` holds the editor check and the strict day parsing the three classes share, the administrator's check being `McpGuard::role()` of c975l/core-bundle.
