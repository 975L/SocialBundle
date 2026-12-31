# SocialBundle

[![GitHub](https://img.shields.io/github/license/975L/SocialBundle)](https://github.com/975L/SocialBundle/blob/main/LICENSE)
[![Packagist Version](https://img.shields.io/packagist/v/c975l/social-bundle)](https://packagist.org/packages/c975l/social-bundle)
[![PHP Version](https://img.shields.io/packagist/php-v/c975l/social-bundle)](https://packagist.org/packages/c975l/social-bundle)
[![Codacy Grade](https://app.codacy.com/project/badge/Grade/025dc54614d64d80a0ee456262e98b1c)](https://app.codacy.com/gh/975L/SocialBundle/dashboard)
[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/975L/SocialBundle/badge)](https://scorecard.dev/viewer/?uri=github.com/975L/SocialBundle)

<p align="center"><img src=".github/images/SocialBundle.svg" alt="SocialBundle"></p>

**Your site's posts on the social networks, written, approved and scheduled from its own back-office, plus its social links, share buttons and Google reviews.**

**[Bundle page](https://bundles.975l.com/en/pages/social-bundle) · [Tutorials](https://bundles.975l.com/en/tutoriels/social-bundle) · [Block kinds](https://bundles.975l.com/en/pages/blocks/Social) · [Live demo](https://bundles.975l.com/demo/) · [Demo back-office](https://bundles.975l.com/demo/login)**

[![Watch the SocialBundle film](.github/images/showcase.jpg)](https://youtu.be/sBlqC9oF_sE)

▶ [Watch the film](https://youtu.be/sBlqC9oF_sE) · [SocialBundle's page](https://bundles.975l.com/en/pages/social-bundle)

> **TL;DR** — SocialBundle runs a site's social side from its back-office: every post to the networks is a draft someone reads and approves before it goes out at its moment on a calendar. It also keeps the site's social links in one place, adds share buttons for visitors and imports the site's Google reviews. It rests on CoreBundle and needs no third-party scheduling tool; install it with Composer, then follow the installation steps.

## What you get

- Posts sent to Bluesky, Facebook, Instagram, LinkedIn, YouTube, Pinterest, TikTok and the Google listing
- Every post a draft, read and approved before it goes out
- A calendar where each post waits for its moment
- Texts written by the site's AI, where it has a key
- Social links managed in one single place, shown on any page or site-wide
- Share buttons letting visitors share a page, shown on every page without touching a template
- Google reviews imported from the site's listing and shown as a carousel

## Quick start

```bash
composer require c975l/social-bundle
```

Then follow the full [installation](#installation) section below.

## For AI agents

- **Skills**, read straight from `vendor/c975l/social-bundle/skills/` by a coding agent (see [AI agent skills](#ai-agent-skills)):
  - [c975l-social](skills/c975l-social/SKILL.md) — the block kinds, Twig functions, config keys, publication extension points and CSS tokens, as named in the sources
- **MCP**: an AI agent works with the posts, the communication plan and the series through the site's MCP endpoint (CoreBundle's `/api/mcp`), with its token account's rights — `social_list`, `social_get`, `social_create`, `social_edit`, `social_change_content`, `social_media_libraries`, `social_media_attach`, `social_media_remove`, `social_plan`, `social_slots`, `social_slot_save`, `social_slot_delete`, `social_slot_relay`, `social_highlights`, `social_highlight_save`, `social_highlight_delete`, `social_series`, `social_series_get`, `social_series_prolong`, `social_series_delete`; see [MCP tools](#mcp-tools).

## Reference

> **For developers** — [Publishing on the networks](#publishing-on-the-networks) — Bluesky, Facebook, Instagram, LinkedIn, YouTube, Pinterest, TikTok and the Google listing, every post a draft approved before it goes out, on a calendar — plus social links, share buttons and Google reviews, for a c975L site. The links are stored as a `social_links` block reusing UiBundle's generic `Block` entity rather than a dedicated table (the "singleton CRUD" pattern), displayed anywhere through a `social_links_display` block or site-wide. Replaces the former ShareButtonsBundle.

### Contents

- **Setup** — [requirements](#requirements) · [installation](#installation) · [assets](#install-assets)
- **Using it** — [publishing on the networks](#publishing-on-the-networks) · [social links block](#social-links-block) · [admin management](#admin-management) · [rendering](#rendering-the-block) · [styling](#styling) · [share buttons](#share-buttons) · [site-wide auto-display](#site-wide-auto-display) · [customer reviews](#customer-reviews) · [admin help procedures](#admin-help-procedures) · [guided projects](#guided-projects) · [MCP tools](#mcp-tools) · [AI agent skills](#ai-agent-skills)

---

## Why SocialBundle

Add SocialBundle on top of the shared [UiBundle](https://github.com/975L/UiBundle) + [ConfigBundle](https://github.com/975L/ConfigBundle) foundation to run a site's social side from its own back-office: its contents posted on the networks, every post a draft read and approved before it goes out at its moment on a calendar, its texts written by the site's AI where it has a key — no third-party scheduling tool, no subscription. Social links, share buttons and Google reviews come along. No dependency on SiteBundle, ShopBundle or any other satellite bundle: a bundle with something to post hands it over through UiBundle's `SocialContentSourceInterface`, so it drops into any c975L site that needs one.

| Calendar | Posts | Connections |
|---|---|---|
| [![The publications calendar](.github/images/social-calendar.webp)](#the-calendar) | [![The posts list](.github/images/social-posts.webp)](#how-a-post-goes-out) | [![The networks connections](.github/images/social-connections.webp)](#connecting-the-networks) |

> [!TIP]
> If this project **helps you save development time**:
>
> - [**star** it on GitHub](https://github.com/975L/SocialBundle) — helps others find it
> - [**open an issue**](https://github.com/975L/SocialBundle/issues/new) to share how you use it — genuinely useful feedback
>
> And if you'd like to support the work directly, the **Sponsor** button at the top of the GitHub page is there for that. Thank you!

---

## Features

- **Publishing on the networks**: the site's contents posted on Bluesky, Facebook, Instagram, a LinkedIn profile, a YouTube channel, a Pinterest board, a TikTok account and the Google listing, every post planned at a moment on a calendar, read, approved, then sent at that moment; see [Publishing on the networks](#publishing-on-the-networks)
- **Pluggable networks and contents** via `NetworkPublisherInterface` and UiBundle's `SocialContentSourceInterface` — both auto-discovered by interface
- **Social links block**: a `ui.block` kind (`social_links`) storing an ordered list of links (network + url), plus a site-wide icon style (flat/monochrome, colored badge, ring, or text only) and label visibility - no dedicated entity/table
- **Admin CRUD** for the social links block via EasyAdmin, outside of any page's block collection
- **Rendering component** to display the block wherever it lives, page-attached or not
- **Pickable pointer block** (`social_links_display`) to drop the same site-wide links into any page's block flow, with no data re-entry
- **Share buttons**: a `share_buttons()` Twig function to let visitors share the current (or a given) page on 20 social networks, with an independently picked button shape and fill
- **Share buttons dashboard settings**: pick which networks, and which button shape and fill, are used site-wide, plus an `enable-share-buttons` config key to auto-display them on every page with no template change
- **Pickable pointer block** (`share_buttons_display`) to drop those same site-wide share buttons into any page's block flow, with no data re-entry
- **Google reviews block** (`google_reviews`): the imported Google reviews left displayed, as a carousel with their average and where they come from - see [The Google reviews block](#the-google-reviews-block)
- **Icon picker** reusing [c975L/UiBundle](https://github.com/975L/UiBundle)'s searchable `IconPickerType`
- **Stylesheet auto-registration** via UiBundle's `BundleStylesheetProviderInterface` — no manual `<link>` needed
- **Block silhouettes** via UiBundle's `BundleStylesheetManagementProviderInterface` — the bundle's kinds are drawn at thumbnail size in the back-office's visual block picker
- **Script auto-registration** via UiBundle's `BundleScriptProviderInterface` — no manual `<script>` needed
- **Admin menu entries** registered automatically via `MenuProviderInterface`, each open to the `site-role-editor` role their own screen states
- **Health check** on the Google connection via `HealthCheckProviderInterface` — the import is the one thing here that stops without anything looking wrong
- **Scheduled review import** via `MaintenanceTaskProviderInterface` — a site installing the bundle gets the nightly sync, one removing it stops running it
- **Admin help procedures** contributed automatically via `ProcedureProviderInterface`
- **Guided projects** contributed automatically via `GuidedProjectProviderInterface` — see [Guided projects](#guided-projects)
- **Customer reviews**: imported from the site's own Google Business Profile listing into [c975L/UiBundle](https://github.com/975L/UiBundle)'s `Review` entity, which holds in the same table what visitors write on the site — this bundle brings the platforms and the `google_reviews` block, Ui the moderation screen, where a **Displayed** switch hides a review for good; see [Customer reviews](#customer-reviews)
- **Pluggable review sources** via `ReviewsSourceInterface` — auto-discovered by interface, so a site adds its own platform without touching this bundle
- **A skill for coding agents**, shipped in the package and read straight from `vendor/` — see [AI agent skills](#ai-agent-skills)

---

## Requirements

- PHP >= 8.4
- Symfony 8
- [c975L/CoreBundle](https://github.com/975L/CoreBundle), the single package shipping ConfigBundle and UiBundle
- EasyAdmin 5.12 or later

---

## Installation

### Download

```bash
composer require c975l/social-bundle
```

### Install assets

```bash
php bin/console assets:install --symlink
```

This exposes the bundle's compiled stylesheet at `public/bundles/c975lsocial/css/styles.min.css`.

It exposes a second sheet beside it, `css/block-thumbs.min.css` (compiled from `sass/block-thumbs.scss`): the silhouettes drawing this bundle's block kinds at thumbnail size, so an editor recognises them in the back-office's visual picker rather than reading a list of names. It is served through the `ui.management_stylesheet` tag, so it loads on the management screens only — a site showing the same silhouettes on a public page, a block showcase, contributes the file through its own stylesheet provider rather than every site carrying it on every page.

Two routes to enable, both serving the Google connection (see [Routes](#routes)): the consuming app has to import the bundle's controllers, or the "Connections" screen and its connect buttons break. Everything else the bundle contributes needs no route — EasyAdmin dashboard entries (auto-registered, see [Admin management](#admin-management)), a Twig component and Twig functions. Its configuration keys (`social-enable-share-buttons`, see [Site-wide auto-display](#site-wide-auto-display), and the Google ones listed under [Connecting the site to Google](#connecting-the-site-to-google)) are auto-loaded like any other c975L bundle's, via `php bin/console c975l:config:load-all`.

Share buttons' popup behavior needs its Stimulus controller loaded: as long as your layout renders `{{ importmap(['app']|merge(bundle_scripts())) }}` (see [c975L/UiBundle](https://github.com/975L/UiBundle)'s `bundle_scripts()`), it gets auto-registered — no `assets/bootstrap.js` edit needed.

Symfony's AssetMapper still requires the entrypoint to be declared in your app's `importmap.php` though, since `bundle_scripts()` only feeds names to the `importmap()` Twig function, it doesn't create importmap entries itself:

**Add one entry to `importmap.php`** (one-time, at installation):

```php
'@c975l/social-bundle/controllers.js' => [
  'path' => './vendor/c975l/social-bundle/assets/controllers.js',
  'entrypoint' => true,
],
```

---

## Usage

![SocialBundle blocks](.github/images/SocialBlocks.png)

One tile per kind, captured on the showcase at [bundles.975l.com](https://bundles.975l.com/pages/blocks/Social) - a kind with several variants shows only its first one, and a kind with no example there has no tile. Colors are the showcase's own theme, not what a site with its own theme renders.

### Social links block

Registers a `social_links` `ui.block` kind (see [c975L/UiBundle](https://github.com/975L/UiBundle)'s Block system) with a dedicated form (`c975L\SocialBundle\Form\Block\SocialLinksType`) and template (`templates/blocks/SocialLinks.html.twig`). Each link is a `network` (picked from every icon found under `public/icons/` and `public/bundles/*/icons/`) and a `url`; label and icon are derived from the network at render time, not stored (`social_link_label()` spelling a brand its own way, `YouTube`, `Apple Podcasts`). Pick **"Autre"** to fall back to a free-text label and UiBundle's `IconPickerType` for a network with no icon of its own. The rows are dragged into the order they render in (UiBundle's `ea-sortable.js`): each carries a hidden `position`, read back on submit by UiBundle's `PositionSorter` and dropped, the array order being what is stored.

The Google listing (`social-google-listing-url`, see [Tying the site to the listing](#tying-the-site-to-the-listing)) joins the row by itself, as the last link: `social_links_with_listing()` appends it, left out while the key is empty or when a link already points to that address. A site with no link saved yet still shows it.

Buffer, Delicious, Evernote, Skype and StumbleUpon are no longer offered, their services being closed: a link already saved on one of them shows no icon, and has to be removed before the block is saved again.

Three settings apply to the whole block:

- **Introduction text** (`intro`) - an optional rich-text lead-in (UiBundle's `TrixEditorType`, the ecosystem's editor) rendered centered above the icon row (`.social-links-intro`). Left empty, nothing at all is rendered — no wrapper, no blank space.
- **Icon style** (`iconStyle`) - `minimal` (the flat, monochrome glyph, inheriting the surrounding text color), `colored` ("Colored version": the same glyph turned white on a solid, brand-colored pill background), `outline` (a lighter brand-colored ring on a transparent background, filling in on hover) or `text` ("Text only": no glyph at all, the network's name standing as the link - for a footer row set as words, where a row of marks would compete with the site's own). The first three are CSS only (see [Styling](#styling) below), no separate icon asset - same glyph in every case; `text` prints no icon in the markup at all, and prints the label whatever **Display label** below says, an entry showing neither having nothing left to click.
- **Display label** (`displayLabel`) - whether the network name is shown as text next to the icon (still used as `aria-label` regardless).

Unlike most block kinds, `social_links` is tagged `pickable: false` and therefore absent from a page's own block picker: it's a singleton, meant to be edited once and rendered wherever needed (see [Rendering the block](#rendering-the-block)) rather than re-created with duplicate data on every page that wants it.

To insert those same links at a specific spot in a page's block flow (not just the fixed `<twig:c975LSocial:SocialLinks/>` component placement), pick the **`social_links_display`** kind from the page's block picker instead. It's a thin pointer: its own form has no fields and its template just renders `<twig:c975LSocial:SocialLinks/>` internally, so it always reflects the current site-wide links, edited only from [Admin management](#admin-management) — no separate data, no duplication, no extra table. Its rendered html is cached like any other block, with the singleton's own tag on top of its own (`SocialBlockCacheTagProvider`, feeding UiBundle's `BlockCacheTagProviderInterface`), so saving the links drops every page showing them. The `social_links` block carries that tag too, and `GoogleReviewsCacheInvalidationListener` drops it when the listing url changes.

#### Icons

Ships `public/icons/` with flat, single-color 64×64 SVG glyphs (Font Awesome Free 6.5.1 brand icons, default black fill, no explicit `fill` set) for the social/media networks (plus `link`, the copy button's glyph, and `google`, the Google listing's badge on the calendar and its link in the social links) the picker offers (Facebook, Instagram, Bluesky, LinkedIn, YouTube, TikTok, Pinterest, WhatsApp, Reddit, Discord, Threads, Mastodon, GitHub, Twitch, Spotify, SoundCloud, Deezer, Apple Podcasts, Podcast, Flickr, Medium, WeChat, Line, Behance, Dribbble, VK, Xing, Messenger, Snapchat, Telegram, Vimeo, Tumblr…). Only Font Awesome glyphs are kept here on purpose - no separate, pre-colored "official logo" badge asset: the `colored` icon style above is achieved entirely in CSS (inverting the glyph to white over a solid brand-colored background, see [Styling](#styling)), so every icon only needs to exist once.

`IconServiceInterface::getIcons()` merges every bundle's `icons/` by filename, walking `public/bundles/*/icons/` in alphabetical order before the app's own `public/icons/`: dropping a `{network}.svg` in the app overrides the one shipped here, while a same-named file in a package sorting after `c975lsocial` (`c975lui`) would silently shadow it.

Icon glyphs are derived from [Font Awesome Free](https://fontawesome.com/) (CC BY 4.0) — keep attribution if you redistribute this bundle's icons on their own.

### Admin management

Because a `Block` can normally only be created by attaching it to a Page (there's no page-independent block library in UiBundle), `SocialLinksCrudController` gives it its own small dashboard entry, scoped to `kind = social_links` — so it can be created/edited without needing a host page. The menu entry ("Social networks") is registered automatically through `MenuProvider`, under the "Social" section, which carries a `fas fa-share-nodes` icon. Access is controlled by the `site-role-editor` key in ConfigBundle. Each entry also carries a `description` — the very sentence its own screen shows, not a separate onboarding-only string — which the dashboard's onboarding tour picks up.

The list shows the singleton's links one per line (`social_links_field.html.twig`): the network's glyph and name as the real render writes them, a custom link's own label and icon, then its address, linked only when it is a web address.

The edit form shows a preview of the rendered links below the list. The introduction text and the links themselves are static (reflects the last saved state, not unsaved edits to the form above), but "icon style", "display label" and the order the rows are dragged to update it live (see `assets/js/social-links-preview.js`, which follows UiBundle's `ui.collection.reordered` event).

### Rendering the block

```twig
<twig:c975LSocial:SocialLinks/>
```

Under the hood, this looks up the first `social_links` block via `BlockRepository::findOneByKind()` (also exposed as the `social_link_block()` Twig function) and reuses UiBundle's `render_block()`. Renders nothing if no `social_links` block exists yet. Drop it in your footer, navbar, or anywhere else in your layout — it's not tied to any specific location.

### Styling

The whole block is wrapped in a `.social-links-block` (a `<div>`, not a `<section>`: it carries no heading of its own, and a headingless `<section>` is invalid HTML — the same fallback UiBundle's own block components use). That wrapper owns the vertical step above the block, `--section-space-tight` (UiBundle's page rhythm, so the links are parted from the block above them exactly like any two page sections are), on the top edge only — and none of it inside a `footer`, where the band already sets its own room.

Ships `.social-links` / `.social-link` styles (centered flex row of icon links, wrapping to a second line rather than being clipped on a narrow screen), a `.social-links-intro` one (the optional introduction text, centered above the row) plus a `footer .social-links` variant tightening the gap and setting the band's own vertical room when used in a page footer. Loaded automatically via the `ui.stylesheet` tag — override the classes in your own SCSS if you need a different look.

The list also carries a `.social-links--minimal` / `.social-links--colored` / `.social-links--outline` / `.social-links--text` modifier class (from the block's icon style setting, see [Social links block](#social-links-block)) and each `<li>` a `.social-link--{network}` one — hooks to target from your own SCSS rather than opinions this bundle imposes, except for two, both driven by `sass/_social-brand-colors.scss` (shared with `share_buttons()`'s own per-network colors below): under `.social-links--colored`, each `.social-link--{network}` gets a solid, brand-colored badge - background + white icon (same $white-icon-filter trick as `share_buttons()`) + black-or-white text, whichever reads on that background; under `.social-links--outline`, a brand-colored ring on a transparent background instead, filling in (and turning the icon white) on hover. "Autre" entries keep the default, unstyled look in both cases (no brand color to badge them with). Under `.social-links--text` the pill goes with the glyph - no background, no padding, no radius, underlined on hover - so the row follows the color and font of whatever it is placed in, a footer among the site's other text links being what it is meant for. Kept deliberately smaller (32px) and visually distinct from `share_buttons()`'s own badges (50-65px, see below) so the two icon rows don't compete for attention on the same page.

### Share buttons

Migrated from the now-abandoned [c975L/ShareButtonsBundle](https://github.com/975L/ShareButtonsBundle). Renders one link per network, each pointing directly at that network's share URL (built server-side from the shared page's URL) — no internal redirect route involved.

```twig
{# Full signature #}
{{ share_buttons(networks, shape, fill, alignment, displayIcon, displayText, url, id, displayIntro) }}

{# Display the main networks at the default shape and fill #}
{{ share_buttons() }}

{# Custom selection, ellipse-shaped, centered, icon only #}
{{ share_buttons(['facebook', 'linkedin', 'email'], 'ellipse') }}

{# Round buttons, brand-colored ring instead of a solid fill #}
{{ share_buttons('main', 'circle', 'outline') }}

{# Override the shared URL (defaults to the current page) #}
{{ share_buttons('main', 'wide', 'solid', 'center', true, false, 'https://example.com/my-page') }}
```

| Parameter | Type | Default | Description |
| --- | --- | --- | --- |
| `networks` | `string[]\|'main'` | `'main'` | Network keys, or `'main'` for the default set (`facebook`, `bluesky`, `linkedin`, `pinterest`, `email`) |
| `shape` | `string` | `'wide'` | `wide`, `ellipse`, `square`, `rounded`, or `circle` |
| `fill` | `string` | `'solid'` | `solid`, `transparent`, `outline`, or `minimal` |
| `alignment` | `string` | `'center'` | `left`, `center`, or `right` |
| `displayIcon` | `bool` | `true` | Show the network icon |
| `displayText` | `bool` | `false` | Show the network name |
| `url` | `string\|null` | `null` | URL to share, defaults to the current page |
| `id` | `string\|null` | `null` | HTML id set on the band, to link to it from a menu — only printed when set, an empty `id=""` being invalid and a repeated one worse |
| `displayIntro` | `bool` | `false` | Show the invitation line above the buttons (`.social-share-intro`, wording translated by this bundle). Off here, on for the site-wide band, which reads it from the dashboard instead (see [Site-wide auto-display](#site-wide-auto-display)) |

**Shape** is the button's box and corners, nothing else: `wide` and `ellipse` render 65×50 (square and fully round corners respectively), `square`, `rounded` and `circle` render 50×50 (square, 12px and fully round). **Fill** is what paints that box, whatever its shape: `solid` is the network's own brand color, `outline` a brand-colored ring on a transparent background that fills in on hover, `minimal` the icon alone with no background or border, and `transparent` one translucent veil for every button instead of the brand colors.

The two are independent, so any of the 20 combinations is reachable — `circle` + `outline` and `square` + `minimal` are just two of them. Only `transparent` has an expectation of its own: it carries no color, so it reads as a faint veil of the surrounding text color — mixed off `currentColor`, which is what makes it darken on a light background and lighten on a dark one without being told which it sits on. It is meant either for a band painted through `--social-share-background` (see below), where the brand fills of `solid` would compete with the flat's own color, or for an unpainted band that should barely register.

> **Upgrading:** these two parameters replaced a single `style` one, whose seven values were fixed shape/fill pairs. Those values are gone, not mapped — a call still passing one, or a singleton still carrying one, renders at the defaults `wide` + `solid`. See [UPGRADE.md](UPGRADE.md).

All networks are supported: `facebook`, `bluesky`, `linkedin`, `pinterest`, `email`, `line`, `reddit`, `telegram`, `threads`, `tumblr`, `whatsapp`, `mastodon` (through [Share₂Fedi](https://s2f.kytta.dev), which asks the reader for their own instance), and `link`, which copies the page's address to the clipboard rather than opening a network. Icons are resolved by network key through UiBundle's `IconServiceInterface` — the same brand SVGs used by the [icon picker](#social-links-block) (`public/icons/facebook.svg` and so on), so dropping your own `public/icons/{network}.svg` in the consuming app overrides a bundle-provided one.

Hidden below 768px (mobile/tablet browsers have their own native share sheet), and clicking a button opens the target in a small centered popup instead of navigating away, via a Stimulus controller (see [Install assets](#install-assets)).

The band and its buttons are retuned through custom properties rather than by restating the rules — each is read with the value above as its own fallback, so a site setting none of them renders exactly as described:

| Property | Default | Retunes |
| --- | --- | --- |
| `--page-share-margin-top` | `2em` | The gap above the band, which sits between the page's content and the footer |
| `--social-share-display` | `none` below 768px, `flex` above | The band's visibility, for a design showing it at every width |
| `--social-share-background` | `transparent` | The band as a full-width colored flat, what UiBundle's sections get from their "background" field |
| `--social-share-padding` | `0` | Its breathing room, once painted |
| `--social-share-gap` | `0.2em` | The space between buttons |
| `--social-share-btn-width` / `-height` | `65px`/`50px` (shape `wide`, `ellipse`), `50px`/`50px` (the other three) | The button box, whatever shape is picked |
| `--social-share-btn-margin` | `0.2em` | Its own margin, on top of the band's gap |
| `--social-share-btn-radius` | `0` (shape `wide`, `square`), `50%` (`ellipse`, `circle`), `12px` (`rounded`) | The corners, whatever shape is picked |
| `--social-share-btn-background` / `-hover` | the network's brand color, `color-mix(in srgb, currentColor 16%, transparent)` / `30%` (fill `transparent`) | One uniform button instead of the brand fill |
| `--social-share-icon-filter` | `none`, `invert(1)` in dark mode | The glyphs of the fills painting no dark badge under them (`transparent`, `outline`, `minimal`) |
| `--social-share-preview-background` / `-padding` | `#4a4a4a` / `1em` | The stand-in band the `transparent` fill is previewed over, in the dashboard and the block gallery — never on a real page |

The icons are black Font Awesome SVGs rendered as `<img>`, which a `filter` can only leave alone or invert — never tint. That is why the three colorless fills need `--social-share-icon-filter` where the veil itself needs nothing: `currentColor` carries the light/dark answer for a background, not for an image. The bundle flips it to `invert(1)` under `:root[data-theme="dark"]` and, with no `data-theme` set at all, under the visitor's OS preference — the same two selectors [c975L/SiteBundle](https://github.com/975L/SiteBundle)'s own dark palette uses, so a band follows the site's theme with no wiring. Set it yourself for the one case neither can see: a dark band painted through `--social-share-background` while the site itself stays light.

Note the four before it have a **per-variant** default, one value per shape or fill: declaring one of them in `:root` replaces all of them at once, collapsing every variant into a single look, the shape and fill picked in the dashboard then changing nothing visible. `--social-share-btn-background` / `-hover` are offered in the theme file below for exactly that — a row painted one uniform color instead of the brand ones. The button box (`--social-share-btn-width` / `-height` / `-radius`) and `--social-share-display` are not: a design needing a size or a visibility no variant covers sets them in the app's own `app.css`, next to the rules it already takes over. `--social-share-btn-margin` is left out of that file too, the space between buttons already being `--social-share-gap`'s.

`scaffold/assets/styles/themes/social.css` is the catalogue of the tokens meant to be set site-wide, installed by `c975l:scaffold:install` (see [c975L/SiteBundle](https://github.com/975L/SiteBundle)'s "Themes"). One such file per bundle, each holding what that bundle reads, all concatenated into the single stylesheet the bundles already share — and each token shipped commented out at its own default, so the lines a site leaves active read as exactly what its design decides. `--network-color` is deliberately absent: it is set per network (`.social-share-btn--facebook` and its siblings each declare their own brand color), so one value in `:root` would paint every button alike. `ScaffoldThemeTest` fails if a themable token is missing from that file, if a value shown there is no longer the one in force, or if a line ships uncommented.

### Site-wide auto-display

To show share buttons on every page without touching a single template, two pieces work together:

- **"Share buttons"** in the management menu (`ShareButtonsSettingsCrudController`) — a small dashboard singleton (same `Block`-reuse technique as the [social links block](#social-links-block), no dedicated entity/table) letting you pick which networks, and which button [shape and fill](#share-buttons), are used site-wide. Networks are a drag-sortable checkbox list (see `assets/js/share-buttons-networks-sort.js`) - their order controls the order buttons render in. A live preview (see `assets/js/share-buttons-preview.js`) updates as you check/uncheck/reorder networks, change either select or toggle the invitation line below. That line (**"Display the invitation text"**, `displayIntro`, checked by default) is the one shown above the buttons: its wording is the bundle's own, translated in every language it ships (`label.share_intro`), only its display being a setting — a singleton saved before the setting existed shows it too, and only an explicit uncheck turns it off.
- **`social-enable-share-buttons`** — a boolean [c975L/ConfigBundle](https://github.com/975L/ConfigBundle) config key (`false` by default), auto-loaded from this bundle's `config/configs.json`, and filed under the **Social networks** drawer this bundle names.

While that key reads `false`, the "Share buttons" screen governs nothing, but it stays in the sidebar: its index says the band is off and, for `site-role-admin` (the bar `ConfigCrudController` states on itself), links to the `social-enable-share-buttons` config's own edit form through UiBundle's `ConfigEditUrlResolver`.

This bundle ships the band itself, as `templates/shareButtons/default.html.twig` — an `<aside class="page-share">` wrapping the `share_buttons_default()` Twig function, already guarded by that config key. It reads those dashboard settings, falling back to `share_buttons()`'s own defaults (`'main'` networks, `'wide'` shape, `'solid'` fill) as long as nothing's been saved yet — and to the main networks again if every one of them is unchecked, `social-enable-share-buttons` being what hides the band.

[c975L/SiteBundle](https://github.com/975L/SiteBundle)'s base layout includes it, outside `<main>` so the flex column leaves it against the footer:

```twig
{{ include('@c975LSocial/shareButtons/default.html.twig', ignore_missing: true) }}
```

An include resolves at runtime where a function call resolves at compile time, so a layout written that way keeps this bundle optional: `ignore_missing` renders nothing on a site not installing it, instead of failing on an unknown `share_buttons_default()`. A page better shared at another address than its own passes it as `shareUrl` (`include('@c975LSocial/shareButtons/default.html.twig', {shareUrl: url('item', {id: 1})})`). That template path is a public contract — renaming it is a BC-break — and the markup lives here, the bundle owning the domain owning its fragment.

Flip `social-enable-share-buttons` to `true` in the dashboard and every page gets the buttons; leave it `false` (the default) and nothing changes. Calling `share_buttons()` directly, anywhere else in your own templates, is unaffected by any of this — it's a separate, always-manual entry point.

Hovering that band as an editor (the `site-role-editor` role) raises the same floating **"Edit"** button [c975L/UiBundle](https://github.com/975L/UiBundle) draws over a block, pointing at the "Share buttons" screen — at the creation form as long as the singleton has never been saved. The fragment mounts UiBundle's `blockEditOverlay` controller itself, since a page composing no block at all renders no `.blocks` collection to mount it. The url comes from a **`share_buttons_edit_url()`** Twig function, usable in your own templates if you display the band some other way.

The "Share buttons" screen also carries an **anchor**: fill it in and the band gets that id on every page, so a navbar or footer entry can link straight to it (`/#partage`). Left empty — the default — the band renders with no id, exactly as before. It belongs to the site-wide settings rather than to a page, the auto-display being all-pages or nothing. `share_buttons_default(id, url)` also takes an optional id of its own, overriding that anchor for a single call, and the address to share instead of the page's.

To insert those same dashboard-defined buttons at a specific spot in a page's block flow (not just the automatic site-wide call above), pick the **`share_buttons_display`** kind from the page's block picker instead. Same thin-pointer technique as [`social_links_display`](#social-links-block): no display fields of its own, always reflects the current dashboard settings, edited only from the "Share buttons" screen.

Its one field is an **anchor** (same as UiBundle's page-section kinds, see that bundle's README "Anchors"): fill it in and the band gets that id, so a navbar/footer entry can link straight to it — a menu link's target select lists every block carrying an anchor. As with every page-section kind, the block's own id is appended to keep it unique on the page (`partage` → `partage-12`). Leave it empty and the band renders with no id: it never inherits the site-wide anchor above, which the layout's own call already uses on that same page.

---

## Customer reviews

The reviews of the site's own Google listing, imported into the `Review` entity of [c975L/UiBundle](https://github.com/975L/UiBundle) — which holds in the same table what visitors write on the site, the two being the same thing seen from two sides, and only `Review::$source` telling them apart.

**This bundle brings the platforms, Ui owns the reviews.** The entity, its repository, the moderation screen, the collection source displaying them and their theme tokens are all Ui's; what lives here is the `google_reviews` block, the connection to each platform (`ReviewsSourceInterface`), the import (`ReviewSynchronizer` and its command) and the push-back of a public reply (`ReviewReplyPublisher`, which implements Ui's `ReviewReplyPublisherInterface`). A site bringing no platform at all still gets a moderation screen, one that knows there is nothing to push.

Ui's **`ui-enable-reviews`** key (bool, `false` by default) governs what visitors write on the site - its form, its `collection` source - and not the Google reviews: the import, the moderation screen, this bundle's two guided projects and the `google_reviews` block stay whatever its value, the block showing the Google reviews as soon as one is there to show.

### The public reply, the one thing the site writes back

What the moderation screen may and may not do to an imported review is [c975L/UiBundle](https://github.com/975L/UiBundle)'s business — in short, a review being its author's statement, it can be neither created nor edited nor deleted, only answered and shown or hidden with the list's **Displayed** switch. What this bundle performs is the **public reply**: Ui's screen saves it through `ReviewReplyPublisherInterface`, `ReviewReplyPublisher` pushes it to the platform the review came from, and it is stored only once the platform took it, so a visitor never reads an answer its author never received. Emptying the field removes the reply on both sides.

Sources able to take a reply implement `ReviewsReplySourceInterface` on top of `ReviewsSourceInterface`, so a read-only platform has no method to stub — and `supports()` answers `false` for it, which is what tells Ui's screen not to offer the field.

`ReviewSynchronizer` marks a newly imported review published: the platform moderated it before ever showing it, and holding it for a second moderation here would leave the site's average visibly apart from the listing's. A review it already holds is updated - text, rating, author, avatar, reply - but its status never is, so one hidden from the moderation list stays hidden through every later import. Google reviews arrive **not verified**: Google Maps itself says its reviews are not, an account having written one proving no purchase, and the card's "verified" badge saying otherwise would contradict the listing (L111-7-2).

### The Google reviews block

Pick **Google reviews** (`google_reviews`, *Sections*) in a page's block picker. It draws the Google reviews the moderation list leaves displayed, newest first, as a carousel run by UiBundle's `slider` controller in its freeflow layout, its slides aligned on their start (`sass/_google-reviews.scss`): one card in view on a phone, two on a tablet, three on a computer, playing on its own, paused under the pointer, swiped, with arrows, dots and a pause button. Each card is UiBundle's own `collection/ReviewItem.html.twig`, fed by `GoogleReviewsExtension` (`social_google_reviews(limit)`) exactly as the `collection` block feeds it.

- **Settings**: a title (optional), the seconds between two turns (`5` by default, `0` for arrows only) and how many reviews (empty for all), plus the in-page anchor every section kind offers.
- **Head**: the average of every displayed Google review with its stars, never of the `limit` first ones only.
- **Foot**: "Reviews taken from our Google listing", always printed since reviews can be hidden one by one, and a link to all of them on Google built from `social-google-listing-url`, left out while that key is empty.
- **Nothing to show, nothing rendered**: no review displayed, and the block prints an empty string - no title, no wrapper.
- **Cache**: the reviews' own `ui_reviews` tag (`SocialBlockCacheTagProvider`), emptied by UiBundle on every flush touching a review and by `GoogleReviewsCacheInvalidationListener` when the listing url changes.

The block bar's own "hide" button takes the whole block off a page. The block gallery shows it with sample reviews (`GalleryShowcaseProvider`), its real render depending on the reviews a site holds.

### Connecting the site to Google

The reviews and local posts endpoints live on the Business Profile API, whose access is **not open by default**: the Google Cloud project has to be allowlisted (a form in the Business Profile help centre, 7-10 business days) before its quota leaves 0 QPM. The OAuth app also has to be **published "in production"**, or the refresh tokens it issues expire every seven days.

Once that is done, five config keys are auto-loaded from `config/configs.json` like any other c975L bundle's, via `php bin/console c975l:config:load-all`, under the same **Social networks** drawer:

| Key | Filled by |
| --- | --- |
| `social-google-oauth-client-id` | the admin, from the Google Cloud console |
| `social-google-oauth-client-secret` | the admin — `sensitive`, so encrypted at rest by ConfigBundle's `VaultEncryptor` |
| `social-google-oauth-refresh-token` | the connection itself — `sensitive` |
| `social-google-business-account-id` | the connection itself |
| `social-google-business-location-id` | the connection itself |

The last three are never typed: the Google tile of **"Connections"**, in the sidebar's "Social" submenu, sends the editor to Google's consent screen, and `/social/google/callback` stores the refresh token, then resolves the account and listing the consenting account holds. A site owning several listings edits the two ids by hand afterwards, a picker for a case most sites never meet being a screen built for nobody.

An agency running several client sites fills the same client id and secret on each, and each client consents with their own Google account — so the token stored on one site only ever reaches that site's own listing.

### Routes

This bundle's **only** routes — the Google connection's, the Meta one's (`/social/meta/connect`, `/social/meta/callback`) the LinkedIn one's (`/social/linkedin/connect`, `/social/linkedin/callback`), the YouTube one's (`/social/youtube/connect`, `/social/youtube/callback`), the Instagram one's (`/social/instagram/connect`, `/social/instagram/callback`), the Pinterest one's (`/social/pinterest/connect`, `/social/pinterest/callback`), the TikTok one's (`/social/tiktok/connect`, `/social/tiktok/callback`) and the calendar's iCal feed (`/social/calendar/{token}.ics`, see [Subscribing from a calendar app](#subscribing-from-a-calendar-app)) — and the reason a consuming app now has to import its controllers:

```yaml
# config/routes.yaml
c975l_social:
    resource: '@c975LSocialBundle/src/Controller/'
    type: attribute
```

### Doctrine mapping and migration

The `Review` table is mapped and migrated with [c975L/UiBundle](https://github.com/975L/UiBundle)'s own entities, as its readme describes. This bundle owns its entities, `SocialPost` and its `SocialPostTarget`s (what the publication prepared, one target per network), `SocialMedia`, `SocialSeries` (a series' settings, its posts linked to it) and `SocialSlot` (the slots of the template week), mapped automatically - their tables are created by the site's own migration:

```bash
php bin/console doctrine:migrations:diff
php bin/console doctrine:migrations:migrate
```

### Importing

```bash
php bin/console c975l:social:reviews:sync              # every configured source
php bin/console c975l:social:reviews:sync --source=google
```

Meant for cron, never for a page render: platform quotas are counted per call, and a site has to keep serving its reviews while they are down. Each run upserts on `(source, external_id)`, so re-running updates rather than duplicates, and the platform stays authoritative on every field — a reply withdrawn there disappears here too, and a review deleted there is removed here as well. That removal is skipped when a run brings nothing back at all, an empty answer being what a revoked token or an exhausted quota looks like. An unconfigured source is stepped over rather than failing the run.

**Nothing to schedule by hand**: `SocialMaintenanceTaskProvider` declares that run nightly through ConfigBundle's `MaintenanceTaskProviderInterface`, so a site installing the bundle gets it and one removing it stops running it, neither having anything to edit in its own `MaintenanceSchedule`. It is declared whatever the config says — the command steps over a site that configured no source, and one turning the reviews back on gets what came in meanwhile.

Invalidating the cache of the blocks displaying the reviews travels with the entity, in [c975L/UiBundle](https://github.com/975L/UiBundle) — a sync leaves no stale block behind, with nothing to call by hand.

### Watching over the connection

`GoogleReviewsHealthCheckProvider` contributes one row to ConfigBundle's health check page (kind `social-google-reviews`), run by `c975l:health-check:run`. It exists because this is the one place the bundle fails without anything looking wrong: a refresh token is revoked by a password change, by an owner leaving the listing, or on its own every seven days while the Cloud project is unpublished — and the import then stops while the site keeps serving the reviews of the last successful run.

Reading the config cannot tell a live token from a revoked one, both being a plain string, so the check asks Google for an access token. It reports, in order: nothing at all while no Google application is declared - the reviews switched off still checked, the connection also carrying the listing's posts - a **warning** when the keys are stored but the consent screen was never walked through, an **error** carrying Google's own reason when the connection is refused, a **warning** when the connection works but no listing is selected, and **ok** otherwise. Each row links to the Google connection, which is what fixes the first three.

### Tying the site to the listing

`SameAsProvider` implements [c975L/UiBundle](https://github.com/975L/UiBundle)'s `SameAsProviderInterface`, so a page carrying a `contact_details` block publishes, in its `sameAs`, the Google listing and every social link this bundle already stores — nothing of it is retyped into the contact form.

The listing's public address goes in **`social-google-listing-url`** (`https://www.google.com/maps?cid=…`, the `cid` being permanent where a Place ID is not). It is listed first, being the profile Google reconciles the site against, where a social account only corroborates it, and once only when it is also typed among the links. The same address is the last link of the social links row.

`sameAs` is what states that the site and those profiles are **one business**; the contact block's own `mapUrl` field publishes `hasMap`, which only says a map of the place exists. Both are worth filling, they answer different questions.

### Adding another source

Implement `ReviewsSourceInterface` (`getName()`, `isConfigured()`, `fetch()` yielding `ReviewData`) anywhere in the app: it is auto-tagged by interface, exactly like `MenuProviderInterface` and friends, so there is nothing to declare in `services.yaml`. Add `ReviewsReplySourceInterface` if the platform takes replies.

---

## Publishing on the networks

The site's own contents — a photograph, a story, a product — posted on its **Bluesky** account, its **Facebook** Page, the **Instagram** professional account linked to that Page or connected by itself, **LinkedIn**, its **YouTube** channel for the posts carrying a video, a **Pinterest** board for those carrying a picture or a video, and a **TikTok** account for those carrying a video - ticked by hand once a video is added, neither a draft prepared from a content nor a new post starting on it - and the site's **Google listing**, ticked by hand only, on the posts that count. There is no switch: the publication is on as soon as one network is connected, and nothing is prepared before. The "Calendar" screen is always in the sidebar, saying so while no network is connected; the posts, the series and the drafts to approve are reached from it. Every post is planned at a moment, on one network at least, and prepared as a draft: nothing goes out before someone has read and approved it.

**This bundle publishes, the bundles owning the contents hand them over.** A bundle with something to post implements UiBundle's `SocialContentSourceInterface` (declared there so it needs no dependency on this bundle), auto-tagged by interface: `getNextContent()` picks among the contents not posted yet, `getContent()` reads one again, and `getRepeatAfterDays()` says when a posted one may come back. The sources take turns, the one that had a post least recently being asked first. A source whose contents fall into groups — a gallery's categories — implements `ScopedSocialContentSourceInterface` instead, so a batch of drafts may be drawn from some of those groups. A content that only suits one day — an anniversary — comes from a source implementing `DatedSocialContentSourceInterface`: `getContentForDate()` is asked for the post's planned date whenever one is known, in place of `getNextContent()` and of the groups. A date without content leaves the moment to the next source in turn, and with no source left the moment is passed over rather than ending the series, so a series may hold fewer drafts than moments, and generating one whose moments are all empty keeps nothing, as when the sources ran out; **"Prolong the series"** and `c975l:social:series:prolong` look on past a stretch without content, up to `--until` or a year ahead. With nothing to read but a date, such a source shows nothing in `c975l:social:contents` when its `getNextContent()` answers `null`. Sources without dates keep stopping at the first moment without content, what has run out having run out.

### How a post goes out

Every `SocialPost` holds a moment, **`plannedAt`**, from the start: a draft holds its place on the calendar as well as an approved post. It carries one `SocialPostTarget` per configured network, each with its own text written from **`social-publish-template`** (`{title}\n\n{url}` by default, any `{name}` the content has a value for) and cut to the network's own length. A post is prepared as a **draft** (red on the calendar); **"Approve"** turns its targets not out yet `approved` (green), and `c975l:social:publish`, run every 15 minutes by `SocialMaintenanceTaskProvider`, sends them once their moment has come, to the quarter of an hour. A draft never goes out: `c975l:social:drafts:reminder`, each morning, emails `email-to` the posts due until the day after tomorrow still in draft, from two days ahead until approved, each with its networks still in draft and a link to its panel on the calendar, the dashboard warning of those due within 24 hours. **"Back to draft"** takes an approved post back to a draft, at the same moment. A network refusing marks its target `failed` (orange) with its reason; approving the post again, or "Publish", tries it again. The run emails each refusal to `email-to` (`SocialAdminMailer`, in the site's email layout) with an address opening **"Send the post again"** (`SocialPostCrudController::retryPost()`): the networks that refused and why, **"Send again now"** to send those networks again (`SocialPublisher::retryFailed()`, a draft left a draft), or **"Open to correct"** — once per refusal, a failed target being no longer sent by the run.

![The posts list: each post's content and moment, with its actions to edit, approve, publish at once or delete](.github/images/social-posts.webp)

The posts are handled from the **calendar**: `SocialPostCrudController` (`site-role-editor`) is the post's own screen, opened from a card: the posts have no list (`Action::INDEX` disabled, no search), every action of the screen coming back to the calendar. A draft is opened, its texts and its moment corrected and saved, then approved from its panel with **"Approve"**, or sent at once with **"Publish"**, which sends every target not out yet and comes back to the view it was sent from. On a post's screen, **"Post on"** ticks the networks it goes to: unticked, a text not out yet is dropped (a published one stays, the record of what went out); ticked, a network gets its text written when the post is saved, by the site's AI or the template, approved along with the post when it was. A network the site is not connected to cannot be ticked. Each text carries UiBundle's rephrase button (Donovan), when the site has the writer key.

**Writing a post.** **"New post"** (the calendar's button) opens a post to write, planned at the next quarter of an hour; a **double click** on a coming quarter of an hour of the calendar's week or day, or a day of its month (at 9:00), opens it planned there. Its **"Text"** carries Donovan (rephrase and translation); saved, each network ticked gets a copy cut to its length, then editable on its own - changing the text writes again every text not out yet. Its address is optional: Facebook then posts the text alone, LinkedIn the image or the text alone.

**Photos and videos.** A post's screen holds its own pictures and videos (`SocialMedia`, Vich mapping `social_media`), in their order, each previewed, replaced by a new upload (under a name of its own, a referenced file left alone), described (alternative text), kept for one network or removed. **A media kept for one network** (`SocialMedia::$network`) replaces the others there, as a network's own text replaces the post's: a network with medias of its own goes out with those alone, every other one with the medias kept for none (`SocialPost::getMediasFor()`, read by the publication, its story and `SocialMediaChecker`) - a single picture for a network taking four at most, a carousel for the others, in one post. A media kept for a network the post no longer goes to goes nowhere, said in the panel. A picture is stored once, as a JPEG under `public/medias/social/posts/` by a random name - turned upright, downscaled to 2048 px and its transparency laid on white (`SocialMediaFile`) - the one format every network takes; a video (MP4, MOV) is kept as it is and measured by `ffprobe` where the host has it. With none, a post prepared from a content goes out with that content's picture. Each network declares what it takes (`NetworkPublisherInterface::getMediaRules()`, read from its own documentation: Bluesky 4 pictures or one MP4 video of 10 min; Facebook 10 pictures or one video; Instagram a picture or a video required, a carousel of 10 mixed, Reels 3 s to 15 min; LinkedIn 20 pictures or one MP4 video of 3 s to 30 min; YouTube one MP4 or MOV video and nothing else, the content's picture being no stand-in - `MediaRules::$videoRequired`; Pinterest one picture, JPEG or PNG, or one MP4 or MOV video of 4 s to 15 min, required; TikTok one MP4, MOV or WebM video of 3 s to 10 min and nothing else, the account's own limit checked with its choices). `SocialMediaChecker` says on saving what a ticked network does not take, and refuses the post's approval until it does. Several pictures go out as Bluesky's images, a Facebook multi-photo post, an Instagram carousel or LinkedIn's multiImage; a video as Bluesky's video, a Facebook video - a **Facebook Reel** when it is vertical (9:16, 540 px wide at least) and lasts 3 to 90 s, the format Facebook shows beyond the Page's followers, its file sent to Meta rather than fetched, which a robots.txt keeping Meta's crawlers away would refuse -, an Instagram Reel, a LinkedIn video, a YouTube video (its text's first line the title, the rest the description, a Short on its own when vertical and under three minutes) or a Pinterest video pin, the publication waiting up to five minutes for Instagram, LinkedIn and Pinterest to process it, and asking Instagram again while it says the media is not available yet. **"Add from the site"**, on a saved post's screen, takes pictures and videos from the libraries other bundles offer through UiBundle's `PickableMediaProviderInterface` (UiBundle's media library, GalleryBundle's photographs and videos, `SocialMediaPicker`): a picture is copied as the post's own JPEG, a video only referenced. Each keeps the content it was picked from (`SocialMedia::$sourceType`, `$sourceId`), which the post holds - reserved, then published - as long as the media stays on it. **`social-media-retention-days`** (90 by default, 0 keeps everything): `c975l:social:media:purge`, nightly, deletes the uploads of the posts gone out on every network they have past that delay, and the JPEG copies Meta downloaded - the posts stay.

**A series.** **"Generate a series"** (the calendar's button) prepares several drafts at once, from a first moment, every N days (1 every day, 2 every other day, 7 every week), on some days of the week (Mondays, or Monday, Wednesday and Friday…) or every month (on the first moment's day, the last day of a shorter month): one text for all, a different text for each written by the site's AI from one instruction (`SocialPostWriter::variants()`, at the length of the shortest network ticked), or the site's next contents (`SocialPublisher::prepareDrafts()`, some sources or groups of them). A content without a picture is passed over for the next one with one, no draft going out without a picture - unless the series gives every draft its own picture or video. With a text or the AI, sources ticked give each draft the picture of a content picked among them (`SocialPublisher::createFromSources()`, at random for a gallery), the draft keeping its text and the content's title - a three-a-day plan (colour in the morning, flowers at noon, black and white at night) being three series with their own start and groups. The content is reserved as soon as its draft exists. On the draft's screen, **"Change the content"** (`SocialPublisher::redraw()`/`changeContent()`) draws another one at random in the same group (one with a picture, unless the post has its own) or takes one chosen among those still free, the former one freed with it and the texts written again for the new one (a post with its own text keeps it) — offered while nothing has gone out, for a source implementing UiBundle's `BrowsableSocialContentSourceInterface`. `SocialContentStatusProvider` implements UiBundle's `SocialContentStatusProviderInterface` the other way round, so the bundle owning the contents shows which ones are reserved or published in its own lists - a post's own content and the ones its medias were picked from alike, one gone out staying published whatever a later post reserves it for. A picture or a video given goes with every draft written, stored once under `public/medias/social/series/` and only referenced - the purge leaves it, "Delete the series" removing it. **"Also as a story"** ticked on the series (`SocialSeries::$story`) ticks it on each draft's networks taking one (Facebook and Instagram, see [Story](#connecting-the-networks)), its prolongations' included. The series is kept with its settings (`SocialSeries`, each post linked to it): its drafts show in red on the calendar, are corrected, then approved one by one, together with **"Approve the selection"** on the series' page or the drafts' page, or all at once from the calendar's panel. **"View the series"**, in the panel of any of its posts, opens its page (`SocialCalendarController::series()`, route `social_calendar_series`) - the calendar's **"Series"** button opening the one still running that ends first, else the one ended last, the calendar when there is none: its coming posts side by side, each approved or taken back to a draft, the drafts checked approved together by **"Approve the selection"** (every one checked to begin with but those a link sets aside, `?aside=12,15` naming the drafts a review would leave drafts, "Select all" checking or unchecking them all), its connected networks ticked or unticked on their badges, a picture or a title opening the calendar's panel of the post (a video played at its size, a post without any picture saying so, a copy duplicated there coming back to the page) - a post approved from that panel opening the next draft's once the page reloads -, filtered by what is left to approve, the other series still running a click away, the ended ones folded under **"Ended series"** with their end date, the last one first - a post's screen opened from there coming back to it once saved. **"Prolong the series"**, at the top of that page or on any of its posts' screen, makes as many drafts again from the moment after its last post, with the same settings and the same media (`SocialSeriesGenerator::prolong()`). **"Delete the series"**, beside it, counts what goes and what stays on a confirmation page, then cancels its posts not gone out anywhere, keeps those gone out as the record of what was sent (outside any series) and removes its media once no post shows it, a copy made outside the series included (`SocialSeriesDeleter`, route `social_calendar_series_delete`) - a post being sent at that moment keeping the series, to try again. `c975l:social:series:ending`, nightly, emails `email-to` the series whose last post comes within **`social-series-ending-days`** (3 by default, 0 for none), each with a link to its page where "Prolong the series" is one click away (imported drafts linking to the calendar's week of their last one), once per ending - a prolonged series announced again when its new end comes near.

**The communication plan.** The menu's **"Communication plan"** (`SocialSlotsController`, route `social_slots`) is where a site's plan is read and kept: its template week, its highlights of the year (`SocialHighlight`: a title, a day, once or every year, and what to post about it, `findBetween()` placing them on their days, a 29 February only on leap years) and its tone, the `social-ai-guidelines` config shown as it is, edited in the configuration. Each slot carries its **instructions** (`SocialSlot::$instructions`): what goes out on it, where its content comes from and how it is made, read in its editor. The week shows one line per slot (its time, its name, its pace); a click or **"New slot"** opens the editor below it, the series, highlights and tone folded under it. Nothing on it is tied to a site: what a slot or a highlight says is the site's own text, in the database. The template week lays the site's publishing slots on a week (`SocialSlot`): a name, a quarter of an hour, and a pace - every week on a day, every other week counted from the week of its first day (`startsOn`, the 53rd ISO week of a year changing nothing), once a month on a rank of a day (the 1st, 2nd, 3rd, 4th or last Friday) or on a date (the 12th, the last day of a shorter month). `SocialSlotCalendar` reckons their moments, read nowhere else. A series tied to slots is prolonged on them rather than at the time of its last post, from now on for one ended a while ago (no prolongation ever making a draft in the past) (`SocialSeriesGenerator::prolongMoments()`, `SocialSlotFinder`), so moving a slot moves its next prolongations; its drafts already made come back onto the slots with **"Move the drafts back onto the slots"** (`SocialSlotRelayer`), offered on the screen once some stand off them - a post approved, refused or gone out never moving. A slot given a key (`slotKey`) is named by imported drafts (`"slot"`, below). Two slots falling on the same minute are flagged in red. **The plan of the coming days** (`SocialSlotPlan`, read by `c975l:social:plan --until` and the MCP tool `social_plan`) lays every moment of the slots up to a day with the post holding it or left empty - a slot without content stays empty, said rather than filled with something else -, the posts off the slots too, how many go out each day, what a network would refuse in each and a post going out with neither picture nor video, then each series drawing from the contents on the slots with the moments it still has to fill and the contents with a picture left, then the highlights of the period with their instructions and the posts of their day, one without any flagged (`withoutPost`): what a monthly check reads before the drafts are approved, nothing written. Each moment's slot comes with its instructions, so that whoever writes the missing posts reads what the slot is for. **Two posts never go out at the same minute on a site**, whatever their networks - one post goes to several networks, each with its own text if need be: an import, the MCP endpoint, a card dropped on the calendar or the post's screen (the `FreeMinute` constraint on `SocialPost` and on the moment of "Prepare from a page") putting a post at a minute another one holds is refused, naming it (`SocialPostRepository::findTakenAt()`); a copy goes to the next free quarter of an hour, and a prolongation, on slots or at its pace, skips such a minute, said on the button's message and by `c975l:social:series:prolong` without failing.

**Imported drafts.** Posts whose texts are written elsewhere - each its own idea, picture and first comment, which no series draws from the site's contents - come as a JSON file, made into one series of drafts by `c975l:social:draft` (`SocialDraftImporter`, mode `import`): `{"title": "...", "posts": [{"at": "2026-11-02 09:30", "networks": ["linkedin"], "text": "...", "comment": "...", "media": "card.png", "url": "..."}]}`, a picture's path read from the file's folder and copied as a series' media is - a list of paths (`"media": ["page-1.jpg", "page-2.jpg"]`) giving the post several pictures in their order, an Instagram carousel or several images where the network takes them, and `"medias"` a network its own ones in their place there (`"medias": {"bluesky": "board.jpg"}`, written as `media` is, a network not among `networks` or no picture refused) - each `at` written `YYYY-MM-DD HH:MM` and still to come, or a day `YYYY-MM-DD` with `"slot"` naming a slot of the template week by its key, the slot's time taken that day (a day it does not fall on, or a slot unknown, refused). A post the file makes or moves to a minute another post holds, on the site or in the file, is refused; one left where it is never is, so a file imported again keeps going. Every mistake of the file is listed before anything is written. They wait in red on the calendar like any draft; the series is not prolonged, its ending being announced so that the next ones are imported. **A post given a `"key"`** (unique in the file) is imported again rather than twice: the series of the same title is taken up again (a file giving no post a key makes a new one, a note saying so), and the post of that key in it is left as it is when nothing changed (its approval kept), updated and taken back to a draft when its moment, networks, text, comment, link or pictures changed (the pictures read by their content, in their order, with the network each is kept for), and never touched once it went out on any network (`SocialPost::$importKey`, `$importHash`). A keyed post whose moment is gone is no mistake of the file: left as it is, never made. A post a former import made without a key, at the same moment on the same networks, takes the key - its approval kept when it says the same. A file giving keys gives one to every post, and the series taken up is the latest one of its title made with keys. A keyed post still to come whose key left the file (renamed, removed) is taken back to a draft, a note naming it - delete it on the calendar if it should not go; only between the first and last moments of the file, the posts before and after belonging to another file of the same title (a month each) and left as they are, the approved ones named by a note: a post removed at either end of the file is deleted on the calendar. The same file can so be imported again after each correction. **A post saying the content it was written from** (`"source": "book:12"`, a source type and the content's id) holds it as a series' draft holds its own: it is reserved, then published, and no series nor other import offers it again (its link the content's when the post gives none). Several posts of the file may name the same content - the same idea on several networks or days; a content held by a post to come of another series is refused, one gone out being posted again when the file chooses it; a source removed from the file frees its content, the post written by hand again. Without `"media"`, the post goes out with the content's picture, shown on its card. `c975l:social:contents` lists what is still free in each source, named that way - what posts written elsewhere are chosen among, the site keeping the trace of what went out.

**"From an address"**, the calendar's button, prepares a draft of any page, of this site or another, read from its Open Graph tags, at the moment chosen. Deleting a post cancels it, from its own page or the calendar's panel, the last two keeping a post gone out, each refusing while "Publish" is sending it (`SocialPublisher::delete()`), its page going back to the calendar or the series it was opened from; a content posted once is not offered again, whatever its targets became.

```bash
php bin/console c975l:social:publish                 # what the schedule runs: the approved posts whose moment has come
php bin/console c975l:social:publish --dry-run       # what each network would receive, sent nowhere
php bin/console c975l:social:publish --force         # outside prod, where nothing planned is sent otherwise, for a deliberate test
php bin/console c975l:social:publish --url=https://example.org/page --at="2026-10-06 09:00"   # a draft of a page, planned then (the next quarter of an hour by default)
php bin/console c975l:social:comments:check          # the new comments, by email (see below)
php bin/console c975l:social:drafts:reminder         # the posts due until the day after tomorrow still in draft, by email (--dry-run to list them)
php bin/console c975l:social:draft drafts.json --dry-run   # the drafts a JSON file describes, checked and listed, written nowhere
php bin/console c975l:social:draft drafts.json             # made, as one series waiting for approval - again after a correction, the keyed posts updated
php bin/console c975l:social:contents --json             # the contents still free in each source ("book:12"), what an imported draft's "source" names
php bin/console c975l:social:plan --until=2027-01-05      # each coming moment of the template week with its post or left empty, the posts of each day, what a network would refuse, a post without picture (a repost aside), and the series running out of contents (--json for a script)
php bin/console c975l:social:series:prolong --until=2026-12-31 --dry-run   # the running series and those tied to a slot, the drafts each would gain and where it would end, written nowhere
php bin/console c975l:social:series:prolong --until=2026-12-31             # each prolonged until that day, as "Prolong the series" does, none past it
php bin/console c975l:social:series:prolong 4 7 --until=2026-12-31         # the series named, even ended ones
```

`--dry-run` shows every network, configured or not, so the texts can be read before any credential is plugged in. It still writes the JPEG copy Meta would download (see below), being the one the post will use.

**A text per network.** A drafts file's `"texts"` gives a network its own text, `text` being cut for the others, so that one post goes everywhere: `{"networks": ["facebook", "bluesky"], "text": "...", "texts": {"bluesky": "..."}}`. A network named but not among `networks`, or a text empty or too long for it, is refused before anything is written. Taken out of the file, its text stays until `text` changes, as a text corrected by hand.

**Reposts.** A network implementing `RepostPublisherInterface` - Bluesky - shares another account's post as it stands. A post of a drafts file becomes one by naming that account, its `url` being the link the post carries and `text` what the calendar shows, never sent:

```json
{"key": "2026-11-12-a", "at": "2026-11-12 12:00", "networks": ["bluesky"], "text": "Repost: new story", "url": "https://example.org/story", "repost": "other.bsky.social"}
```

It waits for approval like any draft, the post's screen and the calendar's panel saying its text is never sent; unticked then ticked again, it still reposts (`SocialPost::takeDroppedRepost()`). Published, it looks for the latest post of the account carrying that exact link on Bluesky's public AppView, which takes no token between the two sites, and reposts it; a post not out yet fails the target, and **"Post again"** tries once it is. Reposting is a permission asked at the next consent only: a site that reposts connects Bluesky again, and the others stay connected as they are. A file naming a repost on a site not connected again is refused at the import.

**Made for kids.** A post of a drafts file going to YouTube answers for its own video with `"made_for_kids": true` or `false`; left out, `social-youtube-made-for-kids` applies. Anything else than a boolean, or an answer on a post without YouTube among its networks, is refused before anything is written. YouTube unticked then ticked again on the post's screen, the answer comes back (`SocialPost::takeDroppedMadeForKids()`).

**New comments.** Bluesky, Instagram and YouTube send no email for each comment. **`social-comments-alert-days`** (0 by default, which reads nothing) sets how many days a post is watched: every three hours `c975l:social:comments:check` reads the count of comments on the networks implementing `CommentCountPublisherInterface` - Bluesky, Instagram and YouTube - and sends "email-to" one email of the new ones, each with its post's address and the text of its newest comments (`latestComments()`, up to `SocialCommentChecker::QUOTED` per post, asked only when some are new, cut at 280 characters, each followed by its own address - `PostComment::$url`, the post's address followed by `c/<id>/` on Instagram, `&lc=<id>` on YouTube, the reply's own post on Bluesky - to answer or delete it there), so that one needing no answer is seen without opening the post. The text needs `instagram_business_manage_comments` on Instagram (`instagram_manage_comments` through a Page, which `MetaGraphClient::SCOPES` does not ask) and `youtube.force-ssl` on YouTube: a connection made before reads the count alone, the email saying so with the "Connections" address, until the network is connected again; Bluesky reads it with no token. A post gone out within the last four hours counts from nothing; what an older post holds at its first reading is no news, so that turning the alert on sends no burst. A post a network no longer shows is left for the next check, its count kept. LinkedIn and Facebook already tell of each comment, Meta refusing a Page post's count without `pages_read_user_content`, and TikTok and Pinterest offer no official way to read them. `--dry-run` shows the email and remembers nothing.

### Texts written by the site's AI

Where the site has an AI key - UiBundle's writer one ("Donovan (Writer)"), `ui-ai-assistant-writer-*`, whatever provider it names (Euria, OpenAI, Anthropic) - `SocialPostWriter` writes each network's text in one call: the network's own rules (length, hashtags, where the link goes, written in the bundle and the same for every site), the site's tone from **`social-ai-guidelines`** (audience, emojis, words to avoid) and the last three texts the site published on that network. A text it leaves out, writes too long or cannot be read is written by `social-publish-template` as before, and so is every text on a site with no key, or on a `--dry-run`, which never calls the AI. Its spend is recorded under its own `AiUsage` feature, `social_post`.

### The calendar

![The publications calendar, month view: drafts to approve in red, approved in green, failed in orange, published in grey](.github/images/social-calendar.webp)

The **"Calendar"** screen (`SocialCalendarController`, sidebar "Social", `site-role-editor`) is where the posts are handled, its buttons writing a new one, preparing one **"From an address"**, generating a series, and opening the **"Series"** and the **"Drafts to approve"** - none of them a sidebar entry of its own. It opens on the current **week**, drawn as a grid of quarters of an hour from **`social-calendar-hour-start`** to **`social-calendar-hour-end`** (6 to 23 by default, a post outside them shown at the grid's edge), with a **day** view (the week's grid on one day, opened on today when the period shown holds it) and a **month** view one click away, a day's date in the week or the month opening that day: the posts that went out, at the moment they did - one card per run in the week, a network sent more than a quarter of an hour later getting its own, and one card per post and day in the month - and every post still to go out at its own moment, coloured by its state - a dashed red edge a draft, green approved, orange refused somewhere, grey gone out - each with its own glyph, a legend above the grid saying which is which, and a film glyph on a card a video goes out with. Every network shows as its own glyph on its official colour, greyed while the site is not connected to it, and a row above the grid says which ones are, with a link to "Connections". Its styles are `sass/management.scss`, compiled to `public/css/management.min.css` and loaded on the management screens only.

- **Drag** a card (UiBundle's `pointer-sort.js`, mouse and finger alike; it follows the pointer and snaps to the quarter of an hour under it) onto a coming quarter of an hour of the week, or a coming day of the month where it keeps its time of day, to plan it there; its approval does not change. A post gone out everywhere does not move. The move is saved at once and the page reloaded; the controller dispatches a cancelable `social-calendar:saved` first, for a page refreshing itself otherwise.
- **Double-click** a coming quarter of an hour, or a day of the month, to write a post planned there (see "Writing a post" above).
- **Click** a card to open its **panel** beside the calendar (`_social_calendar_panel.html.twig`): its state and **"Full screen"** at the top, then the button approving it or taking it back to a draft - the same move as a drag -, **"Publish"** sending it at once on the networks it has not gone out on yet (the post's own `publishPost` action and its token, shown while one is), for a post of a series its previous and next coming posts a click away (arrows in the panel's header, `SocialPostRepository::findComingIdsBySeries()`), **"View the series"** opening its page and **"Approve the series"** approving its coming drafts at once (one whose moment is gone left alone, one refused by a network left to its own button, one whose medias a network refuses left a draft with its reason - the same check as **"Approve the selection"**, `SocialPostApprover`), the field of its moment and its **"Reschedule"** button (read in the server's time zone, to the quarter of an hour), its medias - a picture opened larger in UiBundle's lightbox (`c975LUi:Image:Zoom`), a video played over the page with its sound, from the keyboard as well -, and each network's text, corrected there and saved together (route `social_calendar_texts`, an empty text or one past its network's limit refusing the save, a text gone out on its network read only), the connected networks it goes to, ticked and saved by **"Save networks"** (route `social_calendar_networks`, a network ticked getting its text written, until the post went out anywhere), and **"Dupliquer"**, the post written again as a draft the day after, its medias, first comments, reshares, stories and "made for kids" answer its own - the last three only where the network still offers them (route `social_calendar_duplicate`, `SocialPostDuplicator`). A network that refused the post, or its first comment, shows why under its text with **"Post again on …"** (or **"Send the comment again on …"**), sending that network alone at once (route `social_calendar_retry`, `SocialPublisher::retryFailed()`), a text corrected there saved first. A drop or networks ticked that a network's media rules refuse is warned at the top of the panel, as the post's screen does, and Escape closes the panel unless it is typed in one of its fields or closes a modal. A refusal is said, and a removal confirmed, in EasyAdmin's own modal (`_social_calendar_dialogs.html.twig`, Bootstrap's `Modal`), the page reloading once it is closed. The post's screen stays a link away for the text every network's own is cut from and its rephrasing (a click with Ctrl or Cmd on a card opens it straight away); opened from the calendar, as a new post double-clicked there, it comes back to the calendar once saved, in the view it was opened from - through "Add from the site" and "Change the content" too. The medias are **dragged** into another order, **kept for one network** with the list under each - offered once the post goes to more than one - or **removed** there (route `social_calendar_medias`, `networks[<media id>]` posted for the network, a network the post does not go to ignored, saved at once, the panel alone read again with what a network would refuse in them, and the card taking the post's picture), with **"Add from the site"** and **"Change the content"** a link away; pictures and videos of the post's own are **dropped** on the dashed zone under them, or picked from the computer by a click on it (route `social_calendar_upload`, several at once, added after the others and stored as the post's screen stores an upload - a file of another type refusing the whole drop, said). All of it until the post has gone out on a network, which keeps what it went out with.
- **Drafts to approve**: the calendar's button opens every post still to go out until a day - the 5th of next month by default, another chosen in its date field (route `social_calendar_drafts`, `?until=YYYY-MM-DD`, `site-role-editor`) -, every series mixed and the posts off series, side by side and grouped by day as a series' page lays them, each card naming its series. They are approved one by one, the drafts checked together (**"Approve the selection"**) or every draft of the period once confirmed (**"Approve all"**), whatever their series (route `social_calendar_drafts_approve`, `SocialPostApprover`, a post no longer a draft said rather than dropped, one whose medias a network refuses left a draft with its reason); their networks are ticked on their badges and their panel opened as on a series' page. A post's screen opened from there comes back to the page on its default period.
- **Drafts due**: a post planned within 24 hours with a network still in draft - which that network will not receive - is said on the `/management` dashboard by `SocialDraftAlertProvider` (implements ConfigBundle's `AlertProviderInterface`, `SocialPostRepository::findDraftsPlannedBetween()`), the calendar opening on the first one's day with its panel, and emailed from two days ahead, each morning, by `c975l:social:drafts:reminder`.

#### Subscribing from a calendar app

The calendar can also be read from **Outlook, Evolution or Google Calendar** (and from there on Android), read-only, as an iCalendar feed (`SocialCalendarFeed`, RFC 5545): one 15-minute event per post at its moment, from two months back to a year ahead, its state in brackets before its title (`[To approve]`, `[Approved]`…), its networks and text in its description and as its categories, a link back to the calendar's week.

1. On the calendar, unfold **"Subscribe from a calendar"** and click **"Create the address"**: a secret address `https://<site>/social/calendar/<64 hex>.ics` appears (`SocialCalendarFeedController`, route `social_calendar_feed`, outside `/management` since a calendar app holds no session — the token, kept in the restricted, encrypted config **`social-calendar-ics-token`**, is its only key).
2. Copy it into the calendar app:
   - **Evolution**: *New → Calendar*, type **"On the Web"**, paste the address; refreshed at the interval you choose.
   - **Google Calendar**: *Other calendars → + → From URL*; it then shows on Android. Google refreshes it every few hours, at its own pace.
   - **Outlook**: *Add calendar → Subscribe from web*.
3. **"Renew the address"** replaces the token: the former address answers a 404 from then on — what to do if it leaked.

A wrong or withdrawn token answers a plain 404, telling nothing of the feed. The route needs nothing more than the bundle's controllers being imported (see [Routes](#routes)), and no `access_control` rule may cover `/social/calendar`.

#### One calendar for several sites

Several sites posting on the same accounts (a company site, its blog, its short links…) each keep their own calendar, and none shows the whole week — nor that two of them post on Bluesky the same morning. One of them can gather the others, without the bundle knowing anything of your sites:

1. On **each** site, create its feed's address as above.
2. On the site gathering them, paste the others into the config **`social-calendar-shared-feeds`** (restricted, encrypted, JSON), each site's name then its address:

   ```json
   {
       "blog": "https://blog.example.com/social/calendar/<64 hex>.ics",
       "short links": "https://short.example/social/calendar/<64 hex>.ics"
   }
   ```

3. Subscribe your calendar app to **that** site's feed only.

Its calendar then shows the other sites' posts too, greyed and read-only (no drag, no panel), their site's name on them, a click opening the post on its own site. Its feed adds them, their site's name in brackets before their title. The feeds are all asked at once by `SocialSharedCalendar`, off the private network (an address there is said unreachable), with a 3-second timeout, and each kept 10 minutes in `cache.app` (a failure, 2): a feed down, an address refused (its key renewed on the other site, to paste again), garbled, or an entry without an address only leaves that site out, said by its name and never by its address, which holds its key, said in small on the calendar and as a dashboard alert (`SocialSharedCalendarAlertProvider`, which reads the last failures from the cache and never a feed). The feeds are parsed by `SocialCalendarParser`, a minimal reader of what `SocialCalendarFeed` itself writes — no dependency.

No loop: a site reads another's feed with `?own=1`, which answers its own posts alone, and the posts it shares carry `X-SOCIAL-SHARED`, skipped when read — two sites may list each other. An entry giving the site's own feed is refused, its posts would show twice.

### Connecting the networks

Before connecting anything: `site-url` holds the site's public https address. Every network is connected from **"Connections"**, in the sidebar's "Social" submenu: one tile per network, saying whether it is connected, its app still to set up, or neither, and listing the accounts it reaches, each opened on its network in a new tab. Connect from the production site: the networks call it back on its public address, and Bluesky's tile refuses any other host.

![The connections screen: one tile per network, saying whether it is connected or its app still to set up](.github/images/social-connections.webp)

#### Bluesky, step by step

1. Optionally fill `social-bluesky-handle` with the account to post as (`name.bsky.social`, or a custom domain handle). Left empty, you pick the account on Bluesky's page.
2. Open **"Connections"** and click **"Connect"** on the Bluesky tile, sign in on Bluesky if asked, and allow access.
3. Back on the dashboard, a success message confirms it; `social-bluesky-oauth-session` and `social-bluesky-handle` are filled.

Nothing to create on Bluesky's side. If the connection is revoked in Bluesky's settings, click the link again.

A site whose posts need a content warning picks it in **`social-bluesky-label`**: `sexual` (suggestive), `nudity`, `porn` or `graphic-media` (violent or gory), `none` by default. Every post then carries it as a self-label (`com.atproto.label.defs#selfLabels`), and Bluesky's apps blur it from the start for whoever does not want that content, as Bluesky's rules require for adult content.

**Language.** A post is written in its content's language (UiBundle's `SocialContent::$locale`), which a multilingual site corrects on the post's screen (`SocialPost::$locale`, the site's languages from `SiteLocales`); Bluesky files the post under it (`langs`), the site's default language otherwise.

#### Facebook Page and Instagram, step by step

Meta needs an app, created once by whoever manages the Pages. Kept in development mode, it works for its own administrators on the Pages they manage, with no App Review and no Business Verification. One app can serve several sites.

1. On [developers.facebook.com/apps](https://developers.facebook.com/apps), click **Create app**, give it a name and a contact email. No business portfolio is needed.
2. Pick the use cases **"Manage everything on your Page"** and **"Manage messaging & content on Instagram"**, choosing its **"API setup with Facebook login"** variant — together they bring `business_management` (the Pages held through a business portfolio), `pages_show_list`, `pages_read_engagement`, `pages_manage_posts`, `instagram_basic` and `instagram_content_publish`.
3. In **Facebook Login for Business > Settings**, add to **Valid OAuth Redirect URIs** one line per site: `https://<your-site>/social/meta/callback`. Keep Strict mode and Enforce HTTPS on.
4. In **App settings > Basic**, fill the privacy policy URL (and the terms of service and data deletion URLs) with the site's own pages, then copy the **App ID** and, after clicking **Show**, the **App secret**.
5. Set them on the site as `social-meta-app-id` and `social-meta-app-secret`.
6. Click **"Connect"** on the Facebook et Instagram tile of **"Connections"** and allow access with the Facebook account managing the Page, ticking that Page and its Instagram account under **"Edit access"**. An account managing several Pages is sent back to **"Pick the Page"** (`Management\SocialMetaPageController::index()`): one card per Page, the Instagram account Meta links to it shown with its `@` handle, the one picked becoming the site's. `social-meta-page-id`, the Page token and `social-meta-instagram-id` are filled; without an Instagram professional account linked to the Page, only Facebook is connected, which the success message says.

Leave the app **unpublished**: publishing it triggers Meta's App Review, only needed if other people's Pages were to be connected. Instagram posting also needs the Instagram account to be a professional one (Business or Creator), linked to the Page in Meta Business Suite.

**Story.** On a network implementing `StoryPublisherInterface` - Facebook and Instagram - each post's screen offers **"Also as a story"** under that network's text: ticked, the post goes out, then its video or its picture goes out as a story, seen for 24 hours. The post's first own video comes first - vertical and 60 s at most, what Meta takes as a story -, sent to Facebook in the reel's three phases on `/video_stories` and to Instagram as a `STORIES` container with its `video_url`. Without one, the picture is the post's first own one, the content's image otherwise, drawn 9:16 at 1080 x 1920 on the site's background (`SocialImageExporter::storyUrl()`, `SocialStoryComposer`), a site's square included, under the post's title in `theme-font-family-title` and `theme-color-primary` and above the site's name (`site-name`) in `theme-font-family-body`. A picture narrower than 0.6 fills the screen and keeps it, its texts in a band of the site's background across it. A colour that does not read on the background gives way to `theme-color-text`, then to black or white. GD draws with TrueType alone and the site serves WOFF2, so `SocialFontProvider` fetches each family's TTF from Google Fonts once and keeps it under `var/social-fonts`: a title font Google Fonts does not have refuses the story, a body font it does not have gives way to the title's. The picture goes out: Facebook gets it uploaded unpublished then made a Page story (`/photos` then `/photo_stories`), Instagram as a `STORIES` container. A story created through the API takes no text, link nor sticker: it never leads to the post, and its text is in the picture. The site's default image (`og-image`, a content without a picture of its own) unticks the story without reporting a refusal: a video goes out all the same. The permissions are those already asked for. A refused story leaves the post published, emailed like a refusal, and "Send the post again" sends the story alone (`SocialPostTarget::isStoryPending()`); a post with neither video nor picture unticks it, its reason kept. A JSON draft takes it as `"story": true`.

#### LinkedIn profile, step by step

LinkedIn needs an app too, created once by the member whose profile the posts go out on. Its two self-serve products are enough to post on that member's own profile: no review, no partner program. One app can serve several sites.

1. On [linkedin.com/developers/apps](https://www.linkedin.com/developers/apps), click **Create app**. LinkedIn asks for a **LinkedIn Page** to attach it to, even to post on a personal profile: pick a Page you administer, then verify the association from the link LinkedIn generates (**Settings > Verify**), opened by an admin of that Page. Fill the privacy policy URL with the site's own page, and upload a logo.
2. In **Products**, request **"Share on LinkedIn"** and **"Sign In with LinkedIn using OpenID Connect"**. Both are granted at once and bring the `w_member_social`, `openid` and `profile` scopes. Leave **"Community Management API"** out of this app: it is the one posting on a Page, and LinkedIn wants it alone in an app of its own (see [LinkedIn Page, step by step](#linkedin-page-step-by-step)).
3. In **Auth > Authorized redirect URLs for your app**, add one line per site: `https://<your-site>/social/linkedin/callback`.
4. Still in **Auth**, copy the **Client ID** and the **Primary Client Secret**, and set them on the site as `social-linkedin-client-id` and `social-linkedin-client-secret`.
5. Click **"Connect a profile"** on the LinkedIn tile of **"Connections"**, sign in with the member's account and allow access. The access token and the member's id are filled.

**LinkedIn hands a self-serve app no refresh token** (a Page app gets one, see below): the access token lasts 60 days, and the profile has to be connected again before then - the LinkedIn tile and the health check say when the end is near, and `c975l:social:linkedin:reminder`, nightly, emails `email-to` 14 days ahead, then 3, with the address of "Connections".

**First comment.** LinkedIn shows a post carrying a link to fewer people. On a network implementing `FirstCommentPublisherInterface` - LinkedIn alone today - each post's screen offers a **"First comment"** under that network's text: filled in, the post goes out without its link card (its picture alone) and the site comments it right away, as the post's author, with that text - the link written there after a short sentence. The comment goes through LinkedIn's unversioned `/v2/socialActions` endpoint, the one the self-serve "Share on LinkedIn" product documents: its versioned `/rest` twin answers a 403 (`partnerApiSocialActions`) to any app without the Community Management API. A refused comment leaves the post published: it is emailed like a refusal, and "Send the post again" sends the comment alone (`SocialPostTarget::isCommentPending()`). Left empty, the post goes out with its card as before. On a Page, the comment goes through the same endpoint with the Page as its actor: whether LinkedIn takes it there is still to be checked once a Page app is granted.

#### LinkedIn Page, step by step

Posting on a **LinkedIn Page** (an organization) rather than on a profile takes the **Community Management API**, which LinkedIn grants on request and wants as the **only product of its app**: a site posting on a Page has an app of its own for it, without OpenID Connect - the member is read through `/v2/me` and the Pages they administer or post for as content administrator through `/rest/organizationAcls`, their names read in one call.

1. On [linkedin.com/developers/apps](https://www.linkedin.com/developers/apps), create a **dedicated app**, attached to the Page the posts go out on and verified by an admin of that Page (**Settings > Verify**).
2. In **Products**, request **"Community Management API"** alone. Access starts at the **Development tier**, asked for by a registered legal entity and granted after LinkedIn's review. It brings, among others, `r_basicprofile`, `w_member_social`, `w_organization_social` and `rw_organization_admin`.
3. In **Auth**, add the same redirect URL as a profile app: `https://<your-site>/social/linkedin/callback` - one callback serves both.
4. Set this app's **Client ID** and **Primary Client Secret** as `social-linkedin-client-id` and `social-linkedin-client-secret`, in place of a profile app's.
5. Click **"Connect a Page"** on the LinkedIn tile of **"Connections"** and allow access with the account of an admin, or a content admin, of the Page. A single Page administered is stored at once; several are held in the session, ten minutes at most, until one is picked on **"Pick the LinkedIn Page"**. `social-linkedin-organization-id` and `social-linkedin-organization-name` are filled with the token and the member, and the tile shows the Page, linked. A member administering no Page is told so, and nothing is written. A button whose consent asks scopes the app was not granted - the Page one on a profile app, or the other way round - says the app is the wrong one. Connecting a profile again empties both, the posts going back to the profile.

The posts, their pictures and videos then go out as `urn:li:organization:<id>` (`LinkedInClient::author()`).

**The token renews itself.** A Page app is handed a refresh token at the connection: the access token lasts 60 days, the refresh token a year, whose end does not move with each renewal. `c975l:social:linkedin:refresh`, nightly, renews the access token three weeks before its end (`--force` to renew at once, to check it works). A refusal only warns: the token then nears its end, and the LinkedIn tile, the health check and `c975l:social:linkedin:reminder` say so as for a profile. Once a year, as the refresh token ends, the same reminders ask to connect again.

The **Development tier** caps the calls at 500 a day for the app and 100 a day for each member - a member connected on several sites shares them: waiting for a video to be processed asks LinkedIn 30 times, 10 seconds apart, rather than more often. The **Standard tier** has to be asked for within twelve months of the Development tier being granted.

**Reshare on the member's profile.** On a network implementing `ProfileResharePublisherInterface` - LinkedIn, once a Page is connected - each post's screen offers a **"Reshare on my profile"** under that network's text: filled in, the post goes out on the Page, then the site shares it again as the member who connected the Page, on their own profile, with that text above it (`reshareContext` of the Posts API, `w_member_social`). Left empty, nothing is reshared. A refused reshare leaves the post published, emailed like a refusal, and "Send the post again" sends the reshare alone (`SocialPostTarget::isResharePending()`). Each reshare is one more call within the Development tier's 100 a day per member. A JSON draft takes it as `"reshare"` (see `c975l:social:draft`).

#### YouTube channel, step by step

YouTube needs a **Google Cloud project** with an OAuth client, created once on a regular Google account (a brand account, the kind a channel often belongs to, cannot open the Cloud console). One project can serve several sites, and should: YouTube's quota, below, is counted per project. Its keys are the ones the reviews use (`social-google-oauth-client-id` and `-secret`, see [Connecting the site to Google](#connecting-the-site-to-google)): a site using both enables both APIs in the same project. The channel gets its own refresh token: a Google token only covers the scopes granted in its consent, and the channel often belongs to another Google account than the listing.

1. On [console.cloud.google.com/projectcreate](https://console.cloud.google.com/projectcreate), create the project. Its id must start with a letter and cannot be changed afterwards. Google asks for a billing account when one exists: the YouTube API costs nothing.
2. In **APIs & Services > Library**, enable **YouTube Data API v3**.
3. In **Google Auth Platform > Overview**, click **Get started**: an app name (shown on the consent screen, a generic one when several sites share it), the support email (Google only offers the project owner's address or a Google group they manage), audience **External**, a contact email, then accept the *Google API Services User Data Policy* and click **Create**.
4. In **Google Auth Platform > Data Access**, click **Add or remove scopes** and paste in **Manually add scopes** `https://www.googleapis.com/auth/youtube.upload, https://www.googleapis.com/auth/youtube.readonly, https://www.googleapis.com/auth/youtube.force-ssl` (the last one reads the comments the alert quotes), then **Add to table**, **Update** and **Save**.
5. In **Google Auth Platform > Branding**, fill the home page, privacy policy and terms of service URLs, and add every site's domain to **Authorized domains** - a redirect URI on a domain left out is refused. Save.
6. In **Google Auth Platform > Audience**, click **Publish app** and confirm: the status turns **In production**. Left in *Testing*, the refresh token dies after seven days. An app in production asking for a sensitive scope it has not had verified only shows a warning on the consent screen ("Google hasn't verified this app"), which its owner clicks through ("Advanced > Go to…"): no verification is needed for one's own channel.
7. In **Google Auth Platform > Clients**, click **Create client**, type **Web application**, and add to **Authorized redirect URIs** one line per site: `https://<your-site>/social/youtube/callback`. Click **Create**, and copy the **Client secret** from the window that opens: it is shown once only (a lost one is replaced from the client's page, **Add secret**).
8. Set the **Client ID** and the secret on the site as `social-google-oauth-client-id` and `social-google-oauth-client-secret`, and tick **`social-youtube-made-for-kids`** for a children's channel: YouTube requires every upload to say whether it is made for kids, and turns off its comments and notifications when it is. The setting is the default: the **YouTube choices** block of a post's screen answers otherwise for one video, so that a children's channel can speak to the parents too. A video aimed at children has to stay "made for kids", whatever its length.
9. Click **"Connect"** on the YouTube tile of **"Connections"**, pick in Google's chooser the account holding the channel (a brand channel is listed under the person managing it), and allow access. The tile then shows the channel's name, linked: check it is the right one. `social-youtube-oauth-refresh-token`, `social-youtube-channel-id` and `social-youtube-channel-title` are filled.

Adding a site later only takes its domain in **Branding** (step 5), its redirect URI in the client (step 7) and the same two keys on the site. `YoutubeHealthCheckProvider` adds a row to the health check page (kind `social-youtube`), an **error** carrying Google's reason once the channel's refresh token is refused, a **warning** while Google does not answer (a 5xx, a timeout). Every network's row is **skipped** while the site does not use that network, so the last error of a network removed never stays on the dashboard.

**Quota and privacy.** Since June 2026 an upload has a bucket of its own: 100 videos a day for a project, whatever else it calls, the playlists, thumbnails and comments drawing on the 10,000 units of the rest. Since November 2026 an unaudited project's uploads are no longer locked private; a creator's own channel settings may still keep one private, which the publication logs as a warning naming the video. YouTube's **API Services audit** (the form *YouTube API Services - Audit and Quota Extension*) is only needed to go beyond these quotas.

#### Instagram without a Page, step by step

For an account Meta refuses to link to a Page ("Your account is restricted"): Instagram Login connects it by itself, on the same Meta app, kept in development mode. Once connected, the posts go to this account rather than the one linked to the Page; Facebook keeps going through the Page.

> **Deprecated by Meta, and may be removed from this bundle.** Meta marks this setup as outdated, without announcing an end date. It is a fallback: whenever the account can be linked to a Page, use [Facebook Page and Instagram](#facebook-page-and-instagram-step-by-step), whose token does not expire.

1. In the Meta app, open **Manage messaging & content on Instagram > API setup with Instagram login**. Meta recommends Unified login instead, which needs the app owned by a business portfolio.
2. Under **Permissions and features**, add `instagram_business_basic`, `instagram_business_content_publish` and `instagram_business_manage_comments` (the last one reads the comments the alert quotes).
3. Under **Set up Instagram business login**, add one redirect URL per site: `https://<your-site>/social/instagram/callback`.
4. Under **App roles > Roles**, add the account as an **Instagram tester**, then accept the invitation on instagram.com, connected as that account: **Settings > Apps and websites > Tester invites**. The account has to be professional (Business or Creator).
5. Copy the **Instagram app ID** and **Instagram app secret** of step 1, which are not the Meta app's, and set them on the site as `social-instagram-app-id` and `social-instagram-app-secret`.
6. The **"Instagram without a Page"** tile of **"Connections"** only shows once these two keys are set, or while an account is connected. Click **"Connect"** on it, sign in with the account and allow access. `social-instagram-access-token`, `social-instagram-token-expires-at`, `social-instagram-user-id` and `social-instagram-username` are filled.

**The token renews itself.** It lasts 60 days and can only be renewed before that end: `c975l:social:instagram:refresh`, nightly, renews it from 30 days before (`SocialMaintenanceTaskProvider`), a refusal mailed to `email-to` the first night and 3 days before the end. Past it, the account connects again and the posts meanwhile go to the Page's account, if any. To go back to the Page's account, empty `social-instagram-access-token`.

**What it takes.** The same as through the Page: `InstagramPublisher` makes the same calls on `graph.instagram.com`, with videos fetched from their address. A story and a carousel are documented by Meta but only a single picture has been tried.

#### Pinterest board, step by step

Pinterest needs an app too, created once from a **Pinterest business account** - a personal account opens no API. One app can serve several sites and several accounts: create it from the agency's own business account, then connect on each site the account that pins there. Each post becomes a **pin**: one picture, its title, its description and the link to the content, on one **board** of the account.

1. Turn the account that owns the app into a business one (or create a business account) on [pinterest.com/business/create](https://www.pinterest.com/business/create/), then on [developers.pinterest.com/apps](https://developers.pinterest.com/apps/) click **Connect app**, fill the app's name, its site and its use (*publishing the site's own content on its boards*), and accept the terms. The app first waits for Pinterest to grant its **Trial** access: until then **Manage** leads back to the list, with no settings nor keys, and an email says when it is granted.
2. In the app's settings, add one **Redirect URI** per site: `https://<your-site>/social/pinterest/callback`.
3. Copy the **App ID** and the **App secret key**, and set them on the site as `social-pinterest-client-id` and `social-pinterest-client-secret`.
4. On Pinterest, make sure the account that pins has at least one **public board**: the site pins on one, it creates none - except in the sandbox, see below.
5. Click **"Connect"** on the Pinterest tile of **"Connections"**, sign in with the account that pins and allow access. The site keeps both tokens and the account's name, then takes the board when there is only one, or opens **"Pick the Pinterest board"** when there are several - the same button, on the tile, changes it later. Connecting the same account again keeps its board; another account picks its own.

**The tokens renew themselves.** Pinterest hands a refresh token: the access token lasts 30 days, the refresh token 60, and each refresh hands both anew (asked as `continuous_refresh`; a refresh handing none keeps the one in place). `c975l:social:pinterest:refresh`, nightly, renews them a week before the access token ends, so the connection never lapses while the scheduler runs; a refresh Pinterest refuses is emailed to `email-to` with the address of "Connections" the first night, then 3 days before the connection ends, the nights between only warning. A call made with an access token already over refreshes it first. `PinterestHealthCheckProvider` adds a row to the health check page (kind `social-pinterest`): a **warning** while no board is picked, an **error** once the renewal stopped or the connection ended.

**What a pin takes.** One picture, JPEG or PNG - the post's own first, the content's otherwise, served as a JPEG copy Pinterest fetches (`SocialImageExporter::jpegUrl()`, so `site-url` has to be the public address): a content without a picture is not pinned. Or one video, MP4 or MOV of 4 s to 15 min: uploaded to Pinterest (`PinterestClient::uploadVideo()`, waited for while Pinterest processes it, about five minutes at most), its cover the content's picture, the site's default `og-image` failing that. The text's first line is the pin's title (100 characters), the rest its description (800), the content's address its link, the picture's alternative text its own. The site's AI writes it as a search would find it, with no link in the text.

#### From Trial to Standard access

A new app has **Trial** access: only the app owner's own account can be connected, its pins and boards are visible to it alone, the quotas are low, and Pinterest refuses its pins on the production API (*"Apps with Trial access may not create Pins in production - use API Sandbox"*). The pins go public, and any business account can connect, with **Standard** access, which Pinterest grants on a request carrying a video of the app at work.

1. Tick **`social-pinterest-sandbox`**, then click **"Reconnect"** on the Pinterest tile: every call, the token exchange included, now goes to `api-sandbox.pinterest.com`, whose tokens, boards and pins are kept apart from the account's real ones - a production token is refused there (*"Authentication failed"*), and the other way round.
2. Click **"Pick the Pinterest board"**: the sandbox starts without any board, so the site creates a public **"Sandbox"** one there and takes it.
3. Create a post ticked on **Pinterest** alone, with a picture and the address of a content, then click **"Publish"**: *"Published on Pinterest"* says the pin went out, and its id is kept on the post's target.
4. Film the demonstration, an MP4 under 2 GB, a voice-over optional. Pinterest asks to see **how the app authenticates a Pinterest user** and **the main features the users will use**, so record, in one go: "Connections", **"Reconnect"** on the Pinterest tile, Pinterest's consent page and **"Give access"**, the return to the site with the account and the board shown, then the post of step 3 being written, ticked on Pinterest and published. A screen recorder (OBS, the desktop's own) gives a real video; a browser recording exported as a GIF can be turned into one with `ffmpeg -i demo.gif -vf "fps=25,scale=trunc(iw/2)*2:trunc(ih/2)*2,format=yuv420p" -c:v libx264 -movflags +faststart demo.mp4`.
5. On [developers.pinterest.com/apps](https://developers.pinterest.com/apps/), click **"Upgrade"** on the app and fill **"Upgrade to Standard access"**: the video, then the information Pinterest checks - the **app's name** (the company's name and at least three Latin letters or digits, never the word "Pinterest"), the **company's name**, its **website**, the link to its **privacy policy**, the app's **purpose** (*publishing the sites' own content - stories, pictures, pages - on their own boards, each post approved in the site's back-office before it goes out*), the **use cases** (**Pin creation and scheduling**) and the **audience** (**Businesses**, plus **Creators** for an author's or a photographer's sites). Click **"Submit"**.
6. Wait for Pinterest's email, after a review of a few weeks; the sandbox keeps working meanwhile.
7. Once Standard access is granted, untick `social-pinterest-sandbox`, click **"Reconnect"** - with the account that pins for good, which may now be another business account than the app owner's - and pick its board: neither a sandbox token nor a sandbox board means anything on the real account.

#### TikTok account, step by step

TikTok needs an app too, created once on [developers.tiktok.com](https://developers.tiktok.com/) from a developer account (an email address is enough, no TikTok account needed) and an **organization**. One app serves several sites and several accounts. Each post is the post's **video**, its text as the caption: TikTok fetches the video from the site itself (`PULL_FROM_URL`), so the domain it is served from has to be verified in the app.

1. In **Manage apps**, click **Connect an app**, pick the organization and the type **Other**. Fill its icon (1024 × 1024, the same picture as the site's favicon, which the review compares with the browser tab), its category, its description, the site's **terms of service** and **privacy policy** addresses and the **Web** platform with the site's address.
2. Add the products **Login Kit** and **Content Posting API**, and turn on **Direct Post**. The site asks only `user.info.basic` and `video.publish` (`TikTokClient::SCOPES`); the app also lists `video.upload`, which comes with the product and cannot be removed: say in the review that drafts are not used.
3. In Login Kit, add one **Redirect URI** per site: `https://<your-site>/social/tiktok/callback`.
4. In **URL properties**, verify the domain of every site whose videos go out, as a **Domain**: TikTok gives a `tiktok-developers-site-verification=…` TXT record to add to the domain's DNS zone, then **Verify**. A domain covers its subdomains. Production and each sandbox verify their domains separately, each with its own record.
5. Set the **Client key** and the **Client secret** on the site as `social-tiktok-client-key` and `social-tiktok-client-secret`.
6. Click **"Connect"** on the TikTok tile of **"Connections"**, sign in with the account that posts and allow access. The site keeps both tokens, the account's id and its name, which the tile shows.

**The tokens renew themselves.** The access token lasts 2 hours, the refresh token 180 days, each refresh handing a new refresh token and killing the old one. `c975l:social:tiktok:refresh` renews them every night, so the connection never lapses while the scheduler runs; a refresh TikTok refuses is emailed to `email-to` with the address of "Connections" the first night, then 3 days before the connection ends, the nights between only warning. A call made with an access token over, or a minute from it, refreshes it first. Each refresh takes a lock and reads the config again behind it, so two processes never spend the same refresh token. Only the `prod` environment refreshes (`ProductionGuard`, the same for Bluesky and Pinterest, whose refresh tokens are single-use too): a database imported locally holds production's tokens, and a refresh there would end production's connection. For the same reason `c975l:social:publish` sends no planned post outside `prod` unless given `--force`. `TikTokHealthCheckProvider` adds a row to the health check page (kind `social-tiktok`): an **error** once the access token went a day and a half without renewal, or the connection ended.

**TikTok's own screen, post by post.** TikTok's [Content Sharing Guidelines](https://developers.tiktok.com/doc/content-sharing-guidelines) require a screen of its own before each post, which the audit checks: the post's screen shows a **"TikTok choices"** block (`TikTokOptionsType`) under the TikTok text, read live from TikTok (`creator_info`) each time it opens - the account the video goes out on, **who can view it** among the privacies the account offers, none picked beforehand, the **comments, Duet and Stitch** off until ticked and greyed when the account turned them off, the **commercial content disclosure** (*Your brand*, *Branded content*, each with the label TikTok gives the video; a branded content cannot be private and is switched to *Everyone*), then the **consent** to TikTok's Music Usage Confirmation and Branded Content Policy, and the reminder that TikTok processes the video for a few minutes. The choices are kept on the target (`SocialPostTarget::$options`). The post is not approved until they are made, nor while the account would refuse it - a privacy it no longer offers, a video longer than it takes, an account that may not post right now (`TikTokPublisher::checkOptions()`, see [Adding another network](#adding-another-network)) - the account asked at the approval only, a save warning of the choices alone; a TikTok target added to a post already approved waits for them. While they are undone, the calendar's panel links to the post's screen, the only place they are made. When the moment comes, the account is asked again - a privacy it no longer offers refuses the post, an interaction it turned off goes out off -, the video is posted with its caption (2,200 UTF-16 units) and the choices, then its processing is followed until TikTok says it is complete, five minutes at most, as Instagram's: a failure is the target's, with TikTok's reason, a processing still going on is left to TikTok.

#### TikTok's sandbox, until the audit

An app TikTok has not audited posts **privately** only, from **private** accounts, to 5 users a day (`unaudited_client_can_only_post_to_private_accounts` otherwise). Everything is then done in a **sandbox** of the app, whose client key and secret are its own - the API is the same.

1. On the app, click **Sandbox**, then **Create Sandbox**, and fill it as above (the terms and policy addresses need no verification there). Verify, in its **URL properties**, the domain the videos are served from: the sandbox's record is not production's.
2. Under **Target Users**, click **Add account** and sign in with the TikTok account that will post: only those accounts can connect to a sandbox.
3. Set the sandbox's key and secret as `social-tiktok-client-key` and `social-tiktok-client-secret`, set the account **private** in TikTok (Settings > Privacy), then connect it from "Connections".
4. Create a post with a video, ticked on TikTok, make its choices with **Only me**, approve it and publish it: the video shows on the account, private.
5. Film the demonstration, the browser's address bar showing the site's full address on every screen (no full screen, no zoom cropping it): "Connections" and the connection, then the post's screen, its TikTok choices, the approval and the publication, then the video on TikTok. On the app's **Production** page, fill the same information as the sandbox's, the explanation of each product and scope, and the video, then **Submit for review**. The review takes a few weeks.
6. Once audited, set production's key and secret, connect the account again from "Connections", and set it back to public.

#### Google listing, step by step

The listing posted on is the one the reviews are imported from: connected once (see [Connecting the site to Google](#connecting-the-site-to-google)), the "Google listing" network is offered on every post, with no other key. It is **never ticked by itself** - not on a draft prepared from a content, a new post or a series' first choices - since a listing is read by whoever looks the business up, and takes a post that counts (something new, an offer, an event) about once a week rather than every one the site sends out: tick it on the post's screen or the calendar's panel.

`GoogleBusinessPublisher` sends a standard "What's new" post (`localPosts`, on the v4 host shared with the reviews through `GoogleBusinessClient`): the text as its summary (1,500 characters), in the content's language or the site's default one (Google filing a post without any as English), one picture - the post's own, the content's otherwise - served as a JPEG, and the content's address behind a **"Learn more"** button, a link written in the text not being one there. The AI writes it without link, phone number (which Google refuses) or hashtag.

#### What happens behind

**Bluesky** is connected from its tile of **"Connections"**: no app to create anywhere and no password to type. The site is a confidential client of the AT Protocol's OAuth on its own, publishing its client metadata at `/social/bluesky/client-metadata.json` and its public key at `/social/bluesky/jwks.json` (both anonymous, built on `site-url`, so it has to be the public https address). The owner consents on Bluesky's page — for the account `social-bluesky-handle` names, or the one picked there when it is empty — and the site keeps the session in `social-bluesky-oauth-session` and fills the handle. It asks only `repo:app.bsky.feed.post?action=create blob:image/* blob:video/*`: posting, and uploading the post's picture or video - a site connected before the current list was asked for connects again once to post one: its tile says so, and `c975l:social:bluesky:reminder`, nightly, emails `email-to` once per list, with the address of "Connections". Every call is DPoP-bound; the access token lasts under 30 minutes and is refreshed before a post, under a lock and from a fresh read of the session so two processes never spend the same refresh token, the refresh token lasting 180 days and renewed at every use, so a site posting at least every few months never has to connect again. The client key, `social-bluesky-oauth-key`, is generated on the first request and kept: changing it means connecting again. Its key id is its RFC 7638 thumbprint, and the connection only starts from the `site-url` host — started from a local copy pointing at the production `site-url`, Bluesky would check the local key against the production one and refuse it. `BlueskyOAuthClient` does all of it with `openssl` alone (`Es256Signer`), no JWT library. The handle is a domain name, and every server it leads to - the handle's own, the account's DID document, its server, the authorization server and its endpoints - is asked over https and off the private network, redirects included (`PublicWeb::guard()`), the posts to the account's server too; a server that cannot be reached is said in a short message, never with what the transport answered. Emptying the session disconnects the account.

The OAuth connection is the only way in: there is no app password to fall back on. An image above 2 MB is left out rather than failing the post.

**Meta** needs an app of the site owner's own, created on developers.facebook.com and left in development mode (used by its admin alone, it needs neither App Review nor Business Verification), with `<site>/social/meta/callback` as its redirect URI. Its two keys, `social-meta-app-id` and `social-meta-app-secret`, are `restricted`, like Google's. Its tile of **"Connections"** then fills the others: `social-meta-page-id`, the Page token (`sensitive`, and non-expiring) and `social-meta-instagram-id`, plus `social-meta-page-name` and `social-meta-instagram-username`, the names the tile shows and links - left empty, without blocking the connection, on a site not yet through `c975l:config:load-all`. One call to `/me/accounts` brings every Page the account manages with its token and its linked Instagram account (`id`, `username`): a single Page is stored at once, several are held in the session, ten minutes at most, until one is picked on "Pick the Page", then dropped from it.

**`social-image-format`** picks the visual: `framed` (the default) posts the picture as it is, framed only for the network needing it (Instagram); `square` posts one 1080 x 1080 square on every network, the picture centred on the site's own background colour (`theme-color-background`, white when the theme sets none). Both are JPEG copies under `public/medias/social/`, written once per picture and reused.

Meta downloads the image itself and refuses WebP, Instagram taking a JPEG within a range of ratios only: `SocialImageExporter` writes a framed JPEG copy under `public/medias/social/`, and Instagram takes no post without an image. An SVG picture (an insignia, a logo) is first drawn as a PNG 1080 px wide by UiBundle's `SvgRasterizer`, GD having no SVG decoder: it needs `ext-imagick` with SVG support, without which the post is refused because its image cannot be read, as it is when the SVG names anything outside itself (a file, an address, an entity), which ImageMagick would fetch. With `framed`, a picture goes to Instagram framed to 4:5 on the site's background, the closest Instagram takes to the 3:4 its profile's grid crops every tile to: about 3% of each side goes there (with `square`, about 12%). A reel's cover is taken 2 s into the video (`thumb_offset`), past any fade-in from black; it cannot be changed through the API once published, only in Instagram's app. The site's default image (`og-image`, a content without a picture of its own) says nothing of the post: Facebook, Instagram and Pinterest get it drawn 4:5 at 1080 x 1350 (1080 x 1080 with `square`) with the post's title and the site's name, as a story is (`SocialStoryComposer::composePost()`), framed plainly when the title font is not on Google Fonts.

### Adding another network

Implement `NetworkPublisherInterface` (`getName()`, `isConfigured()`, `getMaxLength()`, `getMediaRules()`, `publish()`, `preview()`) anywhere in the app: it is auto-tagged by interface, nothing to declare in `services.yaml`. `publish()` throws rather than reporting a failure, so the target keeps the network's own reason.

A network ticked by hand only, post by post, implements the empty `OnDemandPublisherInterface` too, as the Google listing does: it is left out of the drafts prepared from a content, of a new post and of the networks a series ticks first (`SocialPublisher::getDefaultNetworkNames()`), still offered everywhere a network is ticked.

A network asking choices post by post besides the text implements `PostOptionsPublisherInterface` too, as TikTok and YouTube do: `getOptionsType()` gives the form type the post's screen adds under the network's text, its data kept on the target as an array; `checkOptions()` says what keeps the post from being approved with them, beside its medias' problems, asking the network's account only when `$live` (at the approval); `withOptions()` hands back the publisher that publishes and previews with them.

---

## Admin help procedures

`ProcedureProvider` (implements ConfigBundle's `ProcedureProviderInterface`) reads `config/procedures.json` and contributes one entry per documented admin workflow (configuring social links, configuring share buttons, displaying the Google reviews) to ConfigBundle's `ProcedureBuilder`, which aggregates every bundle's procedures for the dashboard AI assistant. Each entry ships `fr`/`en`/`es` translations, resolved to the current locale by `ProcedureJsonReader`.

---

## Guided projects

`SocialGuidedProjectProvider` (implements ConfigBundle's `GuidedProjectProviderInterface`, auto-tagged like `MenuProviderInterface`) contributes replayable exercises to the `/management` dashboard's "Guided projects" panel: **"Put up the links to your networks"** (one list for the whole site, rendered wherever the block is put), **"Set the share buttons"** (which networks, in which order, and what they look like), **"Connect the establishment's Google listing"**, **"Read and display the Google reviews"**, **"Generate a series of posts"**, **"Review and publish on your networks"**, **"Connect the Facebook Page and Instagram"**, **"Connect the Bluesky account"**, **"Connect the LinkedIn profile"**, **"Connect the YouTube channel"**, **"Connect Pinterest"** (its last step picking the board), **"Connect TikTok"** (its last step saying the choices each post asks), **"Plan your posts on the calendar"**, **"Connect Instagram without a Page"**, **"Being told of comments"** and **"Keep the communication plan"**. They run at 4010 to 4160, inside the 4000 block `GuidedProjectProviderInterface` reserves this bundle — that docblock states every bundle's, so the range is read there rather than recopied.

The Google side is **two parcours rather than one**, split on who actually does the work. Connecting the listing is the agency's own job: the two OAuth keys are `restricted` configs, so a single Cloud application is filled on every client site (see [Customer reviews](#customer-reviews)) and each client consents with their own Google account. Reading the reviews, answering them and putting them on a page is the site's own editor. Kept as one parcours, it declared the lowest of the three bars it crossed and opened on a 403 for the very role it named.

The connection parcours deliberately **doesn't re-document the Google Cloud console**: a step's description is inserted as plain text (`buildElement('p', …)` in ConfigBundle's `guided-project.js`), so it could carry no link anyway, and a walkthrough of screens Google redesigns would rot silently in every site installing the package. Its first step names the wait and sends the reader to the `afficher-avis-google` help procedure, which is markdown and links to Google's own pages. Its last two steps carry no highlight, consenting leaving the site entirely and coming back through the callback's own redirect — and the import that follows needs nothing scheduled by hand (see [Customer reviews](#customer-reviews)).

Both Google parcours open on **another bundle's** screen: ConfigBundle's config list for the connection, the two OAuth keys being configs, and UiBundle's `ReviewCrudController` for the reviews, which are its entity whatever platform brought them in.

Every project is contributed whatever the site uses, the screens they walk being always in the sidebar or a button of the calendar away.

Each project declares the role its own screens demand rather than the dashboard's, no role implying another: `site-role-editor` for the editor's own, `site-role-admin` for the comments alert, and **`ROLE_SUPER_ADMIN`** for the Google, Meta, Instagram, LinkedIn, YouTube, Pinterest and TikTok connections — a literal, exactly as ConfigBundle states it on its own restricted actions, since `ConfigCrudController` hides a `restricted` config from every user below it. Too low a bar and `GuidedProjectBuilder` offers a parcours opening on a 403 instead of dropping it. Each connection walks three screens gated on three of these roles at once, so its `role` key lists all three — `ROLE_SUPER_ADMIN`, `site-role-admin` and `site-role-editor` — and `GuidedProjectBuilder` offers the parcours only to a user holding them together. The Bluesky connection has no restricted config to fill, so it lists `site-role-admin` and `site-role-editor` alone, and opens on "Connections" itself - as the calendar parcours opens on its screen, both routes of their own rather than CRUD indexes. Every connection points at its tile's "Connect" button once "Connections" is open.

Only the opening step of each carries an `url` (an `AdminUrlGenerator` index, or the router for the two screens above): from there the panel walks the screen the user has been sent to, highlighting the button or the field they are meant to use next, in the order the form renders them. The two singleton screens are pointed at with `.action-new, .action-edit` — the index offers "create" until the row exists and "edit" ever after, and whichever is on screen is the one to click. The settings fields reuse the markers their own JS already reads (`[data-share-networks-sortable]`, `[data-share-shape-select]`, `[data-share-fill-select]`, `[data-share-display-intro-checkbox]`, `[data-social-links-icon-style-select]`), rather than ids of their own; the two fields with no marker of their own are pointed at with the `trix-editor` the introduction's textarea is replaced by, and with the anchor field's EasyAdmin id (`#Block_data_anchor`). The reply step points at `.action-edit`, the class EasyAdmin's own edit action keeps whatever the icon and the label `ReviewCrudController` renames it with. The publication parcours opens on the calendar and points at its buttons (`.social-calendar-series`, `.social-calendar-prepare`), then at the panel's link to the post's screen (`.social-calendar-edit`), its approval (`[data-action="social-calendar#place"][data-to="approve"]`) and its sending (`.social-calendar-publish`). The series parcours opens on `generateSeries` and points at the form's own ids (`#social_series_frequency`, `#social_series_mode`, `#social_series_media`). The calendar parcours points at the drop zones (`[data-social-calendar-target="zone"]`).

---

## MCP tools

The calendar brings its tools to the site's MCP endpoint, `/api/mcp`, which c975l/core-bundle serves and opens (see its README, "Opening the site to AI agents"): `Mcp\SocialMcpProvider`, under the `social` key of the agent tokens, for an account holding `site-role-editor` as on the back office (`Mcp\SocialMcpAccess`), the template week's tools joined from `Mcp\SocialSlotTools`, the highlights' from `Mcp\SocialHighlightTools`, the series' from `Mcp\SocialSeriesTools`. Approving, sending at once, deleting a post and writing the site-wide social settings are `site-role-admin`'s, through `Mcp\SocialAdminTools` and the services and forms their screens use. Connecting a network stays on the back office.

| Tool | Does |
| --- | --- |
| `social_list` | The posts planned `from` a day `to` another (a week ago to a month later by default, 92 days at most), drafts, approved and sent alike, each network with its status, in their order |
| `social_get` | A `post`: its text, link, moment, series, medias (id, url, type, alt text, network kept for), and for each network its text, first comment, status, publication moment and refusal, and `made_for_kids` as answered for its YouTube video (null following the site's setting) |
| `social_create` | A draft written with its `text`, an optional `at` moment to come (the next quarter of an hour by default), `url` and `networks` among the connected ones taking a post without a video (those ticked by default when none) and `source`, the content it is written from (`page:12`, as `c975l:social:contents` lists it), held by the post as an imported draft's is, its picture the content's and its link too when none is given, a content a post to come already holds refused; its texts cut to each network as on the post's screen; never approved |
| `social_edit` | The `text` of a draft `post` written with a text of its own changed, every network's text written from it again, an optional `source` held from then on as `social_create` does, an optional `madeForKids` answering for its YouTube video; an approved post, or one written from a content, is left to the back office |
| `social_change_content` | A draft `post` tied to another `content` of its source as its "Change the content" screen does (`SocialPublisher::changeContent()`, `<source type>:<id>` or its id alone, among those still free), else one drawn again in its group (`redraw()`): its picture and the texts it did not write itself taken from it, the content it already holds read again when named, for a picture or a title changed since; an approved post, one written on its screen, read from a page or gone out, a content taken or none left, refused |
| `social_media_libraries` | The site's own pictures and videos a post may take, library by library (UiBundle's media library, a gallery...), the latest first, those whose title holds the `search` words when given (`SocialMediaPicker::libraries()`) |
| `social_media_attach` | Files of `social_media_libraries`, by their `paths`, attached after a draft `post`'s medias, as "Add from the site" does (`SocialMediaPicker::attach()`, the same `search` given): a picture copied as the post's own JPEG, a video referenced; a path not offered, an approved post or one gone out refused |
| `social_media_remove` | The `media` given taken off a draft `post`, the others kept in their order; an approved post refused |
| `social_slots` | The template week: each slot's day, time, pace, key, series and `instructions`, the slots it `meets` at the same minute and its `next` three moments |
| `social_slot_save` | A slot added, or the `slot` given rewritten, every field as given (`label`, `pace`, `time`, `weekday`, `rank`, `monthDay`, `startsOn`, `key`, `series`) but its `instructions`, kept when not given and cleared by an empty text, refused as the screen's form refuses it; a series imported from a file is refused, its file naming the slot by its key |
| `social_slot_delete` | The `slot` given taken off the week, the posts planned on it left where they are |
| `social_plan` | The plan of the coming days `until` a day (`YYYY-MM-DD`, 92 days ahead at most), as `c975l:social:plan` reads it (`Service\SocialSlotPlan`): every moment of the template week with its `post` (`state`, `networks`, the `problems` a network would refuse in its medias) or `null` when left empty, the posts off the slots, `dayCount` the posts of its day, and for each series drawing from the contents on the slots the moments it still has to fill (`toFill`) against the contents left (`free`, up to 100, `null` when a source picked hands them out one by one or by date) and whether it `runsOut`, then the `highlights` of the period, each with its `day`, `instructions`, the `posts` of its day and `withoutPost` when it has none; each moment's slot gives its `instructions` |
| `social_highlights` | The highlights of the communication plan by date in the year: `title`, `day`, `yearly`, `instructions` |
| `social_highlight_save` | A highlight added, or the `highlight` given rewritten, every field as given (`title`, `day` as `YYYY-MM-DD`, `yearly`, `instructions`), refused as the screen's form refuses it |
| `social_highlight_delete` | The `highlight` given taken off the plan, the posts written for it left where they are |
| `social_slot_relay` | The drafts to come of a `series` laid again on the free moments of its slots, as the screen's button does; approved posts and those gone out stay where they are |
| `social_series` | The series holding posts, the one ending first first: `mode`, `pace` (`frequency`, `interval`, `weekdays`), `networks`, how many posts are `coming` and how many of them are `drafts`, the moment of the `last` post and the `slots` it is prolonged on |
| `social_series_get` | A `series` with the same, its `count`, `text`, `sources` and `story`, and its `posts` to come, each with its id, moment and state |
| `social_series_prolong` | A `series` prolonged `until` a day (`YYYY-MM-DD`, 92 days ahead at most, `SocialSeriesTools::MAX_DAYS`) as `c975l:social:series:prolong` does (`Service\SocialSeriesProlonger`), on its slots or at its pace: only drafts are made, how many said with its new `last` moment, whether the rounds fell `short` of the day and the minutes `passed_over` with the post holding them; an imported series, an ended one (prolonged from the back office), or one without any post left, is refused |
| `social_series_delete` | Admin: a `series` deleted as its page does (`SocialSeriesDeleter`): its posts not gone out cancelled, those gone out kept outside any series, how many of each said; refused while one of its posts is being sent |
| `social_approve` | Admin: a `post` approved for its moment (`approved`, true by default), refused while a network does not take its media (`SocialMediaChecker::check()`), or its approval taken back |
| `social_publish_now` | Admin: a `post` sent at once through `SocialPublisher::publish()`, with what each network answered |
| `social_delete` | Admin: a `post` deleted through `SocialPublisher::delete()`, what went out kept, one being sent refused |
| `social_settings` | The links to the site's own accounts (`links`) and its share buttons (`share_buttons`), as their singleton blocks hold them |
| `social_settings_edit` | Admin: the `links` or `share_buttons` written through their screen's own form (`SocialLinksType`, `ShareButtonsSettingsType`), only the fields given |

---

## AI agent skills

The package ships a skill of its own, `skills/c975l-social/SKILL.md`, written for the coding agent of the site installing this bundle rather than for someone modifying it. Point your agent at it:

```text
vendor/c975l/social-bundle/skills/
```

It holds what an agent gets wrong when left to its own habits — that the links and the share buttons have no entity or table of their own, that a layout includes the share band rather than calling its Twig function, that the old `style` argument is gone rather than mapped, that an icon dropped in the app overrides the one shipped here — alongside the block kinds, the Twig functions, the config keys, the publication's extension points and the CSS tokens, each named as it actually is in the sources.

Nothing is installed, nothing is copied into your project: the file sits in `vendor/` like any other part of the package and follows it at each `composer update`. A user of Claude Code wanting it to load by itself symlinks it into their own skills directory:

```bash
ln -s ../../vendor/c975l/social-bundle/skills/c975l-social .claude/skills/c975l-social
```

`Tests\SkillsTest` keeps the file honest: every path, route, config slug, command, class member, Twig function, block kind and component it quotes is checked against the sources, so renaming any of them fails the build rather than leaving an agent confidently wrong.
