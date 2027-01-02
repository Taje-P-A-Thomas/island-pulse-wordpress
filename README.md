# Island Pulse Events (concept WordPress site)

![CI](https://github.com/Taje-P-A-Thomas/island-pulse-wordpress/actions/workflows/ci.yml/badge.svg)

Custom WordPress code for **Island Pulse Events**, a site for Caribbean festivals and fetes with event listings, a festival finder, group and VIP packages and e-tickets. It is a concept site: the business, people and details are made up, and it runs on sample data.

**Live site:** https://islandpulse.42web.io

Designed and Developed by Tajé Pierre André Thomas.

## Screenshots

From the live site, January 2027.

| | |
| --- | --- |
| ![Home: Caribbean festivals with tickets in seconds](docs/screenshots/home.jpg)<br>Home: Caribbean festivals with tickets in seconds | ![Festival Finder: filter fetes by month, vibe and budget](docs/screenshots/festival-finder.jpg)<br>Festival Finder: filter fetes by month, vibe and budget |

## Features

- Brand styling in black, coral red and sunset gold, with scroll animations
- Refreshed look: Space Grotesk headings, coral gradient buttons and glass event cards
- `[ip_events]` shortcode that lists the events
- Event-detail popup (date, venue, ticket tiers, blurb) behind every "Get tickets" button, so none is a dead link
- Festival favicon and a "Built by Taje Thomas" footer credit
- Search description, social preview tags and a "Concept site" note on every page
- PayPal sandbox test checkout (no real money): "Pay now with PayPal (test)" after a General or VIP ticket request
- A dashboard widget, "at a glance": group and VIP ticket requests (waiting for payment or paid, with the latest ten), with what is waiting in amber, what is done in green and what is closed in grey
- Ticket buttons in a deeper coral so white text reads at 5:1 or more (the bright coral was 2.8 to 4:1); the bright coral stays for labels on black

## Stack

WordPress · PHP 7.4+ · JavaScript (vanilla, inline) · CSS · MySQL · InfinityFree hosting

## What's custom and what's stock

- **Custom (in this repo):** five must-use plugins: `mu-plugins/island-pulse-at-a-glance.php` (the ticket requests dashboard widget), `mu-plugins/islandpulse-design.php` (brand styling, footer credit, scroll animations), `mu-plugins/zz-island-pulse-refresh.php` (refreshed look, favicon, `[ip_events]` and the event-detail popup) and `mu-plugins/island-pulse-enhancements.php` (search description, concept note, full event dates in date order, and the booking form behind every "Get tickets") and `mu-plugins/island-pulse-festival-finder.php` (the `[ip_finder]` block on the Festival Finder page: pick when you're free, your vibe and your budget, and only the fetes that fit stay on screen).
- **PayPal test checkout (in this repo):** `paypal-sandbox-checkout/`, a plugin that adds PayPal sandbox test payments (no real money); see [PayPal test checkout (sandbox)](#paypal-test-checkout-sandbox).
- **Stock (not in this repo):** WordPress itself, the site's theme, the events and ticket plugins and the other plugins installed on the host. A real ticket checkout is handled by those plugins; the popup's "Reserve / enquire" button points to the enquiry page.

## Folder layout

```
mu-plugins/
  island-pulse-at-a-glance.php   the dashboard widget
  islandpulse-design.php          brand styling and footer credit
  zz-island-pulse-refresh.php     refreshed look, [ip_events], event popup
  island-pulse-enhancements.php   search description, concept note, event dates, booking form
  island-pulse-festival-finder.php  [ip_finder]: filter fetes by month, vibe and budget
paypal-sandbox-checkout/          PayPal test checkout plugin (sandbox only, no real money)
tests/                            PHP tests (php tests/run.php)
phpcs.xml.dist                    PHPCS rules
composer.json, composer.lock      PHPCS and the WordPress standard
```

## Install

Copy the five files in `mu-plugins/` into `wp-content/mu-plugins/`. WordPress loads them automatically; the refresh file hooks late so its styles win.

Optional: install `paypal-sandbox-checkout/` for PayPal test payments, as described under [PayPal test checkout (sandbox)](#paypal-test-checkout-sandbox).

## PayPal test checkout (sandbox)

`paypal-sandbox-checkout/` is a small plugin that adds **PayPal sandbox test payments**: no real money moves, it only ever talks to PayPal's sandbox, and every payment box says "Test only: PayPal sandbox, no real money. Pay with a PayPal sandbox buyer account." The same plugin runs on all of Taje's WordPress concept sites, and this repo's copy holds only the parts this site uses.

**What visitors see on this site**

- **Group & VIP booking form:** after a request for **General** or **VIP** tickets is sent, the "Request received" message offers "Pay now with PayPal (test)" for the ticket price times how many (for example 3 VIP tickets for Reggae Sumfest at US$180 = US$540). General tickets use the event's "from" price.
- **Group bundles, VIP tables** and events without a US$ price (Notting Hill: free entry, grandstand in pounds) stay quote-first, as before.
- A paid request is noted on the saved request.

Amounts are always worked out on the server from the site's own records (never taken from the browser). Prices on this site are already in US$. PayPal must report the payment as completed, in US$, for exactly that amount and reference before anything is marked paid, and each PayPal payment can be used only once. If the host can't reach PayPal, the visitor is told so and nothing is marked paid.

**Taje's steps**

1. **Install the plugin.** Zip the `paypal-sandbox-checkout/` folder (or use the ready-made `paypal-sandbox-checkout.zip`), then in WordPress go to **Plugins > Add New Plugin > Upload Plugin**, choose the zip, click **Install Now** and **Activate**. Until the keys are saved it does nothing visible: the site works exactly as before.
2. **Get sandbox keys.** On developer.paypal.com open **Apps & Credentials**, switch to **Sandbox**, and open (or create) an app. Copy its **Client ID** and **Secret**.
3. **Save them.** In WordPress go to **Settings > PayPal test checkout**, paste both and click **Save keys**. The secret is never shown again (the box just says it is saved). Click **Check connection**: "Connected" means this host can reach PayPal; "PayPal couldn't be reached from this host" means the host blocks calls out to PayPal, and the buttons would not work there.
4. **Test it** with a sandbox buyer (personal) account from **Testing Tools > Sandbox Accounts** on developer.paypal.com. Paid test payments are listed at the bottom of **Settings > PayPal test checkout**.

**Not covered:** the events and ticket plugins installed on the host keep their own checkout.

## Checks

```bash
composer install         # PHP_CodeSniffer with the WordPress coding standard
vendor/bin/phpcs         # WordPress-Extra rules on the custom code (see phpcs.xml.dist)
vendor/bin/phpcbf        # fixes formatting automatically
php tests/run.php        # the tests in tests/
```

GitHub Actions runs a PHP syntax check (PHP 7.4 and 8.3), PHPCS and the tests on every push to main and every pull request (the CI badge above). The tests check that every PHP file stops at once when it is opened directly. A further test checks the PayPal test checkout's money format, its J$ to US$ demo conversion and its check of PayPal's answer (completed, US$, exact amount, same reference).

## Licence

GPL-2.0-or-later (GNU General Public License v2 or later). Copyright (c) 2026 Tajé Pierre André Thomas for his own code; see [LICENSE](LICENSE). Third-party files keep their own licences.
