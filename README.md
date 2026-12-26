# Island Pulse

![CI](https://github.com/Taje-P-A-Thomas/island-pulse-wordpress/actions/workflows/ci.yml/badge.svg)

WordPress design code for the Island Pulse site.

## Contents

- `mu-plugins/islandpulse-design.php` - brand styling, footer credit and scroll animations
- `mu-plugins/zz-island-pulse-refresh.php` - refreshed look (Space Grotesk headings, coral gradient buttons and glass event cards), a festival favicon, an `[ip_events]` shortcode, and an event-detail modal (date, venue, ticket tiers, blurb) wired to every "Get tickets" button so none is a dead link

## Install

Copy both files into `wp-content/mu-plugins/`. WordPress loads them automatically; the refresh file hooks late so its styles win.

## Notes

The refresh file now builds the event cards and an event-detail modal in the browser, so the earlier gap (styling with no event markup) is covered. A real ticket checkout is still handled off-site; the "Reserve / enquire" action points visitors to the enquiry page.

## Site enhancements (mu-plugin)

`mu-plugins/island-pulse-enhancements.php` adds a search description and social preview tags, and a short "Concept site" note in the footer saying the site is a portfolio piece with sample names and prices. Copy it into `wp-content/mu-plugins/`.
