# Changelog

## v2.53.0

Interface in twelve more languages

- Interface in Greek, Romanian, Czech, Slovak, Hungarian, Bulgarian, Croatian, Slovenian, Estonian, Latvian, Lithuanian and Icelandic, the spoken narrations staying in English, French and Spanish (01/01/2027)
- LinkedIn reminder email in English and Spanish: screen and buttons quoted under their real names (01/01/2027)
- Settings filled by a connection: button, tile and screen quoted under their real names, in every language (01/01/2027)
- Google guided project: help procedure quoted under its real title in German, Dutch, Norwegian, Swedish, Danish and Polish (01/01/2027)

## v2.52.1

CI actions up to date

- CI actions bumped: setup-php 2.41.0, codeql-action v4.39.7 (01/01/2027)

## v2.52.0

Interface in Danish and Polish

- Interface in Danish and Polish, the spoken narrations staying in English, French and Spanish (31/12/2026)

## v2.51.1

Calendar title test independent of the ICU version

- Fixed the test of the calendar's English title failing on another ICU version (31/12/2026)

## v2.51.0

Interface in seven more languages

- Interface in Italian, German, Portuguese, Dutch, Swedish, Norwegian and Finnish, the spoken narrations staying in English, French and Spanish (31/12/2026)
- Guided projects: button showing the sensitive data quoted under its real name (31/12/2026)
- French and Spanish: formal address throughout (31/12/2026)
- Calendar: title and days written in the order of each language (31/12/2026)

## v2.50.2

Imported drafts: a new file leaves the other months' posts approved

- Fixed the import of a series' next file taking back the approved posts of the former one (30/12/2026)
- Only the posts between the first and last moments of the file are withdrawn when their key left it (30/12/2026)
- Added a note naming the approved posts to come that are outside the file's period and not in it (30/12/2026)

## v2.50.1

License headers and shorter comments

- License header on every source file (30/12/2026)
- Comments: shortened, one line each, in English (30/12/2026)

## v2.50.0

YouTube: "made for kids" answered post by post

- YouTube: "made for kids" answered on each post's screen, `social-youtube-made-for-kids` being the default (28/12/2026)
- Drafts file: `made_for_kids`, true or false, for the post's YouTube video, refused without YouTube (28/12/2026)
- MCP: `made_for_kids` given by `social_get`, `madeForKids` taken by `social_edit` (28/12/2026)
- Duplicated post: "made for kids" answer kept (28/12/2026)
- YouTube unticked then ticked again: "made for kids" answer kept [Needs db update] (28/12/2026)
- Guided project of the posts: step for the YouTube choices (28/12/2026)

## v2.49.10

CI no longer failing on an outage of Codacy

- CI: upload of the coverage to Codacy no longer blocking (26/12/2026)

## v2.49.9

Contact address of the 975L Community

- Contact address of the 975L Community author given in `composer.json` (25/12/2026)

## v2.49.8

Share band given another address than the page's

- Share band: `shareUrl` given to its template, or `url` to `share_buttons_default()`, shared instead of the page's address (23/12/2026)

## v2.49.7

Instagram connection without a Page: long token asked by GET

- Instagram Login: the short token traded for the long one by `GET graph.instagram.com/access_token`, Meta refusing the POST with "Unsupported post request" (22/12/2026)

## v2.49.6

Back link to the calendar shown as a link

- Drafts review and series review: the "Calendar" back link above the title rendered by `<twig:ea:Button variant="link">` with an arrow, instead of a plain link EasyAdmin's page header painted in its text colour (22/12/2026)
- Template test: the back link to the calendar checked on both review pages (22/12/2026)

## v2.49.5

Back-office pages on EasyAdmin 5.12 components

- `easycorp/easyadmin-bundle` required at `^5.12` (22/12/2026)
- Calendar, drafts review and series review: header rendered by `<twig:ea:PageHeader>` (back link, description, period, actions) (22/12/2026)
- Calendar: day/week/month switch rendered by `<twig:ea:ToggleGroup>`, previous/today/next by `<twig:ea:ButtonGroup>` (22/12/2026)
- Series review: the other series listed in a `<twig:ea:ToggleGroup>` (22/12/2026)
- Slots: series state shown with `<twig:ea:Badge>` (22/12/2026)
- Template test kernel: Twig `HtmlExtension` registered for `html_classes()` (22/12/2026)

## v2.49.4

Composer stability settings removed

- Removed `minimum-stability: dev` and `prefer-stable` from `composer.json`, every dependency resolving to a stable release (21/12/2026)

## v2.49.3

Guided projects and shared code moved onto CoreBundle's bases

- Moved the guided projects onto CoreBundle's `AbstractGuidedProjectProvider` (19/12/2026)
- Moved the narration test onto CoreBundle's `NarrationCatalogueTestCase` (19/12/2026)
- Moved the block forms onto CoreBundle's `AbstractBlockType` (19/12/2026)
- Required `c975l/core-bundle` ^1.123 (19/12/2026)

## v2.49.2

Slots page reading the series' posts without their medias

- Slots page reading the series' posts to come with their targets only, their medias left unread (18/12/2026)

## v2.49.1

Fewer queries on the calendar and the slots

- Calendar reading the medias with each post (17/12/2026)
- Slots page counting the drafts off slot from the slots already read (17/12/2026)
- YouTube's quota and privacy told as they stand since Google's 2026 changes, no audit needed for public uploads (17/12/2026)

## v2.49.0

A draft's medias picked from the site through MCP

- `social_media_libraries`, `social_media_attach` and `social_media_remove` MCP tools, a draft taking the site's own pictures and videos as "Add from the site" does (12/12/2026)
- `social_get` lists the post's medias (12/12/2026)
- The post's medias help names the media library beside the gallery for "Add from the site" and a referenced file (12/12/2026)
- `c975l/core-bundle` required in ^1.116.0, for the media library offered to be picked (12/12/2026)

## v2.48.7

EasyAdmin 5.11 required

- `easycorp/easyadmin-bundle` ^5.11 required (12/12/2026)

## v2.48.6

A post whose picture is an SVG goes out

- `SocialImageExporter` draws an SVG picture as a PNG 1080 pixels wide before framing it, GD having no SVG decoder, unless it names a file, an address or an entity outside itself (09/12/2026)
- `c975l/core-bundle` required in ^1.115.0, for `SvgRasterizer::rasterize()` (09/12/2026)

## v2.48.5

A series passes over the contents without a picture

- A series drawing from the site's contents passes over those without a picture for the next one with one, unless it gives every draft its own media (08/12/2026)
- "Change the content" passes over the contents without a picture, unless the post has its own medias (08/12/2026)
- The communication plan counts a series' contents left among those with a picture alone (08/12/2026)

## v2.48.4

A post keeps its content's picture, a repost said as such

- `social_create`, `social_edit` and the drafts' import keep the picture of the content a post holds, shown on its card as it goes out (07/12/2026)
- A repost says whose post it shares on the drafts' cards rather than "No picture", and is no longer flagged by the plan (07/12/2026)
- The drafts' page no longer leaving a gap after a day whose series name is long (07/12/2026)

## v2.48.3

A draft reads again the content it holds

- `SocialPublisher::changeContent()` and `social_change_content` reading again the content a draft holds, to take a picture or a title changed since (05/12/2026)

## v2.48.2

A post without picture flagged by the plan

- `SocialSlotPlan` flagging a post going out with neither picture nor video among its problems (05/12/2026)

## v2.48.1

An agent changes a post's content and deletes a series

- `social_series_delete`, an administrator's agent deleting a series as its page does (05/12/2026)
- `social_change_content`, an agent tying a draft to another content of its source as its "Change the content" screen does (05/12/2026)

## v2.48.0

Posts handled from the calendar alone, a post holds its source

- Rector and PHPStan no longer pinned, the CI installing Rector in its latest release again (05/12/2026)
- `social_create` and `social_edit` take a `source`, the content the post is written from, held by it so that it no longer reads as free (05/12/2026)
- Added `SocialPublisher::findContentOf()`, a content named `<source type>:<id>`, shared by the drafts' import and the agent's tools (05/12/2026)
- The drafts' page laid in rows, each day's label upright before its cards, wrapping with them (05/12/2026)
- The communication plan simplified: one line per slot on the week, its editor opened below it by a click or "New slot", the series, highlights and tone folded (05/12/2026)
- "Posts", "Series" and "Drafts to approve" leave the sidebar, the calendar being where posts are handled (05/12/2026)
- Added "From an address" and "Series" to the calendar's buttons, and "Publish" to its panel (05/12/2026)
- Removed the posts' list and its actions (approve, take back, publish, approve the selection), the post's screen and its actions coming back to the calendar [BC-Break] (05/12/2026)
- The notice saying no network is connected moves to the calendar (05/12/2026)
- Removed `SocialPostRepository::countPlannedBefore()` [BC-Break] (05/12/2026)
- The posts' guided project walks the calendar and its panel (05/12/2026)
- The plan's guided project points at the folded highlights, its texts saying to unfold them (05/12/2026)
- The social links' list shows one link per line with its icon, name and address, a custom link's label no longer shown empty (05/12/2026)

## v2.47.0

Drafts to approve: every coming post, every series mixed, in one go

- Added the "Drafts to approve" page, every post to come until a day (the 5th of next month by default), every series mixed and those off series, grouped by day, through `social_calendar_drafts` (04/12/2026)
- Added "Approve all" and "Approve the selection" on that page, any draft of the period whatever its series, through `social_calendar_drafts_approve` (04/12/2026)
- Added the page to the sidebar, the calendar's header and the calendar's guided project (04/12/2026)
- Added `SocialPostRepository::findComingBefore()` (04/12/2026)
- A post's screen and the panel opened from the drafts' page come back to it (04/12/2026)
- The cards and the panel's overlays of the series' page moved to `_social_calendar_review.html.twig` and `_social_calendar_overlays.html.twig`, shared with the drafts' page and the calendar (04/12/2026)
- Rector 2.9.3 and PHPStan 2.4.0, the queries ordered through `SortDirection` (04/12/2026)
- A social link typed without its scheme gets `http://` (04/12/2026)

## v2.46.0

Communication plan with instructions and highlights, Instagram token

- Rector and PHPStan pinned in require-dev to the versions checked on every c975L bundle, Rector no longer installed by the CI (04/12/2026)
- Added the instructions of a slot, on its form, its cell of the week and `social_slot_save` [Needs db update] (04/12/2026)
- Added `SocialHighlight`, the highlights of the year, on the plan screen and through `social_highlights`, `social_highlight_save` and `social_highlight_delete` [Needs db update] (04/12/2026)
- The "Template week" screen becomes the "Communication plan", showing the highlights and the tone (04/12/2026)
- `c975l:social:plan` and `social_plan` give the highlights of the period, flagging those without a post, and each slot's instructions (04/12/2026)
- OpenSSF Scorecard run weekly, its badge in the README (04/12/2026)
- Instagram Login's token exchange posts the token in its body and the renewal sends it as a parameter, Instagram refusing it in a header (04/12/2026)

## v2.45.2

CI actions bumped, Dependabot grouped in one pull request

- CI actions bumped: checkout v7.0.1, setup-php 2.40.0, setup-python v7.1.0 (04/12/2026)
- Dependabot groups the action updates in one monthly pull request (04/12/2026)

## v2.45.1

Security policy, CI actions pinned by SHA

- Added `SECURITY.md`, vulnerabilities reported privately through GitHub (03/12/2026)
- CI actions pinned by SHA, kept up to date by Dependabot (03/12/2026)

## v2.45.0

Posts approved, sent and deleted by an admin's agent, social settings

- Added `social_approve`, `social_publish_now`, `social_delete`, `social_settings` and `social_settings_edit` for administrators (`Mcp\SocialAdminTools`) (30/11/2026)
- Requires `c975l/core-bundle` ^1.107 for `McpGuard` (30/11/2026)
- Tests use `expectExceptionMessageIsOrContains()`, `expectExceptionMessage()` being deprecated in PHPUnit 13 (01/12/2026)

## v2.44.3

Failed publish run logs its reason

- A failed run of `c975l:social:publish` logs its reason (30/11/2026)
- The private address redirect test redirects over https (30/11/2026)

## v2.44.2

Markdown lint allows the centred README banner

- `.markdownlint.json` allows only the `p` and `img` elements the centred banner uses (23/11/2026)

## v2.44.1

README banner centred, showcase film shown

- The contents of the README shown as a plain list again under its reference (23/11/2026)
- README banner centred, the showcase film's poster under the links, opening its YouTube video (23/11/2026)
- README support tip moved under its "Why" section (23/11/2026)

## v2.44.0

Series prolonged from now, README opened on a short overview

- A series ended a while ago is prolonged from now, never in the past (23/11/2026)
- Added a `ClockInterface` argument to `SocialSeriesGenerator` [BC-Break] (23/11/2026)
- Added `c975l:social:plan` and the `social_plan` MCP tool, the coming moments of the template week with their post or left empty (23/11/2026)
- Added `SocialSlotPlan` and `SocialPublisher::freeContentsOf()` (23/11/2026)
- Added a `SocialSlotPlan` argument to `SocialSlotTools` [BC-Break] (23/11/2026)
- The series page leaves unchecked the drafts its link sets aside (`?aside=`) (23/11/2026)
- `c975l:social:series:prolong` also prolongs the ended series tied to a slot (23/11/2026)
- Added a `SocialSlotRepository` argument to `SeriesProlongCommand` [BC-Break] (23/11/2026)
- Added `SocialPublisher::countsFreeContents()` (23/11/2026)
- README opened on a short overview for humans, the reference folded below it (23/11/2026)

## v2.43.0

Template week and series on the MCP endpoint

- Added `social_slots`, `social_slot_save`, `social_slot_delete` and `social_slot_relay` MCP tools for the template week (23/11/2026)
- `social_create` refuses a network taking videos alone (23/11/2026)
- Added `SocialPublisher::getNetworkNamesWithoutVideo()` (23/11/2026)
- Changed `SocialMcpProvider`'s editor check and day parsing into `SocialMcpAccess` [BC-Break] (23/11/2026)
- Added `social_series`, `social_series_get` and `social_series_prolong` MCP tools for the series (23/11/2026)
- Changed the rounds of `c975l:social:series:prolong` into `SocialSeriesProlonger`, shared with the MCP endpoint [BC-Break] (23/11/2026)
- Added `SocialPostRepository::countComingBySeries()` (23/11/2026)
- Instagram publishes again a container Meta does not find yet past FINISHED (23/11/2026)

## v2.42.1

Network's own pictures shown by c975l:social:draft

- `c975l:social:draft` shows each network's own pictures after the others (21/11/2026)

## v2.42.0

Template week of slots, medias kept for one network

- Added `SocialMedia::$network`: a media kept for one network replaces the others there, chosen on the post's screen and in the calendar's panel [Needs db update] (21/11/2026)
- Added `"medias"` to imported drafts, a network's own pictures (21/11/2026)
- Changed the calendar's alerts and confirmations into EasyAdmin's modal, the page reloading once it is closed (21/11/2026)
- Added `SocialSlot` and the "Template week" screen: slots every week, every other week, or once a month by rank or by date [Needs db update] (21/11/2026)
- Added slots to series: a series tied to slots is prolonged on them, a minute another post holds skipped and said (21/11/2026)
- Added `"slot"` to imported drafts, the slot's time taken on the day given (21/11/2026)
- Added the refusal of two posts at the same minute on the site: at import, from the MCP endpoint, on the calendar's drop and on the post's screen (`FreeMinute`), a copy and a prolongation passing over a minute held (21/11/2026)
- Added "Move the drafts back onto the slots" for a series whose slot moved (21/11/2026)

## v2.41.2

Bluesky discovery and shared feeds kept off the private network

- `BlueskyOAuthClient`: every server asked off the private network (`PublicWeb::guard()`) and over https, the failures flashed short (21/11/2026)
- `SocialSharedCalendar`: the shared feeds are read off the private network (21/11/2026)

## v2.41.1

php-http/discovery plugin allowed in Composer

- `php-http/discovery` plugin allowed in `allow-plugins` instead of disabled (21/11/2026)

## v2.41.0

Carousels in imported drafts, social tools on the MCP endpoint

- Added a list of pictures to the "media" of an imported draft, going out in its order as a carousel or several images (21/11/2026)
- `SocialMcpProvider`: an agent lists and reads the posts, writes a draft and corrects its text, with the rights of its token's account (21/11/2026)
- `php-http/discovery` plugin declared disabled in `allow-plugins`, so `composer qa` no longer stops on its prompt (21/11/2026)

## v2.40.1

TikTok review requirements in the README

- Changed the TikTok steps: the app icon matches the site's favicon, the demonstration shows the full address on every screen (20/11/2026)

## v2.40.0

Comment addresses and drafts reminder two days ahead

- Added `PostComment::$url`, each new comment quoted in the email with its own address on Bluesky, Instagram and YouTube, to answer or delete it there (18/11/2026)
- Added `BlueskyPublicReader::webUrl()` (18/11/2026)
- [BC-Break] `CommentCountPublisherInterface::latestComments()` takes the post's address as `$postUrl` (18/11/2026)
- Changed the drafts reminder to the posts due until the day after tomorrow, each with its networks still in draft (18/11/2026)
- Added `DraftsReminderCommand::DAYS_AHEAD` (18/11/2026)

## v2.39.0

Google listing posts in the site's language

- Fixed the Google listing posts filed as English: a content without language goes out in the site's default one (17/11/2026)
- [BC-Break] `GoogleBusinessPublisher` takes `SiteLocales` (17/11/2026)

## v2.38.0

Google listing shown among the social links

- Added `social_links_with_listing()`: the Google listing from `social-google-listing-url` appended as the last social link, unless already linked (17/11/2026)
- Added `SocialLinkExtension::CACHE_TAG`, carried by the `social_links` block and dropped when the listing url changes (17/11/2026)
- [BC-Break] `SocialLinkExtension` takes the `ConfigServiceInterface` (17/11/2026)
- The back-office preview of the social links shows the Google listing last, outside the dragged rows (17/11/2026)
- Fixed the listing published twice in `sameAs` when also typed among the links (17/11/2026)

## v2.37.0

Google connection checked while the reviews are off

- The health check of the Google connection runs whether the reviews are on or off, the listing's posts going through it (17/11/2026)
- [BC-Break] `GoogleReviewsHealthCheckProvider` no longer takes the `ConfigServiceInterface` (17/11/2026)

## v2.36.0

Posts on the Google listing, ticked by hand only

- Added `GoogleBusinessPublisher`: posts on the Google listing connected for the reviews, with one picture and a "Learn more" button (17/11/2026)
- Added `OnDemandPublisherInterface`: a network left out of drafts, new posts and a series' first choices, ticked by hand only (17/11/2026)
- Added `SocialPublisher::getDefaultNetworkNames()`, the networks a series form ticks first (17/11/2026)
- [BC-Break] `GoogleBusinessProfileSource` takes the new `GoogleBusinessClient`, shared with the listing's posts (17/11/2026)
- Added the AI writing rule of the Google listing: no link, no phone number, no hashtag (17/11/2026)
- Added the `google` icon and brand colour, for the listing's badge on the calendar (17/11/2026)
- Added the step "Post on the listing" to the guided project of the Google connection (17/11/2026)
- Added `PostMedia::onContent()`, the content with the post's own picture, shared by Pinterest and the Google listing (17/11/2026)
- Requires `doctrine/orm` ^3.8, the repository tests writing their schema through DBAL's editor (17/11/2026)

## v2.35.0

Series deleted from the back-office, ended ones listed

- Added "Delete the series" on the series' page: confirmed, its posts not gone out cancelled, those gone out kept outside any series (13/11/2026)
- Added `SocialSeriesDeleter`, the series' media removed once no post shows it (13/11/2026)
- Added the step "Delete the series" to the guided project of the series (13/11/2026)
- The series' page lists the ended series, folded, with their end date (13/11/2026)
- The menu's "Series" opens the series ended last when none is running (13/11/2026)
- Added the step "Find an ended series" to the guided project of the series (13/11/2026)

## v2.34.1

CI replay runs the other PHP versions in parallel

- `bin/ci.sh`: tests on the other PHP versions run in parallel with `composer qa`, each in its own copy, its log shown only on failure (12/11/2026)
- `bin/ci.sh`: identical in every bundle, the versions printed are those of the binaries `composer qa` runs (12/11/2026)

## v2.34.0

New comments quoted by email, audit fixes for tokens and publishing

- The email of the new comments quotes their text and author, five per post at most (12/11/2026)
- [BC-Break] Added `CommentCountPublisherInterface::latestComments()`, implemented on Bluesky, Instagram and YouTube (12/11/2026)
- Added `instagram_business_manage_comments` to Instagram Login's scopes and `youtube.force-ssl` to YouTube's (12/11/2026)
- A text a connection may not read says to connect the network again, with the "Connections" address (12/11/2026)
- Meta's tokens sent in a header, its token exchanges in POST, never in a logged address (12/11/2026)
- A post TikTok, LinkedIn or Facebook accepted is never marked failed by a later error (12/11/2026)
- A post accepted without its id takes no first comment nor reshare (12/11/2026)
- Added `ProductionGuard`: Bluesky's and Pinterest's refresh tokens are only spent in `prod`, like TikTok's (12/11/2026)
- `c975l:social:publish` sends no planned post outside `prod`, unless given `--force` (12/11/2026)
- A monthly series prolonged keeps the day of its first post (12/11/2026)
- Added `SocialSeriesRepository::findFirstPlannedAt()` (12/11/2026)
- Google reviews seen twice in one run remove no missing review, the author's name and avatar bounded to their columns (12/11/2026)
- Each network's sending flushed at once, so a killed process never posts it again (12/11/2026)
- The JPEG copies and fonts written to a temporary file then renamed (12/11/2026)
- A network the site does not use gives a skipped health check row instead of none (12/11/2026)
- A Google outage is a warning in the YouTube and Google reviews health checks, no longer an error (12/11/2026)
- Third-party text escaped in the back-office flashes (12/11/2026)
- A post gone out can no longer be deleted from the list or by a batch (12/11/2026)
- The media purge keeps the references (gallery photos) (12/11/2026)
- The Google connection's flashes translated in the `social` domain, a failed reconnection putting back the working one (12/11/2026)
- A media's text alternative bounded to 255 characters (12/11/2026)
- `c975l:social:series:ending` no longer announces series finished long ago (12/11/2026)
- `SocialPostWriter` sizes its answer's ceiling to the texts asked, a cut answer dropped (12/11/2026)
- Every string column carries its `Assert\Length`, checked by `CodeRulesTest` (12/11/2026)
- Requires `c975l/core-bundle` `^1.90` (12/11/2026)

## v2.33.1

Instagram: a media not available yet is published again

- An Instagram post or story Meta says is not available yet past processing is published again (09/11/2026)

## v2.33.0

The site's default image goes out with the post's title

- The site's default `og-image` goes to Facebook, Instagram and Pinterest with the post's title and the site's name (09/11/2026)
- Added `SocialStoryComposer::composePost()`: a post's picture 4:5 or square with its title (09/11/2026)
- Added `SocialImageExporter::isDefaultImage()`, shared with the stories (09/11/2026)

## v2.32.0

Video pins on Pinterest, calendar out of EasyAdmin's prose

- Added `PinterestClient::uploadVideo()`: a post's video is pinned on Pinterest, the content's picture as cover (05/11/2026)
- The calendar and the series page stay out of EasyAdmin 5.9's prose, their pictures kept in their cards (05/11/2026)
- A series card shows three lines of the post's text (05/11/2026)
- A collection entry under the pointer is tinted with the theme's primary colour (05/11/2026)
- Changed the buttons' colors to EasyAdmin 5.9's `color` prop, EasyAdmin required in ^5.9 (05/11/2026)

## v2.31.0

Email each morning for posts due in draft

- Added `c975l:social:drafts:reminder`: the posts due within 24 hours in draft emailed each morning (05/11/2026)
- Changed the drafts alert's window to a calendar day, its hour kept across a clock change (05/11/2026)

## v2.30.1

Instagram: reels with a real cover, pictures framed for the grid

- A reel's cover is taken 2 s into the video (05/11/2026)
- A picture goes to Instagram framed to 4:5 (05/11/2026)
- A framed picture never falls under the lowest ratio asked (05/11/2026)
- A story's title cut by its post ends with three dots (05/11/2026)

## v2.30.0

Stories carry the post's title and the site's name

- Added `SocialStoryComposer`: a story's picture carries the post's title and the site's name (05/11/2026)
- Added `SocialFontProvider`: the theme's TTF from Google Fonts, kept under `var/social-fonts` (05/11/2026)
- Added `ThemeColor`: `rgb()` theme colours read beside hex ones (05/11/2026)
- The site's default `og-image` unticks a story (05/11/2026)
- A picture filling the screen takes its texts in a band (05/11/2026)

## v2.29.2

Delete a post from its panel or page, a text per network in imports

- A drafts file's `texts` gives a network its own text (03/11/2026)
- The calendar's panel and the post's page delete a post not gone out (03/11/2026)
- Added `SocialPublisher::delete()`: deleting a post is refused while it is being sent (03/11/2026)
- A post deleted from its page goes back to the calendar or series it was opened from (03/11/2026)

## v2.29.1

Instagram without a Page: tile shown once its keys are set

- The "Instagram without a Page" tile only shows once its keys are set or an account is connected (03/11/2026)

## v2.29.0

Bluesky reposts, comment alerts, Instagram without a Page

- Added `RepostPublisherInterface`: a drafts file's `repost` shares another account's post on Bluesky (03/11/2026)
- Added `BlueskyPublicReader`, reading public posts with no token (03/11/2026)
- Bluesky asks to repost at the next consent, older connections staying valid (03/11/2026)
- Added `CommentCountPublisherInterface` on Bluesky, Instagram and YouTube (03/11/2026)
- Added `c975l:social:comments:check` and `social-comments-alert-days`: new comments by email [Needs db update] (03/11/2026)
- `BlueskyPublisher`'s constructor takes `BlueskyPublicReader` as its fifth argument (03/11/2026)
- Guided project: being told of new comments (03/11/2026)
- A post just out counts its first comments as new (03/11/2026)
- A repost's screen and panel say its text is never sent (03/11/2026)
- A repost unticked then ticked again stays a repost [Needs db update] (03/11/2026)
- A repost looks only for the account's own post (03/11/2026)
- `findPublishedTexts()` leaves reposts out (03/11/2026)
- An unchanged drafts file keeps its posts approved (03/11/2026)
- Bluesky reconnection reminders follow the base scope (03/11/2026)
- Added `InstagramLoginClient`, `InstagramOAuthController` and the "Instagram without a Page" tile [Needs db update] (03/11/2026)
- Added `c975l:social:instagram:refresh` and `InstagramHealthCheckProvider` (03/11/2026)
- `InstagramPublisher`'s constructor takes `InstagramLoginClient` as its second argument (03/11/2026)
- `SocialConnectionsController`'s constructor takes `InstagramLoginClient` as its last argument (03/11/2026)
- Added `MetaGraphClient::requestAt()` (03/11/2026)
- An HTML page from Meta ends as a refusal, whatever its status (03/11/2026)
- A transport error on Meta's calls no longer shows the token (03/11/2026)
- `InstagramHealthCheckProvider` says nothing once the token is emptied (03/11/2026)
- `c975l:social:draft`'s help names `repost` (03/11/2026)
- Guided project: connecting Instagram without a Page (03/11/2026)

## v2.28.1

Custom logos keep their proportions, CI on PHP 8.5 and 8.6

- CI runs the tests on PHP 8.5 and 8.6 besides the quality job on 8.4 (03/11/2026)
- `bin/ci.sh` runs the tests on each other PHP version installed locally (03/11/2026)
- `bin/ci.sh`: lizard unpinned, as in the CI (03/11/2026)
- `ci.yml`: lizard comment corrected (03/11/2026)
- Custom logos keep their proportions in the social links (03/11/2026)
- `bin/ci.sh`: Composer states why a PHP version failed to resolve (03/11/2026)

## v2.28.0

Series choosing their contents by each post's planned date

- `SocialPublisher` asks a `DatedSocialContentSourceInterface` for the post's planned date (02/11/2026)
- Added `SocialPublisher::hasDatedSource()` (02/11/2026)
- `prepareDrafts()` and a series written from a text pass over a moment without content when a dated source is asked (02/11/2026)
- `SocialSeriesGenerator::prolong()`: a dated series goes on past a stretch without content, up to `--until` or a year (02/11/2026)
- A dated source goes first at equal recency (02/11/2026)
- A series written by the AI asks its texts once a first draft exists (02/11/2026)
- A dated prolongation stops when the AI gives no text (02/11/2026)
- `SocialPublisher::redraw()` asks a dated source for the post's planned date (02/11/2026)
- `help.social_series_sources`: a content tied to a date (02/11/2026)
- README and skill: the dated source (02/11/2026)
- Requires `c975l/core-bundle` ^1.86.3 (02/11/2026)

## v2.27.0

TikTok: 2-hour access tokens and rotating refresh tokens

- `TikTokClient::refresh()`: under a lock, the config read again behind it (02/11/2026)
- `TikTokClient`'s constructor takes `LockFactory` and the environment (02/11/2026) [BC-Break]
- Added `TikTokClient::renewsHere()`: the tokens renewed in `prod` only (02/11/2026)
- `TikTokClient`: an access token refreshed a minute before it ends (02/11/2026)
- A token answer not saying its lifetimes counts 2 hours and 180 days (02/11/2026)
- `c975l:social:tiktok:refresh`: the first failing night still mailed with 2-hour tokens (02/11/2026)
- `TikTokHealthCheckProvider`: an error past 36 hours without renewal (02/11/2026)
- Config descriptions, README and skill: the new lifetimes (02/11/2026)
- Requires `c975l/core-bundle` ^1.86.2 (02/11/2026)

## v2.26.1

Corrected stale ci.sh comment

- Corrected `bin/ci.sh` comment and message: vendor follows composer.lock, no symlinks (02/11/2026)

## v2.26.0

LinkedIn: the token of a Page renewed on its own

- Added `c975l:social:linkedin:refresh`, nightly, three weeks before the token ends, `--force` to renew at once (02/11/2026)
- `LinkedInClient`: the refresh token LinkedIn hands a Page app kept, added `canRefresh()`, `needsRefresh()`, `refresh()`, `refreshExpiresAt()` (02/11/2026)
- Added configs `social-linkedin-refresh-token` and `social-linkedin-refresh-token-expires-at`, a connection handing none emptying them (02/11/2026) [Needs `c975l:config:load-all`]
- `LinkedInClient`'s constructor takes `ConfigValueWriter` before `$statusDelay` (02/11/2026) [BC-Break]
- `SocialLinkedInPageController`: the refresh token carried through the Page picked (02/11/2026)
- The flash of a Page connected gives the refresh token's end, added `LinkedInClient::connectedUntil()` (02/11/2026)
- A token answer not saying its lifetime counts 60 days (02/11/2026)
- Removed the temporary message of v2.25.3 (02/11/2026)
- The emails, the tile and the guided project no longer say 60 days for a Page (02/11/2026)

## v2.25.3

LinkedIn: whether the app gets a refresh token, said at the connection

- `LinkedInClient::connect()`: the lifetime of a refresh token LinkedIn hands, the token itself not kept (02/11/2026)
- `LinkedInOAuthController`: a temporary message when there is one, none otherwise (02/11/2026)

## v2.25.2

Pages and images read on the public web alone, intros sanitized

- `PublicWeb`: `SocialPageReader` and `SocialImageExporter` read http and https only, through `NoPrivateNetworkHttpClient`, redirects included (01/11/2026)
- `SocialLinks.html.twig` and its back-office preview: the intro printed through `sanitize_html('c975l.rich')` rather than `|raw` (01/11/2026)
- `SocialLinkEntryType::url`: `SafeUrl` (01/11/2026)
- `SocialPost::$url`: `Assert\Url` http and https (01/11/2026)
- `SocialPageReader`: an `og:url` or `og:image` no post may hold ignored (01/11/2026)
- `SocialPageReader`: an address no post may link to refused before it is read (01/11/2026)
- `c975l:social:draft`: a `url` not http or https refuses the file (01/11/2026)
- Added `PublicWeb::isAddress()` (01/11/2026)
- Requires `c975l/core-bundle` ^1.85.0, `symfony/http-client` and `symfony/validator` (01/11/2026)

## v2.25.1

Imported drafts: a source shared by several posts of the file

- Imported drafts: several posts of a file sharing a source (31/10/2026)
- Imported drafts: a source refused only when held by a post to come of another series (31/10/2026)
- Added `SocialPublisher::isHeldOutside()` (31/10/2026)

## v2.25.0

Imported drafts updated rather than made twice, series prolonged until a day

- Imported drafts: a post given a `key` imported again rather than twice [Needs db update] (31/10/2026)
- Imported drafts: a changed keyed post updated and taken back to a draft, one gone out never touched (31/10/2026)
- Imported drafts: the series of the same title taken up when the file gives a key, a new one otherwise (31/10/2026)
- Imported drafts: a keyed post gone by left as it is rather than refusing the file (31/10/2026)
- Imported drafts: a post imported before keys existed taking its key (31/10/2026)
- Imported drafts: an unchanged picture kept on update rather than copied again (31/10/2026)
- Imported drafts: a keyed file gives every post a key (31/10/2026)
- Imported drafts: a keyed post whose key left the file taken back to a draft (31/10/2026)
- Imported drafts: the series made with keys taken up rather than a later keyless one (31/10/2026)
- Imported drafts: a post's `source` ("book:12") holds that content as a series' draft does, never offered again (31/10/2026)
- Imported drafts: a source already held or gone out lately refused, a source dropped freeing its content (31/10/2026)
- Imported drafts: a post naming a source goes out with its own picture alone (31/10/2026)
- Media required on any post with neither a picture nor a content's one (31/10/2026)
- Added `c975l:social:contents`: the contents still free in each source, as an imported draft names them, in a table or as JSON (31/10/2026)
- Added `c975l:social:series:prolong --until=YYYY-MM-DD`: the series prolonged until that day, none past it (31/10/2026)
- `series:prolong --dry-run` counts the drafts to come, unknown or imported ids warned of (31/10/2026)
- `series:prolong` warns when its rounds run out before the day (31/10/2026)
- Added `SocialSeriesGenerator::prolongMoments()`, `prolong()` taking the day no draft goes past (31/10/2026)

## v2.24.1

Posts: the medias checked once uploaded

- Fixed the post's save: its medias checked once uploaded, a new video no longer read as missing (31/10/2026)
- Post's screen: the medias headed by their file's name, the texts by their network's name (31/10/2026)
- Fixed the "videos only" message: no longer naming YouTube alone (31/10/2026)

## v2.24.0

TikTok: posts' videos on a TikTok account

- Added `TikTokPublisher`: the post's video on the connected TikTok account, fetched from the site (31/10/2026)
- Added `TikTokClient` and `TikTokOAuthController`: the TikTok connection, on "Connections" (31/10/2026)
- Added `PostOptionsPublisherInterface`: a network's own choices post by post, checked before approval [Needs db update] (31/10/2026)
- Added `TikTokOptionsType`: TikTok's privacy, interactions, disclosure and consent on the post's screen (31/10/2026)
- Added `c975l:social:tiktok:refresh`: the TikTok tokens renewed nightly (31/10/2026)
- Added `TikTokHealthCheckProvider`: a TikTok connection no longer renewed (31/10/2026)
- Added the "Connect TikTok" guided project (31/10/2026)
- Added the TikTok choices step to the posts' guided project (31/10/2026)
- Calendar panel: a link to the post's screen while TikTok's choices are undone (31/10/2026)
- Added `ConfigValuesTrait`: the network clients' config reading shared (31/10/2026)
- `OAuthStateTrait::callbackConnection()`: the OAuth callbacks' refusal and failure handling shared (31/10/2026)
- README: the TikTok app, its sandbox and its audit, step by step (31/10/2026)

## v2.23.3

Pinterest: the steps from Trial to Standard access

- README: the steps from Trial to Standard access, the video and the form Pinterest asks for (31/10/2026)

## v2.23.2

Pinterest: the sandbox trades its own tokens

- Fixed Pinterest sandbox: the token exchange sent there too (31/10/2026)
- Pinterest sandbox: reconnecting asked after each switch (31/10/2026)

## v2.23.1

Pinterest: the sandbox for an app with Trial access

- Added `social-pinterest-sandbox`: calls sent to `api-sandbox.pinterest.com`, tokens excepted (31/10/2026)
- `PinterestClient::boards()`: a "Sandbox" board created in an empty sandbox (31/10/2026)

## v2.23.0

Stories: the post's video goes out as a story

- `StoryPublisherInterface::story()`: the post's video passed, sent before any picture (30/10/2026)
- Facebook: a video story in the reel's phases, on `/video_stories` (30/10/2026)
- Instagram: a video story as a `STORIES` container with its `video_url` (30/10/2026)
- Post's screen, README, skill: a story takes the video first (30/10/2026)
- Added `SocialSeries::$story`: "Also as a story" on a series, ticked on each draft and prolongation (30/10/2026)
- UPGRADE: `social_series.story` migration (30/10/2026)

## v2.22.0

Pinterest: posts pinned on a board

- Added `PinterestClient`: OAuth of a business account, its boards and its pins (30/10/2026)
- Added `PinterestPublisher`: one picture per pin, the text's first line as title, the content's address as link (30/10/2026)
- Added `PinterestOAuthController` (`/social/pinterest/connect`, `/social/pinterest/callback`) and `SocialPinterestBoardController` (30/10/2026)
- Added `c975l:social:pinterest:refresh`: tokens renewed nightly, a refusal emailed on fixed days (30/10/2026)
- Added `PinterestHealthCheckProvider`: missing board, renewal stopped, connection ended (30/10/2026)
- Added configs `social-pinterest-*` (30/10/2026)
- Connections: Pinterest tile, with its account, its board and the button to pick it (30/10/2026)
- `SocialPostWriter`: Pinterest's writing rules (30/10/2026)
- Guided project, README, skill: Pinterest connection (30/10/2026)
- Added `ApiRefusal`: a network's refusal read from its body, shared by LinkedIn, YouTube and Pinterest (30/10/2026)
- Instagram, Pinterest: a preview writes no JPEG copy (30/10/2026)
- `LinkedInReminderCommand`: days left counted by `DaysLeftTrait` (30/10/2026)
- Added `OAuthStateTrait`: the OAuth state shared by the Meta, LinkedIn, YouTube and Pinterest connections (30/10/2026)
- Pick screens of Meta, LinkedIn and Pinterest share one card template (30/10/2026)

## v2.21.2

Social links: Apple Podcasts, Deezer and Podcast networks added

- Social links: Apple Podcasts, Deezer and Podcast networks added (30/10/2026)
- Added `social_link_label()`: a network's name as its brand writes it (30/10/2026)
- README, skill: new networks, `social_link_label()` (30/10/2026)

## v2.21.1

Series' panel opens the next draft once a post is approved

- Series' page: a post approved from its panel opens the next draft's panel (29/10/2026)
- Calendar: a post to open with the page that is gone said (29/10/2026)
- Guided project, README, skill: next draft after an approval (29/10/2026)

## v2.21.0

Calendar gathers the posts of the sites sharing its accounts

- Added config `social-calendar-shared-feeds`: other sites' calendar feeds, as json (29/10/2026)
- Added `SocialSharedCalendar`: feeds asked at once with a short timeout, kept in cache (29/10/2026)
- Shared calendar: an address refused said apart from a feed down (29/10/2026)
- Added `SocialCalendarParser`: minimal reader of the bundle's own iCalendar feed (29/10/2026)
- Calendar: other sites' posts greyed and read-only, opening on their site (29/10/2026)
- Calendar: feeds left unread said under the legend (29/10/2026)
- Added `SocialSharedCalendarAlertProvider`: feeds left unread on the dashboard (29/10/2026)
- Calendar feed: other sites' posts added, `?own=1` for its own posts only (29/10/2026)
- Calendar feed: networks as `CATEGORIES` (29/10/2026)
- Guided project, help, README, skill: shared calendar (29/10/2026)
- Added `google_reviews` block: displayed Google reviews as a carousel, with their average and source (29/10/2026)
- Added `GoogleReviewsExtension` (`social_google_reviews()`) and `GoogleReviewsCacheInvalidationListener` (29/10/2026)
- `ReviewSynchronizer`: status of an already imported review left untouched (29/10/2026)
- Google reviews imported as not verified (29/10/2026)
- Block gallery: Google reviews showcase (29/10/2026)
- Guided project, help, README, skill: Google reviews block, hiding a review (29/10/2026)
- Google reviews carousel: controls from UiBundle's `Slider/_controls.html.twig` (29/10/2026)
- Added `GoogleBusinessProfileSource::LISTING_URL` (29/10/2026)
- `share_buttons_display` block: missing anchor tolerated (29/10/2026)
- Spanish: Google reviews called "opiniones" throughout (29/10/2026)
- Requires `c975l/core-bundle` ^1.80.1 (29/10/2026)

## v2.20.1

Dashboard warns of drafts due, series posts open the panel

- Added `SocialDraftAlertProvider`: posts due within 24 h with a network in draft (29/10/2026)
- Added `SocialPostRepository::findDraftsPlannedBetween()` (29/10/2026)
- Calendar panel: previous and next post of the series (29/10/2026)
- Series page: picture or title opens the post's panel (29/10/2026)
- Series page: post without any picture says so (29/10/2026)
- Series page: duplicate comes back to the series (29/10/2026)
- Series page: posts at the same moment ordered by id (29/10/2026)
- Guided projects: series step opening a post's panel, texts updated (29/10/2026)
- README, skill: draft alert, series panel (29/10/2026)

## v2.20.0

LinkedIn posts on a Page, reshares and stories added

- LinkedIn: posts on a Page through a Community Management API app, configs `social-linkedin-organization-id` and `-name` (28/10/2026)
- LinkedIn tile: "Connect a profile" and "Connect a Page" buttons (28/10/2026)
- Added screen "Choisir la Page LinkedIn", `SocialLinkedInPageController` (28/10/2026)
- LinkedIn: Pages of an administrator or content administrator, names read in one call (28/10/2026)
- LinkedIn: wrong app for the button said on the callback (28/10/2026)
- LinkedIn health check reconnects a Page through its own consent (28/10/2026)
- Added `ProfileResharePublisherInterface`: a Page's post reshared on the member's profile [Needs db update] (28/10/2026)
- Added `StoryPublisherInterface`: the post's picture as a Facebook or Instagram story [Needs db update] (28/10/2026)
- Added `SocialImageExporter::storyUrl()`, picture framed 9:16 (28/10/2026)
- Story unticked on a post without any picture (28/10/2026)
- Refused reshare or story sent again alone, `SocialPostTarget::isFollowUpPending()` (28/10/2026)
- Retry screen and email list every refused follow-up (28/10/2026)
- Reshare field kept on the form while it holds a text (28/10/2026)
- JSON drafts take `reshare` and `story` (28/10/2026)
- Duplicated post keeps reshare and story where the network offers them (28/10/2026)
- Guided projects: reshare and story steps, Page app in the LinkedIn prerequisites (28/10/2026)
- Social links block: intro translatable per locale (28/10/2026)
- README, skill: LinkedIn Page, reshare, story (28/10/2026)

## v2.19.5

Calendar feed links each event to its post

- Calendar feed: event links to the back-office calendar with the post's panel open, link repeated in the description (28/10/2026)

## v2.19.4

Calendar panel sends a refused network again

- Calendar panel: "Republier" sends a refused network again alone, route `social_calendar_retry` (28/10/2026)
- Calendar panel: a refused first comment says so, its button sending the comment only (28/10/2026)
- Calendar panel: texts corrected saved before the retry (28/10/2026)
- Calendar panel: a retry sending nothing answered 422 with its reason (28/10/2026)
- Calendar panel: card state follows the panel (28/10/2026)
- Calendar panel: failed badge lists its networks through a translation (28/10/2026)
- `SocialPublisher::retryFailed()` takes an optional network (28/10/2026)
- Guided projects: calendar panel step mentions the retry (28/10/2026)
- README, skill: calendar retry (28/10/2026)

## v2.19.3

Bluesky asks to reconnect when its permissions are out of date

- Bluesky tile: warning when connected before the current permissions (28/10/2026)
- Added command `c975l:social:bluesky:reminder`, nightly, once per permissions list (28/10/2026)
- Bluesky session keeps the scope asked for, not the server's answer (28/10/2026)
- Bluesky session writes share one lock, marking a disconnected session doing nothing (28/10/2026)
- Guided projects: Bluesky reconnection step added (28/10/2026)
- README: publishing first, screenshots, screen names in English (28/10/2026)

## v2.19.2

Series ending email links to the series page

- Series ending email: each series links to its page, imported ones to the calendar (27/10/2026)
- Series ending email: body text points at the series page (27/10/2026)

## v2.19.1

Series page approves the drafts checked, reached from the menu

- Menu: "Séries" opens the running series ending first (27/10/2026)
- Series page: drafts checked approved together by "Valider la sélection" (27/10/2026)
- Series page: "Tout sélectionner" follows the drafts checked (27/10/2026)
- Series page: selection hidden under the "Validés" filter (27/10/2026)
- Series page: help text under the title (27/10/2026)
- Calendar move: `approve-picked`, ids no longer drafts answered 422 (27/10/2026)
- `SocialSeriesRepository::findWithLastPlannedAt()` ordered by last moment (27/10/2026)
- Series page: an id named but unknown stays a 404 (27/10/2026)
- Guided projects: series review step points at the menu, selection step added (27/10/2026)

## v2.19.0

Series page reads a series' coming posts side by side

- Calendar: series page, its coming posts side by side (27/10/2026)
- Series page: posts approved one by one, networks ticked on their badges (27/10/2026)
- Series page: filters to approve, approved, all - all when none is left (27/10/2026)
- Series page: other series still running a click away (27/10/2026)
- Calendar panel: "Voir la série" opens the series page (27/10/2026)
- Post screen and "Prolonger" opened from the series page come back to it (27/10/2026)
- Calendar networks: `bare=1` answers 204 without the panel (27/10/2026)
- Added `SocialPost::getVideoUrl()` (27/10/2026)
- Guided projects: series review step, panel and prolong steps updated (27/10/2026)

## v2.18.3

LinkedIn first comment sent through /v2

- LinkedIn: first comment sent through the unversioned `/v2/socialActions` (26/10/2026)

## v2.18.2

Calendar panel enlarges pictures and plays videos

- Calendar panel: pictures opened in UiBundle's lightbox (25/10/2026)
- Calendar panel: videos played over the page, from the keyboard too (25/10/2026)
- Calendar panel: Escape over a zoom keeps the panel open (25/10/2026)
- Calendar: a film glyph on a card a video goes with (25/10/2026)
- Added `SocialPost::hasVideo()` (25/10/2026)
- Guided projects: panel step mentions the zoom (25/10/2026)
- Requires `c975l/core-bundle` ^1.79.2 (25/10/2026)

## v2.18.1

Calendar panel actions share their checks and request

- Calendar panel: actions share one role, token and post check (25/10/2026)
- Calendar panel: requests sent through one JS helper (25/10/2026)
- Publish command: failure line extracted (25/10/2026)
- Dry run: target without network or content previewed by `previewTarget()` (25/10/2026)
- Draft importer: missing keys defaulted once (25/10/2026)

## v2.18.0

LinkedIn first comment, imported drafts, calendar panel actions

- LinkedIn: a first comment per post, the post then sent without its link card (25/10/2026) [Needs db update]
- Added `FirstCommentPublisherInterface` (25/10/2026)
- A refused first comment leaves the post published, retried alone (25/10/2026)
- LinkedIn: a first comment asked again on a 404 only (25/10/2026)
- Added command `c975l:social:draft`, importing a JSON file as a series of drafts (25/10/2026)
- Imported series are not prolonged, their ending announced (25/10/2026)
- Added command `c975l:social:linkedin:reminder`, nightly, 14 then 3 days ahead (25/10/2026)
- Calendar panel: files dropped added to the post's medias (25/10/2026)
- Calendar panel: networks ticked and saved (25/10/2026)
- Calendar panel: "Dupliquer" copies the post to the next day (`SocialPostDuplicator`) (25/10/2026)
- Calendar panel: media problems warned after a drop or networks saved (25/10/2026)
- Calendar panel: Escape typed in a field keeps it open (25/10/2026)
- Post language: `SocialPost::$locale`, picked on a multilingual site (25/10/2026) [Needs db update]
- Bluesky: post filed under its language (25/10/2026)
- Added config `social-bluesky-label`, a self-label on every Bluesky post (25/10/2026)
- Bluesky: videos allowed in the OAuth scope, Bluesky to connect again (25/10/2026)
- Facebook: a Reel's file sent to Meta rather than fetched (25/10/2026)
- Removed `MetaGraphClient::uploadHosted()` (25/10/2026) [BC-Break]
- Meta: reel upload sends its length and closes the file (25/10/2026)
- Guided projects: calendar networks step, first comment step, panel description (25/10/2026)
- Requires `c975l/core-bundle` ^1.79 and `symfony/intl` (25/10/2026)

## v2.17.1

Connections help no longer lists the networks

- Connections: help text no longer names the networks receiving posts (25/10/2026)

## v2.17.0

YouTube channel joins the networks, Facebook posts Reels

- YouTube: videos uploaded on the connected channel, a vertical one under three minutes becoming a Short (25/10/2026)
- YouTube: connection from its tile of "Connexions", the channel's name linked (25/10/2026)
- Added configs `social-youtube-oauth-refresh-token`, `social-youtube-channel-id`, `social-youtube-channel-title` and `social-youtube-made-for-kids` (25/10/2026)
- YouTube: the text's first line is the title, the rest the description, cut in bytes (25/10/2026)
- YouTube: `YoutubeHealthCheckProvider` reports a refused refresh token (25/10/2026)
- YouTube: left out of drafts prepared from a content and of new posts (25/10/2026)
- Media rules: `videoRequired`, a post without a video refused alone (25/10/2026)
- Facebook: a vertical video of 3 to 90 s goes out as a Reel (25/10/2026)
- Facebook: a Reel answered without success stays in error (25/10/2026)
- `GoogleOAuthClient` takes the scope and the refresh token slug (25/10/2026)
- `GoogleOAuthClient::exchangeCode()` returns both tokens (25/10/2026) [BC-Break]
- `MetaGraphClient::VERSION` holds the Graph version (25/10/2026)
- AI writer: YouTube style, title line then description (25/10/2026)
- Guided project: "Connecter YouTube" (25/10/2026)

## v2.16.0

Calendar panel corrects each network's text in place

- Calendar: each network's text corrected and saved in the panel (25/10/2026)
- Calendar: "Écran complet" button at the top of the panel (25/10/2026)
- Calendar: a post's screen opened from it comes back to the view it was opened from once saved (25/10/2026)
- Calendar: "Ajouter depuis le site" and "Changer le contenu" keep the way back to the calendar (25/10/2026)
- Calendar: refusals written with each locale's colon (25/10/2026)
- Posts list: sorted by planned moment, opening on the page of the last post gone by (25/10/2026)
- Guided project: calendar gains a "Corriger les textes" step (25/10/2026)

## v2.15.0

Social links dragged into the order they render in

- Social links: rows dragged into order, the order stored (23/10/2026)
- Social links: the preview follows the dragged order (23/10/2026)
- Guided project: the links step tells the rows can be reordered (23/10/2026)

## v2.14.0

Calendar gains a day view, Connections link the accounts reached

- Calendar: "Jour" view, a day's heading opening it from the week and the month (22/10/2026)
- Connections: the accounts reached shown and opened in a new tab (Bluesky, Facebook Page, Instagram) (22/10/2026)
- Added configs `social-meta-page-name` and `social-meta-instagram-username`, filled by "Connecter Meta" (22/10/2026)
- "Connecter Meta" no longer blocked when the name configs are not loaded yet (22/10/2026)
- Calendar: "Jour" button opens today when the period shown holds it (22/10/2026)
- Calendar: month's date link narrowed to its text, the rest of the day's band double-clickable (22/10/2026)
- Calendar: the day view's heading is no longer a link (22/10/2026)
- Connections: an unnamed Instagram account labelled by the controller (22/10/2026)
- Connections: Meta tile says to reconnect after renaming the Instagram account (22/10/2026)
- Guided project: calendar and connections steps tell the day view and the accounts shown (22/10/2026)

## v2.13.1

Posts list's Edit and Delete shown as icons

- Posts list: Edit and Delete icon-only, like the post's own actions (21/10/2026)
- Edit and Delete icons drawn by `EasyAdminActionHelper::iconOnlyDefaults()` (21/10/2026)
- Posts screen help names the icons (21/10/2026)
- Guided project: the approve and edit steps name their icons (21/10/2026)
- Required c975l/core-bundle ^1.72.2 (21/10/2026)

## v2.13.0

Meta connection picks the site's Page among the account's

- "Connecter Meta": an account managing several Pages picks the site's on "Choisir la Page", each shown with its linked Instagram account (21/10/2026)
- `MetaGraphClient::connect()` returns every Page the account manages, `social-meta-page-id` no longer read before the connection (21/10/2026)
- Added `SocialMetaPageController`, storing the Page picked (21/10/2026)
- Pages held ten minutes at most in the session (21/10/2026)
- Up to 100 Pages listed per account (21/10/2026)
- "Choisir la Page" shows each Page's ID (21/10/2026)
- Flash when a Page pick cannot be saved (21/10/2026)
- Guided project: the Meta connect step tells the Page and Instagram access and the Page pick (21/10/2026)

## v2.12.4

Calendar panel approves a whole series at once

- Calendar panel: "Valider la série" approves the series' coming drafts (21/10/2026)
- Calendar cards taller, their networks shown in the week when there is room (21/10/2026)
- Calendar cards tell their state by background and glyph (21/10/2026)
- Calendar legend of the four states (21/10/2026)
- Guided project: the panel step tells the series approval (21/10/2026)
- Guided project: the series' generate step names "Valider la série" (21/10/2026)
- Added `SocialPostApprover`, shared by the list's selection and the series approval (21/10/2026)

## v2.12.3

Back-office screens drawn with EasyAdmin 5.7 components

- Requires `easycorp/easyadmin-bundle` ^5.7 (14/10/2026)
- Custom actions no longer add the `btn` classes EasyAdmin already sets (14/10/2026)
- Back-office screens drawn with EasyAdmin Twig components (14/10/2026)
- Requires `symfony/ux-twig-component` ^2.32|^3.0 (15/10/2026)
- Back-office warnings announced as status, not alerts (15/10/2026)
- Search and filter icon buttons named for screen readers (15/10/2026)
- Template tests render EasyAdmin's components for real (15/10/2026)

## v2.12.2

Calendar shows one card per run of a post gone out

- Calendar week: a post gone out shows one card per run, a network sent later getting its own (13/10/2026)
- Calendar month: a post gone out keeps one card per day (13/10/2026)
- Guided project: the calendar's panel step tells "Ajouter depuis le site" and "Changer le contenu" (13/10/2026)
- UPGRADE: the 2.12.1 note, `social_media` columns and core-bundle 1.64 (13/10/2026)

## v2.12.1

Calendar panel shows the post's medias, reordered and removed

- Calendar panel: the post's medias, dragged into another order or removed (13/10/2026)
- Calendar panel: "Ajouter depuis le site" and "Changer le contenu" (13/10/2026)
- A media picked from a content holds it (`SocialMedia::$sourceType`, `$sourceId`) (13/10/2026) [Needs db update]
- A post gone out on a network keeps its medias (13/10/2026)
- A content gone out stays published when a later post reserves it (13/10/2026)
- Bluesky: the server's nonce read before every upload (13/10/2026)
- Guided project: the calendar's panel step tells the medias (13/10/2026)
- Requires c975l/core-bundle 1.64 (13/10/2026)

## v2.12.0

Series prolonged, calendar feed and post content changed

- Series kept and prolonged (`SocialSeries`), each post linked to it (09/10/2026) [Needs db update]
- "Prolonger la série" makes as many drafts again after its last post (09/10/2026)
- `c975l:social:series:ending`, nightly, emails the series ending soon (09/10/2026)
- New config `social-series-ending-days` (09/10/2026)
- Series: every N days, some days of the week or every month, a month keeping its day (09/10/2026)
- Series: no draft made keeps neither the series nor its media (09/10/2026)
- "Changer le contenu" moves a draft to another free content and writes its texts again (09/10/2026)
- `SocialContentStatusProvider` tells the owning bundle which contents are reserved or published (09/10/2026)
- Refusals emailed to `email-to` with a retry page sending the failed targets only (09/10/2026)
- Calendar iCal feed at a secret address (09/10/2026)
- New config `social-calendar-ics-token` (09/10/2026)
- Calendar cards laid out without style attributes (CSP) (09/10/2026)
- Share buttons: Mastodon (Share₂Fedi) and a "copy link" button (09/10/2026)
- Share buttons: Blogger, Buffer, Delicious, Evernote, Skype, StumbleUpon, VK, WordPress and Xing removed (09/10/2026) [BC-Break]
- Social links: Buffer, Delicious, Evernote, Skype and StumbleUpon removed, to delete from existing blocks (09/10/2026) [BC-Break]
- Meta login asks `business_management`, for Pages held through a business portfolio (09/10/2026)
- Guided projects: calendar feed, prolonging a series and changing a post's content (09/10/2026)
- Requires c975l/core-bundle 1.60.2 (09/10/2026)

## v2.11.1

Series guided project walks through the text step

- "Générer une série" guided project: a step for the text (06/10/2026)

## v2.11.0

Every post planned on the calendar, slots and hourly run removed

- Status colours: draft red, approved green, published grey, failed orange with ⚠ (05/10/2026)
- Publication slots removed (`SocialSchedule`, `SocialScheduleCrudController`, `--slot`) (05/10/2026) [BC-Break] [Needs db update]
- Hourly run and `social-publish-interval-hours` removed, with "Préparer maintenant", "Préparer 7 brouillons", `--force` and `--drafts` (05/10/2026) [BC-Break]
- `SocialPost::$plannedAt` mandatory, a draft included; the queue is gone (05/10/2026) [BC-Break] [Needs db update]
- `c975l:social:publish` sends the approved posts due, `--planned` removed; `--url` takes `--at` (05/10/2026) [BC-Break]
- A post is always prepared as a draft; the four `social-*-publish-mode` configs and `NetworkPublisherInterface::isAutomatic()` removed (05/10/2026) [BC-Break]
- Calendar: every post at its moment, a drag moves it without approving it, a day of the month as drop zone (05/10/2026)
- Calendar panel approves a post or takes it back to a draft (05/10/2026)
- "Depuis une adresse" asks for the moment of the draft (05/10/2026)
- `SocialPublisher::prepareDrafts()` takes one moment per draft and source keys (05/10/2026) [BC-Break]
- Posts written on their screen: "Nouvelle publication", a text with Donovan cut to each network, an optional address (05/10/2026) [Needs db update]
- Calendar: a double click on a coming moment writes a post planned there (05/10/2026)
- Facebook and LinkedIn post without a link when the post has none (05/10/2026)
- `{slot}` placeholder renamed `{extra}` (05/10/2026) [BC-Break]
- AI texts read `ui-ai-assistant-writer-*`, requires c975l/core-bundle 1.53 (05/10/2026)
- Photos and videos on a post (`SocialMedia`, Vich mapping `social_media`), a picture stored once as a JPEG (05/10/2026) [Needs db update]
- `NetworkPublisherInterface::getMediaRules()`, `publish()`/`preview()` take the post's medias (05/10/2026) [BC-Break]
- Several pictures or a video sent on Bluesky, Facebook, Instagram (carousel, Reels) and LinkedIn (multiImage, Videos API) (05/10/2026)
- Medias checked against each network's rules on saving, the approval refused while one does not suit (05/10/2026)
- `c975l:social:media:purge`, nightly, and new config `social-media-retention-days` (05/10/2026)
- "Générer une série": drafts at a steady pace from one text, the AI (`SocialPostWriter::variants()`) or the sources (05/10/2026)
- "Valider la sélection" batch action (05/10/2026)
- "Ajouter depuis le site": pictures and videos of other bundles' libraries (`PickableMediaProviderInterface`, GalleryBundle 1.25) added to a post (05/10/2026)
- Instagram and LinkedIn videos waited for until processed, up to five minutes (05/10/2026)
- Calendar: `social-calendar:create` event, cancelable, before a new post opens (05/10/2026)
- Requires `imagine/imagine` and `vich/uploader-bundle` directly (05/10/2026)
- An upload over a referenced media no longer deletes the site's file (05/10/2026)
- "Valider la sélection" checks EasyAdmin's batch CSRF token (05/10/2026)
- A post with no network is a draft, neither published nor purged (05/10/2026)
- A post requires at least one network (05/10/2026)
- "Publications" counted among the unused features while empty (05/10/2026)
- Guided project "Générer une série de publications" (05/10/2026)
- Guided texts of the posts brought up to date (05/10/2026)

## v2.10.0

LinkedIn, the publications calendar and planned posts

- New "Connexions" screen (`SocialConnectionsController`), one tile per network, replacing the three "Connecter" links (03/10/2026)
- OAuth callbacks land on "Connexions" (03/10/2026)
- `social-publish-enabled` removed: publishing starts once a network is connected (03/10/2026) [BC-Break]
- `social-bluesky-app-password` removed: Bluesky connects through OAuth only (03/10/2026) [BC-Break]
- Bluesky connection refused on a host other than `site-url`'s (03/10/2026)
- Bluesky client key id is its RFC 7638 thumbprint (`Es256Signer::thumbprint()`) (03/10/2026)
- LinkedIn profile publishing (`LinkedInClient`, `LinkedInPublisher`, `LinkedInOAuthController`) (03/10/2026)
- New configs `social-linkedin-*` (03/10/2026)
- `LinkedInHealthCheckProvider` warns before the 60-day access expires (03/10/2026)
- New `approved` status, "Valider pour le prochain créneau" and "Retirer de la file" actions (03/10/2026)
- New `SocialPost::$plannedAt` and its "Prévue le" field (03/10/2026) [Needs db update]
- `c975l:social:publish --planned`, run every 15 minutes, sends the planned posts due (03/10/2026)
- `c975l:social:publish --drafts=N` and "Préparer 7 brouillons" action (03/10/2026)
- `--drafts` refuses `--dry-run` (03/10/2026)
- `--dry-run` never calls the AI (03/10/2026)
- A planned draft leaves its slot to the queue (03/10/2026)
- New `SocialPlanner`, the queue rule shared by the slots and the calendar (03/10/2026)
- New "Calendrier" screen (`SocialCalendarController`), drag-and-drop planning (03/10/2026)
- A draft prepared for a calendar slot shows on it and is not prepared twice (03/10/2026)
- New `SocialPostWriter`, network texts written by the site's AI (03/10/2026)
- New config `social-ai-guidelines` (03/10/2026)
- New config `social-image-format` (03/10/2026)
- New management stylesheet `public/css/management.min.css` (03/10/2026)
- "Publications", "Créneaux de publication" and "Boutons de partage" always listed, saying when off (03/10/2026)
- `MenuProvider`, `ShareButtonsSettingsCrudController`, `BlueskyPublisher`, `SocialPostCrudController`, `SocialPublisher` and `SocialImageExporter` constructors changed (03/10/2026) [BC-Break]
- Guided projects "Connecter le profil LinkedIn" and "Planifier vos publications sur le calendrier" (03/10/2026)
- Guided connection projects point at their tile's "Connecter" button (03/10/2026)
- Guided project "Connecter le compte Bluesky" opens on "Connexions" (03/10/2026)
- Guided project "Relire et publier" walks "Prévue le", "Envoyer sur", "Préparer 7 brouillons" and "Valider" (03/10/2026)
- Guided project "Créneaux de publication" ordered before "Relire et publier" (03/10/2026)
- `SocialGuidedProjectProvider` takes an `UrlGeneratorInterface` (03/10/2026) [BC-Break]
- Bluesky connection without "site-url" shows its error instead of a 500 (03/10/2026)
- Translation files sorted (03/10/2026)

## v2.9.2

Connection links drawn under the Social submenu

- "Connecter Google", "Connecter Meta" and "Connecter Bluesky" drawn under "Social" instead of "Avancé" (02/10/2026)

## v2.9.1

Requires the published core-bundle 1.49.2

- Requires `c975l/core-bundle` ^1.49.2 (01/10/2026)

## v2.9.0

Publication slots, and Bluesky connected without a password

- New `SocialSchedule` entity and "Créneaux de publication" screen (`SocialScheduleCrudController`): a time, contents, networks and a text per slot (30/09/2026)
- `SocialMaintenanceTaskProvider` declares one task per enabled slot, `c975l:social:publish --slot=<id>` (30/09/2026)
- `SocialPublisher::prepareSlot()`, `getSourceChoices()` and `getNetworkNames()` (30/09/2026)
- The interval run stands aside while a slot is enabled (30/09/2026)
- `SocialPostRepository::findSourceIds()` takes the networks (30/09/2026)
- `{slot}` placeholder in `social-publish-template` (30/09/2026)
- Sources implementing `ScopedSocialContentSourceInterface` may be narrowed to some of their groups (30/09/2026)
- `SocialPublisher`, `PublishCommand` and `SocialMaintenanceTaskProvider` take `SocialScheduleRepository` (30/09/2026) [BC-Break]
- Requires `c975l/core-bundle` ^1.50 (30/09/2026)
- Needs a migration for the `social_schedule` table (30/09/2026)
- "Connecter Bluesky" through the AT Protocol's OAuth (`BlueskyOAuthClient`, `BlueskyOAuthController`) (30/09/2026)
- New `Es256Signer`, ES256 signing with openssl alone (30/09/2026)
- New configs `social-bluesky-oauth-session` and `social-bluesky-oauth-key` (30/09/2026)
- Readme: connecting Bluesky and a Facebook Page with its Instagram account, step by step (30/09/2026)
- `BlueskyPublisher` posts through the OAuth session, the app password as fallback (30/09/2026)
- `BlueskyPublisher` takes `BlueskyOAuthClient` (30/09/2026) [BC-Break]
- Guided projects "Régler les créneaux de publication" and "Connecter le compte Bluesky" (30/09/2026)
- Guided step "Ouvrir les publications" names the publication slots (30/09/2026)

## v2.8.5

Requires Doctrine ORM 3.7 for its SortDirection enum

- Requires `doctrine/orm` ^3.7 (25/09/2026)
- `SocialPost` targets are ordered with `SortDirection::Ascending` (25/09/2026)

## v2.8.4

Connection guided projects list their three roles

- The README opens on its bundle page, tutorials, block kinds and live demo with its back-office (25/09/2026)
- The license badge links to `main`, the branch `master` became (25/09/2026)
- The Google and Meta connection guided projects list their three roles, checked by `GuidedProjectBuilder` (25/09/2026)
- Rector turns Symfony, Doctrine and Sensio annotations into attributes (25/09/2026)

## v2.8.3

Network credentials count as features, publications aren't creatable

- Google, Bluesky and Meta credential settings are flagged as features (25/09/2026)
- The "Publications" screen is no longer creatable (25/09/2026)

## v2.8.2

CI runs on setup-python v6

- CI runs on `actions/setup-python` v6 (25/09/2026)

## v2.8.1

Share buttons share the page's current address

- Share buttons share the page's current address, not the rendered one (24/09/2026)

## v2.8.0

Posts the site's contents on Bluesky, Facebook and Instagram

- **The site's contents are posted on Bluesky, Facebook and Instagram at the interval it sets** (23/09/2026) [Needs db update] [Needs `c975l:config:load-all`]
- `social-publish-enabled`, `social-publish-interval-hours` and `social-publish-template` settings (23/09/2026)
- Bluesky, Meta and per-network publish mode settings (23/09/2026)
- `NetworkPublisherInterface`, auto-tagged, for a network of the site's own (23/09/2026)
- Contents come from UiBundle's `SocialContentSourceInterface`, auto-tagged (23/09/2026)
- `SocialPost` and `SocialPostTarget` entities (23/09/2026)
- `c975l:social:publish` command, scheduled hourly (23/09/2026)
- "Publications" screen to review, prepare and publish posts (23/09/2026)
- "Publier" is offered on the list only (23/09/2026)
- A per-post lock keeps a double click from posting twice (23/09/2026)
- "Connecter Meta" link and its OAuth routes (23/09/2026)
- "Connecter Meta" keeps a `social-meta-page-id` filled beforehand (23/09/2026)
- `SocialImageExporter` writes the JPEG copies Meta downloads (23/09/2026)
- `social-posts` and `social-meta-connect` guided projects (23/09/2026)
- `c975l-social` skill covers the publication (23/09/2026)
- Requires `symfony/lock` and `ext-gd` (23/09/2026)
- Requires `c975l/core-bundle` `^1.33.0` (23/09/2026)

## v2.7.10

The Social section says the share buttons are off, instead of saying nothing

- **The sidebar keeps a share buttons entry when `social-enable-share-buttons` is false, linking to the switch itself** (12/09/2026)
- `MenuProvider` reads the switch through one `shareButtonsEnabled()` (12/09/2026)
- `MenuProvider::getLinks()` no longer drops every link when the reviews are off (12/09/2026)
- `label.share_buttons_disabled`, `label.info_share_buttons_disabled` and `narration.share_buttons_disabled` in the three locales (12/09/2026)
- `MenuProvider` resolves the switch url once per request (12/09/2026)
- `ManagementTargetsTest` checks the disabled link's `ConfigCrudController` target (12/09/2026)

## v2.7.9

The Stimulus barrel test ignores the barrels' comments

- `StimulusAppSharingTest` reads the barrels stripped of their `//` comments (12/09/2026)

## v2.7.8

phpmd leaves the toolchain, and the Stimulus barrels share one application

- **`phpmd` leaves `composer qa`, the CI and `bin/ci.sh`** (12/09/2026)
- `phpcs` forbids the debug calls and `eval()` phpmd used to report (12/09/2026)
- `controllers.js` and `controllers-admin.js` share one Stimulus application instead of starting their own (12/09/2026)
- `StimulusAppSharingTest` checks every barrel calls `startStimulusApp()` once (12/09/2026)
- `phpstan.dist.neon` drops the `phpDoc.parseError` ignore (12/09/2026)
- `c975l-social` forbids a bare `startStimulusApp()` in a barrel (12/09/2026)
- Requires `c975l/core-bundle` `^1.30.1` (12/09/2026)

## v2.7.7

PHPStan reports calls to deprecated code

- **PHPStan loads `phpstan-deprecation-rules`** (11/09/2026)
- `phpstan/phpstan` moves to `require-dev` (11/09/2026)
- The CI and `bin/ci.sh` no longer install `phpstan` themselves (11/09/2026)
- `phpunit.xml.dist` sets `DOCTRINE_DEPRECATIONS=trigger` (11/09/2026)
- `ShareButtonsExtension`'s cache comment names `Block::__serialize()` (11/09/2026)
- Requires `c975l/core-bundle` `^1.29` (11/09/2026)

## v2.7.6

Narrations ship in Spanish and every catalogue is checked for gaps

- **`CatalogueCompletenessTest` checks every catalogue against the French one** (10/09/2026)
- Narrations ship in Spanish (11/09/2026)
- `NarrationCatalogueTest` checks the Spanish narrations too (11/09/2026)
- Requires `c975l/core-bundle` `^1.28` (11/09/2026)

## v2.7.5

The Social menu section declares an icon

- **The *Social* section carries a `fas fa-share-nodes` icon** (09/09/2026)
- `eslint.config.mjs` declares `sessionStorage` as a browser global (09/09/2026)
- README files the menu entry under the *Social* section, not *Management* (09/09/2026)

## v2.7.4

The CI runs mess and lizard like composer qa does

- **The CI now runs `mess` and `lizard`** after `rector` (08/09/2026)
- `lizard` is pinned to `1.17.31` in the CI and in `bin/ci.sh` (08/09/2026)
- `bin/ci.sh` installs `phpmd` and prints the two new tools' versions (08/09/2026)

## v2.7.3

composer qa runs lizard and the suite fails on a notice

- **`composer qa` now runs `lizard`** after `mess`, at Codacy's thresholds (07/09/2026)
- `mess` prints the rule under each file it names (07/09/2026)
- `mess` reports how many files PDepend could not parse (07/09/2026)
- `phpunit.xml.dist` now fails on a PHP notice (07/09/2026)
- `audit-deps` and the `lizard` scripts get their `scripts-descriptions` entry (07/09/2026)

## v2.7.2

Social settings get a drawer of their own

- **The seven settings leave the *Général* drawer for a *Réseaux sociaux* one** (04/09/2026) [Needs `c975l:config:load-all`]
- New `translations/config.{en,es,fr}.xlf`, holding `label.group_social` (04/09/2026)
- `c975l/core-bundle` is now required in `^1.23` instead of `^1.21` (04/09/2026)
- New `ConfigsJsonTest::testGroupsAreEitherSharedOrLabelledByThisBundle`, failing on a bundle-named drawer left unlabelled (04/09/2026)

## v2.7.1

The social_links_display block is cached on the singleton's tag

- **The `social_links_display` block is now cached**, the singleton's tag on top of its own (03/09/2026)
- **New `SocialBlockCacheTagProvider`**, implementing UiBundle's `BlockCacheTagProviderInterface` (03/09/2026)
- The shipped skill forbids caching `share_buttons_display` instead (03/09/2026)

## v2.7.0

A demo site shows the reviews it brought back from Google

- **This bundle's own javascript is now run rather than read**, through `c975L/UiBundle`'s `Testing\JsCase` and `chrome-php/chrome` in `require-dev`: 22 scenarios over its five scripts (02/09/2026)
- **Every menu entry and every guided step carries what it says aloud**, read from `social_narration.{en,fr}.xlf`, hence the `c975l/core-bundle` floor at `^1.21` (02/09/2026)
- `NarrationCatalogueTest` fails on a narration key missing from a catalogue, or shipped without being declared (02/09/2026)
- **The networks list is dragged for real**: the scenarios read the order back off a `FormData` built on the form, the drop being decided by `getBoundingClientRect` (02/09/2026)
- The two previews are held to what the site will show: no variant class left stacked, a transparent fill given the band a real page paints, the buttons renumbered on a drop (02/09/2026)
- The `text` style forces the labels on whatever the checkbox says, and gives it its say back on leaving that style (02/09/2026)
- `share-buttons-popup.js` is held to both its halves: the navigation refused and a window opened in its place (02/09/2026)
- **New `SocialDemoFixtureProvider`**: two Google reviews on UiBundle's `Review` entity, one answered and one still waiting (01/09/2026)
- The test data no longer carries a real business's social accounts or a real Bluesky handle, `example` standing in their place (01/09/2026)
- The shipped skill lists `SocialDemoFixtureProvider` among what the bundle contributes (02/09/2026)

## v2.6.6

README shows the blocks the bundle ships

- Added `.github/images/SocialBlocks.png`, the block tiles captured on the showcase (31/08/2026)
- README opens `## Usage` with that image and its caption (31/08/2026)

## v2.6.5

Split the Google guided project in two, on who does the work

- The Google guided project split into `social-google-connect` (4030) and `social-google-reviews` (4040) (31/08/2026)
- `SocialGuidedProjectProvider` contributes the connection parcours only to a user holding its three roles at once (31/08/2026)
- Requires `symfony/security-bundle` ^8.0 (31/08/2026)
- Added `sass/block-thumbs.scss`, the block silhouettes of the back-office picker (31/08/2026)
- `StylesheetProvider` implements `BundleStylesheetManagementProviderInterface` and serves them (31/08/2026)
- Added `phpmd.xml.dist` and the `composer mess` script running it, in `qa` (31/08/2026)
- `GoogleBusinessProfileSource::toReviewData()` and `SocialLinksCrudController::configureFields()` split into named helpers (31/08/2026)
- `ShareButtonsExtension::defaultAnchor()` extracted (31/08/2026)
- `.codacy.yaml` excludes the repository root forms of its glob paths (31/08/2026)
- `phpstan.dist.neon` ignores `phpDoc.parseError`, as CoreBundle's does (31/08/2026)
- The two preview scripts wrap their `forEach` bodies in a block, as eslint's `no-confusing-arrow` demands (31/08/2026)
- Added tests for the silhouette sheet, one per pickable kind, and for the guided project roles (31/08/2026)
- Added tests for the owner reply Google carries back with a review (31/08/2026)
- README and the shipped skill state the four projects, the split and the role conjunction (31/08/2026)
- README and the shipped skill document the silhouette sheet and its management-only tag (31/08/2026)
- The skill's `## Do not` rules out an `extra` section on the status report (31/08/2026)
- It also rules out a back-office alert on the Google connection (31/08/2026)
- It also rules out a `FormThemeProviderInterface`, a `BlockEditUrlProviderInterface` and a `BlockCacheTagProviderInterface` here (31/08/2026)

## v2.6.4

Logo modified

## v2.6.3

The tooling is CoreBundle's

- `eslint.config.mjs` aligned on CoreBundle's, five browser globals more (25/08/2026)
- `.codacy.yaml` and `.stylelintrc.json` aligned on CoreBundle's, `**/tests/**` and `**/*.tpl.php` excluded (25/08/2026)
- The lint ignores match `**/public/**` rather than `public/**` (25/08/2026)
- Added `.markdownlint.json` (25/08/2026)
- `.gitattributes` keeps it out of the dist archive (25/08/2026)
- Rector caches in `.rector.cache` inside the repository, `.gitignore`d (25/08/2026)
- `composer rector` drops `--clear-cache` (25/08/2026)
- `bin/ci.sh` aligned on CoreBundle's, excluding `.rector.cache` from the copy (25/08/2026)

## v2.6.2

Downgrade the unset Google keys to info severity

- `social-google-oauth-client-secret` and `social-google-oauth-refresh-token` downgraded from *warning* to *info* (24/08/2026)
- The three Google OAuth labels marked *(reviews)* in the `site_config` catalogs (24/08/2026)

## v2.6.1

Renumber the guided projects into the 4000 block the interface reserves

- The three guided projects run at 4010, 4020 and 4030 instead of 130-137 (23/08/2026)
- Their header points at `GuidedProjectProviderInterface` for the range rather than restating it (23/08/2026)
- README states the new range (23/08/2026)

## v2.6.0

The reviews move to UiBundle; this bundle keeps the platforms that feed them

- `Entity\Review` and `Repository\ReviewRepository` moved to UiBundle (23/08/2026) [BC-Break] [Needs db update]
- `Controller\Management\ReviewCrudController`, `Service\ReviewCollectionSourceProvider` and `Listener\ReviewCacheInvalidationListener` moved with them (23/08/2026) [BC-Break]
- `ReviewReplyPublisher` implements UiBundle's `ReviewReplyPublisherInterface` (23/08/2026)
- `ReviewSynchronizer` marks every imported review published (23/08/2026)
- `social-enable-reviews` became UiBundle's `ui-enable-reviews` (23/08/2026) [BC-Break]
- The `--review-*` theme tokens and `sass/_reviews.scss` moved to UiBundle (23/08/2026) [BC-Break]
- Added `Management\GoogleReviewsHealthCheckProvider`, one health check row on the Google connection (23/08/2026)
- Added `Scheduler\SocialMaintenanceTaskProvider`, scheduling the nightly review sync (23/08/2026)
- Added `GoogleOAuthClient::isConnected()` (23/08/2026)
- The bundle's description says 20 networks instead of 15 (23/08/2026)
- README, the shipped skill and the `afficher-avis-google` procedure document the move, the health check and the schedule (23/08/2026)
- Added the `UPGRADE.md` entry for 2.6 (23/08/2026)
- Added tests for the health check, the schedule, `isConnected()` and the published status (23/08/2026)
- Requires `c975l/core-bundle` ^1.15 (23/08/2026)

## v2.5.1

Supersedes the v2.5.0 tag, published on the previous commit

## v2.5.0

Gate the customer reviews on a config key and open the screens to the editors

- Added the `social-enable-reviews` config key, off by default (23/08/2026)
- The reviews screen, the "Connecter Google" link and the reviews guided project are dropped while it is off (23/08/2026)
- `ReviewCollectionSourceProvider` declares no source while the reviews are disabled (23/08/2026)
- The three management menus are open to `site-role-editor` (23/08/2026)
- Requires `c975l/core-bundle` ^1.14 instead of ^1.12.2 (23/08/2026)
- README, the shipped skill and the `afficher-avis-google` procedure document the new key (23/08/2026)
- Added tests for the menus, the guided project and the collection source gated on the key (23/08/2026)

## v2.4.1

Drop the reviews their source no longer returns

- `ReviewCollectionSourceProvider` hands back an array, as the registry promises (21/08/2026)
- A synchronization removes the reviews its source no longer returns, unless it returned none (21/08/2026)
- Added `ReviewRepository::findMissing()` (21/08/2026)
- A failed code exchange no longer clears the working Google connection (21/08/2026)
- `ReviewReplyPublisher::supports()` also requires the source to be connected (21/08/2026)
- README no longer says the bundle has no route to enable (21/08/2026)
- README and the shipped skill document the removal of the dropped reviews (21/08/2026)
- Added tests for `findMissing()` and for a failed code exchange (21/08/2026)

## v2.4.0

Import and display the Google reviews of the site's listing

- The CI caches Composer's downloaded archives between runs (17/08/2026)
- The workflow runs on a push to main and on pull requests only (17/08/2026)
- Added a `concurrency` group cancelling a run the next push supersedes (17/08/2026)
- The workflow's `GITHUB_TOKEN` is pinned to `contents: read` (17/08/2026)
- Added a `Review` entity and its repository, table `site_review` (17/08/2026) [Needs db update]
- Added `ReviewsSourceInterface`, auto-tagged by interface (17/08/2026)
- Added `ReviewsReplySourceInterface` for the platforms taking a public reply (17/08/2026)
- Added `GoogleBusinessProfileSource`, importing the reviews of the connected listing (17/08/2026)
- Added `GoogleOAuthClient` and `GoogleOAuthController`, the bundle's first routes (17/08/2026)
- Added `ConfigValueWriter`, storing what the Google connection hands back (17/08/2026)
- Added `GoogleBusinessLocationResolver`, storing the account and listing after consent (17/08/2026)
- Added `ReviewSynchronizer` and the `c975l:social:reviews:sync` command (17/08/2026)
- Added `ReviewCollectionSourceProvider`, exposing the reviews to UiBundle's `collection` block (17/08/2026)
- Added `ReviewItem.html.twig` and its `--review-*` tokens (17/08/2026)
- A review served without an author name renders a translated "Anonymous" label (17/08/2026)
- Added `ReviewCrudController`, read-only apart from the public reply (17/08/2026)
- Added `ReviewReplyPublisher`, publishing a reply before it is stored (17/08/2026)
- Added `ReviewCacheInvalidationListener` on the `social_reviews` tag (17/08/2026)
- Added five Google config keys, the secret and the refresh token sensitive (17/08/2026)
- Added the "Avis clients" dashboard entry (17/08/2026)
- Added the admin help procedure for connecting the listing (17/08/2026)
- Added `SameAsProvider`, publishing the listing and the social links in the contact block's `sameAs` (17/08/2026)
- Requires c975l/core-bundle ^1.12.2, doctrine/orm ^3.6 and doctrine/doctrine-bundle ^3.3 (17/08/2026)
- Added the `social-google-listing-url` config key (17/08/2026)
- Added the "Connecter Google" sidebar link, in the "Avancé" tier (17/08/2026)
- Added the guided project for connecting the listing and displaying its reviews (17/08/2026)
- Added the `ui` translation domain, for what UiBundle renders on this bundle's behalf (17/08/2026)
- Added tests for the OAuth client, the location resolver, the config writer and the reviews command (17/08/2026)
- Added tests for `ReviewCrudController`, `GoogleOAuthController` and `ReviewCacheInvalidationListener` (17/08/2026)
- Added tests for the `Review` entity and its repository (17/08/2026)
- README documents the routes, the Doctrine mapping and the migration to declare (17/08/2026)
- UPGRADE documents the three steps a site upgrading has to add (17/08/2026)
- The shipped skill covers the reviews, their sources and what the back office may not do (17/08/2026)

## v2.3.0

The bundle documents itself for the coding agents installing it

- `skills/c975l-social/SKILL.md` ships in the package, for the coding agents of the sites installing it (17/08/2026)
- `SkillsTest` checks every path, route, config slug, command, class member, Twig function, block kind and component the skill quotes (17/08/2026)
- README documents where an agent reads the skill from (17/08/2026)
- The skill lists the providers the bundle already contributes to the dashboard (17/08/2026)
- The icon merge order is documented as it works, bundles in alphabetical order, then the app (17/08/2026)
- Seven brand icons are no longer said to be absent here and shadowed by UiBundle (17/08/2026)

## v2.2.3

Complete the guided projects and gate them on the editor role

- The guided projects now declare the `site-role-editor` role their screens demand (14/08/2026)
- Added a guided step for the social links introduction text (14/08/2026)
- Added guided steps for the share buttons invitation line and anchor (14/08/2026)
- The social links steps now follow the form's own field order (14/08/2026)
- The guided projects moved to the orders 130 and 135 (14/08/2026)
- The share buttons "check on a page" step now mentions the hover edit button (14/08/2026)
- The menu entries now carry a `description`, reused by the onboarding tour (14/08/2026)
- Added a `composer audit-deps` script, wired into `composer qa` and the CI (14/08/2026)
- Added `.gitattributes`, keeping the dev-only paths out of the Composer dist archive (14/08/2026)
- Added `.github/FUNDING.yml` (14/08/2026)
- `MenuProviderTest` now checks that every entry carries a translated description (14/08/2026)

## v2.2.2

Declare the Twig functions with attributes

- The Twig extensions now declare their functions with `#[AsTwigFunction]` (13/08/2026)
- They no longer extend `AbstractExtension` (13/08/2026)
- `rector.php` now uses `withComposerBased()` instead of `SymfonySetList::SYMFONY_80` (13/08/2026)
- `composer rector` now clears its cache before running (13/08/2026)
- `bin/ci.sh` now gives Rector a private cache directory (13/08/2026)
- `bin/ci.sh` now installs the quality tools in their latest version (13/08/2026)
- `.codacy/codacy.yaml` pins `eslint@9.39.5` (13/08/2026)
- Added `tests/ConfigsJsonTest.php` for `config/configs.json` and its translations (13/08/2026)
- Added `tests/Management/ManagementTargetsTest.php` for the management providers (13/08/2026)

## v2.2.1

Make the colorless share button fills follow their background

- The `transparent` fill is now mixed off `currentColor` instead of a fixed translucent white (12/08/2026)
- Added `--social-share-icon-filter`, driving the glyphs of the `transparent`, `outline` and `minimal` fills (12/08/2026)
- That filter flips to `invert(1)` under `:root[data-theme="dark"]`, and under the OS preference when no `data-theme` is set (12/08/2026)
- The `transparent` fill's buttons now inherit the surrounding text color (12/08/2026)
- The `transparent` fill's preview backdrop now carries white text and icons (12/08/2026)
- Documented `--social-share-icon-filter` in the readme and the scaffolded theme (12/08/2026)

## v2.2.0

Add Rector to the quality pipeline and modernise the code

- Added a `rector.php` running the same sets as `SymfonyMigrate.sh`, over `src/`, `tests/` and `scaffold/` (11/08/2026)
- Added a `composer rector` script, in dry-run, and wired it into `composer qa` and the CI (11/08/2026)
- Skipped `ReadOnlyClassRector` and `AddParamBasedOnParentClassMethodRector` (11/08/2026)
- Typed the class constants (11/08/2026)
- Added `#[\Override]` on the inherited methods (11/08/2026)
- Dropped the parentheses around the instantiations chained with a method call (11/08/2026)
- `SocialLinkExtension` now declares its Twig functions as first-class callables (11/08/2026)

## v2.1.2

Open the share band's settings from a hover button

- Added a `share_buttons_edit_url()` Twig function pointing at the share buttons settings screen (11/08/2026)
- The share band now raises UiBundle's edit button on hover, for editors only (11/08/2026)
- That band mounts the `blockEditOverlay` controller itself (11/08/2026)
- The social links and share buttons screens are now gated by `site-role-editor` (11/08/2026)
- Translated the remaining French comments to English (11/08/2026)
- Collapsed the multi-line comments onto a single line (11/08/2026)
- Documented the hover edit button in the readme (11/08/2026)

## v2.1.1

Add a text-only icon style to the social links block

- Added a "text only" icon style to the `social_links` block (10/08/2026)
- That style prints the label whatever the "display label" setting says (10/08/2026)
- Custom entries left without a label now fall back to their url (10/08/2026)
- Dropped the `title` attribute from the decorative social link icons (10/08/2026)
- The social links row now wraps instead of being clipped on narrow screens (10/08/2026)
- Moved the footer row's shared layout rules up to `.social-links` (10/08/2026)
- The dashboard preview follows the new style (10/08/2026)
- `GalleryShowcaseProvider` now reads the icon styles from `SocialLinksType` (10/08/2026)
- Added the `label.icon_style_text` translations (10/08/2026)
- Documented the new style in the readme (10/08/2026)

## v2.1

Add an introduction line to the social links block and the share band

- Added an optional rich-text `intro` field to the `social_links` block (08/08/2026)
- The social links preview in the dashboard now shows that introduction text (08/08/2026)
- Wrapped the social links block in a `.social-links-block` div (08/08/2026)
- That wrapper steps the block above with `--section-space-tight`, except in a footer (08/08/2026)
- Added a `displayIntro` argument to `share_buttons()`, off by default (08/08/2026)
- Added an "afficher le texte d'invitation" setting to the share buttons singleton, on by default (08/08/2026)
- The share buttons preview now follows that checkbox (08/08/2026)
- Added the `label.share_intro`, `label.intro` and `label.display_share_intro` translations (08/08/2026)
- Documented both introduction texts in the readme (08/08/2026)

## v2.0.1

Run the CI checks from Composer scripts, replayable locally

- Added the `cs`, `fixer`, `stan` and `qa` Composer scripts (03/08/2026)
- The CI workflow now calls those Composer scripts (03/08/2026)
- Added `bin/ci.sh`, replaying the CI checks on freshly resolved dependencies (03/08/2026)
- PHPUnit now fails on its own notices (03/08/2026)

## v2.0.0

Require c975l/core-bundle instead of ConfigBundle and UiBundle

- Replaced the `c975l/config-bundle` and `c975l/ui-bundle` requirements with `c975l/core-bundle` (03/08/2026) [BC-Break]
- `ImportmapProvider` declares its two entrypoints relative to this bundle (03/08/2026) [BC-Break]
- Added `--page-share-margin-top`, the gap above the share band (03/08/2026)
- Rewrote the bundle's description in the readme and `composer.json` (03/08/2026)
- The readme's requirements now list `c975l/core-bundle` (03/08/2026)
- Shortened the scaffolded `themes/social.css` header to four one-line comments (02/08/2026)

## v1.4.4

One theme file per bundle, concatenated into a single request

- Added `scaffold/assets/styles/themes/social.css`, this bundle's own tokens (01/08/2026)
- Added `ScaffoldThemeTest`, checking that file against the sass it mirrors (01/08/2026)
- Documented the theme file in the readme (01/08/2026)

## v1.4.3

Point the README's demo links at the ecosystem's dedicated site

- The README's demo and block gallery links now point at `bundles.975l.com` (31/07/2026)

## v1.4.2

Add the Codacy grade badge to the README

- Added the Codacy grade badge to the README (30/07/2026)

## v1.4.1

Pin the CI actions and tune the linters' configuration

- Added a `.stylelintrc.json`, read by Codacy in place of its default ruleset (30/07/2026)
- Dropped the `monospace` exception from the Stylelint `font-family-no-duplicate-names` rule (30/07/2026)
- Removed the duplicate `.social-share` rule, its styling folded into the first and the breakpoint override moved below it (30/07/2026)
- The `CI` workflow now uses `actions/checkout@v5` (30/07/2026)
- The `CI` workflow now pins `setup-php` and `codacy-coverage-reporter-action` on their commit SHA (30/07/2026)

## v1.4.0

Require PHP 8.4 and Symfony 8, and set up the quality toolchain

- `php` is now required in `>=8.4` instead of `>=8.1` (30/07/2026) [BC-Break]
- The `symfony/*` requirements are now constrained to `^8.0` instead of `*` (30/07/2026) [BC-Break]
- The third-party requirements left in `*` are now bounded on their installed version (30/07/2026)
- The `c975l/*` requirements are now bounded on their major (30/07/2026)
- The `c975l/*` requirements are now constrained to `^5` and `^1` instead of `*` (30/07/2026) [BC-Break]
- Updated the requirements in the readme (30/07/2026)
- Added `.codacy.yaml`, `phpcs.xml.dist` and `eslint.config.mjs` (30/07/2026)
- Applied PSR-12 to the codebase (30/07/2026)
- Added `.php-cs-fixer.dist.php`, applying the Symfony coding standards (30/07/2026)
- Added `phpstan.dist.neon`, running the static analysis at level 5 (30/07/2026)
- Added the `CI` GitHub Actions workflow (30/07/2026)
- The local Codacy CLI now runs `eslint@9.39.5` (30/07/2026)

## v1.3.1

Ship the share band as an includable template

- Added `templates/shareButtons/default.html.twig`, the share band a host layout includes (29/07/2026)
- Documented that template as the site-wide auto-display entry point in the readme (29/07/2026)
- Fixed the guided steps highlighting `.action-save`, EasyAdmin naming that button `action-saveAndReturn` (29/07/2026)
- Added a `SocialGuidedProjectProviderTest` case on the save steps' highlight (29/07/2026)

## v1.3.0

Split the share buttons style into shape and fill

- Added `SocialGuidedProjectProvider`, contributing this bundle's guided projects to the dashboard (29/07/2026)
- Added the "Mettre les liens vers vos réseaux" and "Régler les boutons de partage" projects (29/07/2026)
- The share buttons project is only contributed while `social-enable-share-buttons` is on (29/07/2026)
- Added the `label.guided_project_social_*`/`label.guided_step_social_*` translations (29/07/2026)
- Added `SocialGuidedProjectProviderTest` (29/07/2026)
- The share buttons index now shows the translated shape and fill instead of the raw `style` (29/07/2026)
- Split the share buttons `style` setting into `shape` (`wide`, `ellipse`, `square`, `rounded`, `circle`) and `fill` (`solid`, `transparent`, `outline`, `minimal`) (29/07/2026)
- Removed the old `style` values, no longer read anywhere - see UPGRADE.md (29/07/2026) [BC-Break]
- Added a `transparent` fill, one translucent white instead of the brand colors (29/07/2026)
- The band now carries `social-share--shape-{shape}` and `social-share--fill-{fill}` instead of a single `social-share--{style}` (29/07/2026) [BC-Break]
- `ShareButtonsServiceInterface::getStyles()` replaced by `getShapes()` and `getFills()` (29/07/2026) [BC-Break]
- `share_buttons()` gained a `fill` parameter in third position, shifting `alignment` and everything after it (29/07/2026) [BC-Break]
- Added an `UPGRADE.md` (29/07/2026)
- Fixed the dashboard preview stacking the previously selected variant's class under the next one (29/07/2026)
- The block gallery now shows one share buttons card per shape, then one per fill (29/07/2026)
- Added a neutral stand-in band behind the `transparent` fill in the dashboard preview and the block gallery (29/07/2026)
- Added `--social-share-preview-background` and `--social-share-preview-padding` to retune that stand-in band (29/07/2026)
- Documented that the per-variant `--social-share-btn-*` custom properties collapse every variant into one when declared in `:root` (29/07/2026)
- Updated the share buttons admin help procedure (29/07/2026)
- Removed the unused `templates/emails/styles.min.css` (29/07/2026)

## v1.2.11

- Replaced ids by hash in translations (27/07/2026)

## v1.2.10

- Added `--social-share-display`, `--social-share-background`, `--social-share-padding` and `--social-share-gap` custom properties on the share band (27/07/2026)
- Added `--social-share-btn-width`, `--social-share-btn-height`, `--social-share-btn-margin` and `--social-share-btn-radius` custom properties on the share buttons (27/07/2026)
- Added `--social-share-btn-background` and `--social-share-btn-background-hover` custom properties overriding the network brand fill (27/07/2026)
- Documented the share buttons custom properties in the readme (27/07/2026)

## v1.2.9

- Added an optional anchor to the share buttons settings (27/07/2026)
- Added an optional anchor field to the `share_buttons_display` block (27/07/2026)
- Added an optional `id` parameter to `share_buttons()` and `share_buttons_default()` (27/07/2026)
- Added a fallback to the main networks when none is selected in the share buttons settings (27/07/2026)

## v1.2.8

- Replaced the removed `twitter`/`x` networks by `bluesky`/`telegram` in test fixtures (27/07/2026)

## v1.2.7

- Added `SocialLinksExportProvider`/`SocialLinksImportProvider`, plugging the `social_links` singleton Block into ConfigBundle's "Sync" content export/import (24/07/2026)
- Added `ShareButtonsSettingsExportProvider`/`ShareButtonsSettingsImportProvider`, plugging the `share_buttons_settings` singleton Block into ConfigBundle's "Sync" content export/import (24/07/2026)

## v1.2.6

- Added `ImportmapProvider`, declaring `controllers-admin.js`/`controllers.js`'s importmap.php entries for ConfigBundle's `c975l:config:check-importmap` (24/07/2026)

## v1.2.5.1

- Added logo to readme (23/07/2026)

## v1.2.5

- Expanded the explanatory text on the Social links/Share buttons settings edit screens (22/07/2026)
- Removed the detail/view page on Social links and Share buttons settings (22/07/2026)
- Added a Cancel action on both singletons' create/edit screens (22/07/2026)

## v1.2.4

- Added admin help procedures for social links and share buttons setup (21/07/2026)

## v1.2.3

- Shortened translations (20/07/2026)

## v1.2.2

- Tag error (19/07/2026)

## v1.2.1

- Index-page Edit/Delete action buttons now show icon-only with the label as hover title (16/07/2026)

## v1.2

- Added a `share_buttons_display` pickable block kind: drops the site-wide "share_buttons_settings" dashboard singleton into a specific spot in a page's block flow, on top of the layout's own automatic `share_buttons_default()` call - same thin-pointer pattern as `social_links_display` (15/07/2026)
- Gallery showcase's share buttons entry now stands in for `share_buttons_display` (kind set instead of null/reused category), suppressing that kind's own regular preview card the same way the social links showcase already does for `social_links_display` (15/07/2026)
- Simplified `social_links_display`'s block label from "Social links (existing block)" to "Social links" (15/07/2026)

## v1.1.3

- Added test to trigger deprecations (14/07/2026)

## v1.1.2

- Added `GalleryShowcaseProvider`: shows every `social_links` icon style (minimal/colored/outline, sample Facebook/Bluesky/LinkedIn entries) and `share_buttons()` style (sample Facebook/Bluesky/Pinterest entries) in UiBundle's block gallery (13/07/2026)
- Social links showcase now joins `social_links_display`'s own "Navigation" category in the gallery instead of a generic section; share buttons has none to join (13/07/2026)
- Share buttons showcase now also joins the "Navigation" category, reusing `social_links_display`'s category key directly since it has no block kind of its own (13/07/2026)
- Removed `social_links_display`'s now-redundant fixture: the showcase stands in for it and suppresses its own (previously duplicate) preview card (13/07/2026)
- Fixed `_share-buttons.scss` gating all its visual styling (colors/sizes/shapes) behind the 768px mobile-hiding breakpoint, unlike `_social.scss`'s equivalent styling - only the visibility toggle needs that breakpoint now (13/07/2026)

## v1.1.1

- Moved tests to the right place (13/07/2026)

## v1.1

- Added translations for config label (13/07/2026)
- Added tests (13/07/2026)

## v1.0.1

- Added What's new feature (11/07/2026)

## v1.0

- Added share_buttons() Twig function, migrated from the now-abandoned c975L/ShareButtonsBundle (10/07/2026)
- Added a dashboard settings screen to pick the networks/style used site-wide, and a "social-enable-share-buttons" config key to auto-display share buttons on every page (10/07/2026)
- Added a curated set of 30 social/media network icons (flat + official-color square badge, 64x64 SVG) under public/icons/ for the icon picker (10/07/2026)
- Added rendering preview of buttons (links + share) in the admin form (10/07/2026)
- Added outline style for social links (11/07/2026)

## v0.2

- Corrected functionalities (10/07/2026)

## v0.1

- Initial release (10/07/2026)
