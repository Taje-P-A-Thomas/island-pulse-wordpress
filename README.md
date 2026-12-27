# Island Pulse Events (concept WordPress site)

![CI](https://github.com/Taje-P-A-Thomas/island-pulse-wordpress/actions/workflows/ci.yml/badge.svg)

Custom WordPress code for **Island Pulse Events**, a site for Caribbean festivals and fetes with event listings, a festival finder, group and VIP packages and e-tickets. It is a concept site: the business, people and details are made up, and it runs on sample data.

**Live site:** https://islandpulse.42web.io

Built by Taje Thomas.

## Features

- Brand styling in black, coral red and sunset gold, with scroll animations
- Refreshed look: Space Grotesk headings, coral gradient buttons and glass event cards
- `[ip_events]` shortcode that lists the events
- Event-detail popup (date, venue, ticket tiers, blurb) behind every "Get tickets" button, so none is a dead link
- Festival favicon and a "Built by Taje Thomas" footer credit
- Search description, social preview tags and a "Concept site" note on every page

## Stack

WordPress · PHP 7.4+ · JavaScript (vanilla, inline) · CSS · MySQL · InfinityFree hosting

## What's custom and what's stock

- **Custom (in this repo):** three must-use plugins: `mu-plugins/islandpulse-design.php` (brand styling, footer credit, scroll animations), `mu-plugins/zz-island-pulse-refresh.php` (refreshed look, favicon, `[ip_events]` and the event-detail popup) and `mu-plugins/island-pulse-enhancements.php` (search description, concept note, full event dates in date order, and the booking form behind every "Get tickets").
- **Stock (not in this repo):** WordPress itself, the site's theme, the events and ticket plugins and the other plugins installed on the host. A real ticket checkout is handled by those plugins; the popup's "Reserve / enquire" button points to the enquiry page.

## Folder layout

```
mu-plugins/
  islandpulse-design.php          brand styling and footer credit
  zz-island-pulse-refresh.php     refreshed look, [ip_events], event popup
  island-pulse-enhancements.php   search description, concept note, event dates, booking form
tests/                            PHP tests (php tests/run.php)
phpcs.xml.dist                    PHPCS rules
composer.json, composer.lock      PHPCS and the WordPress standard
```

## Install

Copy the three files in `mu-plugins/` into `wp-content/mu-plugins/`. WordPress loads them automatically; the refresh file hooks late so its styles win.

## Checks

```bash
composer install         # PHP_CodeSniffer with the WordPress coding standard
vendor/bin/phpcs         # WordPress-Extra rules on the custom code (see phpcs.xml.dist)
vendor/bin/phpcbf        # fixes formatting automatically
php tests/run.php        # the tests in tests/
```

GitHub Actions runs a PHP syntax check (PHP 7.4 and 8.3), PHPCS and the tests on every push to main and every pull request (the CI badge above). The tests check that every PHP file stops at once when it is opened directly.

## Licence

GPL-2.0-or-later (GNU General Public License v2 or later). Copyright (c) 2026 Tajé Pierre André Thomas for his own code; see [LICENSE](LICENSE). Third-party files keep their own licences.
