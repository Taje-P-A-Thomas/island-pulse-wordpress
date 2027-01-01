<?php
/**
 * Plugin Name: Island Pulse enhancements
 * Description: A search description, a concept-site label, full event dates in date order, and a working booking step for every event. Built by Taje Thomas.
 * Version: 1.2.0
 * Author: Taje Thomas
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
define( 'TAJE_SITE_DESC', 'Island Pulse: find Jamaica\'s festivals, parties and live events and get tickets in a few taps. A concept site. Designed and Developed by Tajé Pierre André Thomas.' );
define( 'TAJE_SITE_IMG', '' );

/* ---- Shared portfolio extras: search description + concept label ---- */
if ( ! function_exists( 'taje_polish_meta' ) ) {
	function taje_polish_desc() {
		$d = TAJE_SITE_DESC;
		if ( is_singular() && ! is_front_page() ) {
			$p = get_queried_object();
			$t = '';
			if ( $p && ! empty( $p->post_excerpt ) ) {
				$t = $p->post_excerpt;
			} elseif ( $p && ! empty( $p->post_content ) ) {
				$t = $p->post_content;
			}
			$t = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( $t ) ) ) );
			if ( strlen( $t ) > 60 ) {
				$d = wp_html_excerpt( $t, 155, '…' );
			}
		}
		return $d;
	}
	function taje_polish_meta() {
		if ( is_admin() ) {
			return;
		}
		$d     = esc_attr( taje_polish_desc() );
		$title = esc_attr( wp_get_document_title() );
		echo "\n" . '<meta name="description" content="' . esc_attr( $d ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n" . '<meta property="og:description" content="' . esc_attr( $d ) . '">' . "\n";
		echo '<meta property="og:type" content="website">' . "\n" . '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . "\">\n";
		if ( TAJE_SITE_IMG ) {
			echo '<meta property="og:image" content="' . esc_url( home_url( TAJE_SITE_IMG ) ) . "\">\n<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
		}
	}
	add_action( 'wp_head', 'taje_polish_meta', 1 );

	function taje_polish_label() {
		if ( is_admin() ) {
			return;
		}
		echo '<div class="taje-concept-note" role="note"><span>Concept site</span> Designed and Developed by Tajé Pierre André Thomas as a portfolio piece. Names, prices and orders are samples; nothing here is a real business or takes real payments.</div>';
		echo '<style>.taje-concept-note{background:#14141a;color:#ececf1;font:500 13px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif;text-align:center;padding:12px 16px;margin:0}.taje-concept-note span{display:inline-block;background:#ececf1;color:#14141a;font-weight:700;letter-spacing:.04em;text-transform:uppercase;font-size:11px;padding:2px 8px;border-radius:999px;margin-right:6px}</style>';
	// Dropdown parents that link to "#": point them at their first sub-page so tapping them goes somewhere.
		echo '<script>document.querySelectorAll(\'li.menu-item-has-children > a[href="#"]\').forEach(function(a){var s=a.parentNode.querySelector(".sub-menu a[href]:not([href=\\"#\\"])");if(s){a.setAttribute("href",s.getAttribute("href"));}});</script>';
	}
	add_action( 'wp_footer', 'taje_polish_label', 99 );

	// Status of the one-time clean-ups (counts only), for checking the changes went through.
	add_action(
		'template_redirect',
		function () {
			if ( ! isset( $_GET['taje_polish_report'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query value used for display; nothing is saved.
				return;
			}
			global $wpdb;
			$rows = $wpdb->get_results( "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE 'taje\\_%\\_v1'", ARRAY_A );
			wp_send_json(
				array(
					'site'   => get_bloginfo( 'name' ),
					'polish' => '1.0.0',
					'runs'   => $rows,
				)
			);
		}
	);
}

/*
 * ---- Events with full dates, soonest first ----
 * The refresh file only defines this list if nothing else has, and this file loads first,
 * so these dates and this order are the ones every event strip and popup uses.
 */
if ( ! function_exists( 'ip_refresh_events' ) ) {
	function ip_refresh_events() {
		return array(
			'trinidad'    => array(
				'mon'   => '16 FEB 2027',
				'when'  => 'Feb 15 to 16, 2027',
				'name'  => 'Trinidad Carnival',
				'place' => 'Port of Spain, Trinidad',
				'tag'   => 'Mas',
				'blurb' => 'The greatest show on earth: two days of mas bands, pan and the biggest soca anthems of the year.',
				'ga'    => 'from $120',
				'vip'   => 'VIP $320',
			),
			'stlucia'     => array(
				'mon'   => '9 MAY 2027',
				'when'  => 'May 7 to 9, 2027',
				'name'  => 'St Lucia Jazz and Arts',
				'place' => 'Gros Islet, St Lucia',
				'tag'   => 'Live',
				'blurb' => 'Island jazz, R&B and world acts on open-air stages across St Lucia\'s north coast.',
				'ga'    => 'from $95',
				'vip'   => 'VIP $240',
			),
			'sumfest'     => array(
				'mon'   => '19 JUL 2027',
				'when'  => 'Jul 18 to 24, 2027',
				'name'  => 'Reggae Sumfest',
				'place' => 'Montego Bay, Jamaica',
				'tag'   => 'Dancehall',
				'blurb' => 'Seven nights of the biggest reggae and dancehall acts on the island, right on the Montego Bay waterfront.',
				'ga'    => 'from $70',
				'vip'   => 'VIP $180',
			),
			'cropover'    => array(
				'mon'   => '4 AUG 2027',
				'when'  => 'Aug 4, 2027',
				'name'  => 'Crop Over Grand Kadooment',
				'place' => 'Bridgetown, Barbados',
				'tag'   => 'Soca',
				'blurb' => 'Barbados\' carnival finale: feathers, soca trucks and a road march from sunrise to sundown.',
				'ga'    => 'from $85',
				'vip'   => 'VIP $210',
			),
			'spicemas'    => array(
				'mon'   => '10 AUG 2027',
				'when'  => 'Aug 9 to 10, 2027',
				'name'  => 'Spice Mas Grenada',
				'place' => 'St George, Grenada',
				'tag'   => 'Jab Jab',
				'blurb' => 'Grenada\'s raw, oil-soaked J\'ouvert and a full carnival weekend of pan and mas.',
				'ga'    => 'from $60',
				'vip'   => 'VIP $150',
			),
			'nottinghill' => array(
				'mon'   => '30 AUG 2027',
				'when'  => 'Aug 29 to 30, 2027',
				'name'  => 'Notting Hill Carnival',
				'place' => 'London, UK',
				'tag'   => 'Street',
				'blurb' => 'Europe\'s biggest street carnival: sound systems, mas and Caribbean food across west London.',
				'ga'    => 'Free entry',
				'vip'   => 'Grandstand from £95',
			),
		);
	}
}

/* ---- Page wording that pointed at posters the page doesn't have ---- */
add_filter(
	'the_content',
	function ( $c ) {
		return str_replace( 'Tap a poster for times, ticket tiers and the venue.', 'Tap Get tickets on any event for its dates, ticket prices and to book.', $c );
	},
	20
);

/*
 * What's On lists the Kingston nights from the events calendar too, so both pages show the same
 * events. Each one links to its own event page, where its tickets are booked.
 */
function ip_calendar_nights_html() {
	if ( ! function_exists( 'tribe_get_events' ) ) {
		return '';
	}
	$events = tribe_get_events(
		array(
			'posts_per_page' => 12,
			'start_date'     => current_time( 'Y-m-d H:i:s' ),
			'eventDisplay'   => 'list',
		)
	);
	if ( empty( $events ) ) {
		return '';
	}
	$html = '<h2 class="ip-nights__title">Kingston nights</h2><p class="ip-nights__lede">Parties and fetes in Jamaica from the events calendar. Each one opens its own page with tickets.</p><div class="ip-ev-grid">';
	foreach ( $events as $ev ) {
		$start = function_exists( 'tribe_get_start_date' ) ? tribe_get_start_date( $ev, false, 'j M Y' ) : get_the_date( 'j M Y', $ev );
		$venue = function_exists( 'tribe_get_venue' ) ? tribe_get_venue( $ev->ID ) : '';
		$cost  = function_exists( 'tribe_get_cost' ) ? tribe_get_cost( $ev->ID, true ) : '';
		$html .= '<div class="ip-ev"><div class="ip-ev__top"><span class="ip-ev__mon">' . esc_html( strtoupper( $start ) ) . '</span><span class="ip-ev__tag">Kingston</span></div>'
		. '<p class="ip-ev__name">' . esc_html( get_the_title( $ev ) ) . '</p>'
		. '<p class="ip-ev__place">' . esc_html( trim( wp_strip_all_tags( (string) $venue ) . ( $cost ? ' · ' . wp_strip_all_tags( (string) $cost ) : '' ), ' ·' ) ) . '</p>'
		. '<a class="ip-ev__btn" href="' . esc_url( get_permalink( $ev ) . '#tribe-tickets' ) . '">Get tickets</a></div>';
	}
	return $html . '</div>';
}
add_filter(
	'the_content',
	function ( $c ) {
		if ( ! is_page( 'whats-on' ) || ! in_the_loop() || ! is_main_query() ) {
			return $c;
		}
		$nights = ip_calendar_nights_html();
		if ( '' === $nights ) {
			return $c;
		}
		// Above the "Prefer a calendar?" line when the page has it, otherwise at the end.
		$at = strpos( $c, 'Prefer a calendar?' );
		if ( false !== $at ) {
			$p = strrpos( substr( $c, 0, $at ), '<p' );
			if ( false !== $p ) {
				return substr( $c, 0, $p ) . $nights . substr( $c, $p );
			}
		}
		return $c . $nights;
	},
	25
);

/* ---- Booking form: [ip_group_form] (books tickets for one event, or asks for a group package) ---- */
add_shortcode(
	'ip_group_form',
	function () {
		$events = ip_refresh_events();
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only query values that only preselect the form or show the reference just saved.
		$pick = isset( $_GET['event'] ) ? sanitize_key( wp_unslash( $_GET['event'] ) ) : '';
		$tier = ( isset( $_GET['tier'] ) && 'vip' === $_GET['tier'] ) ? 'vip' : 'ga';
		$done = isset( $_GET['booked'] ) ? sanitize_text_field( wp_unslash( $_GET['booked'] ) ) : '';
		// phpcs:enable WordPress.Security.NonceVerification.Recommended
		ob_start();
		echo '<div class="ip-book" id="ip-book">';
		if ( '' !== $done ) {
			echo '<div class="ip-book__ok" role="status"><strong>Request received.</strong> Your reference is <b>' . esc_html( $done ) . '</b>. The events team replies within one business day with your tickets or package options. This is a concept site, so no payment is taken and no real tickets are sent.</div>';
		}
		echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="ip-form-book">';
		echo '<input type="hidden" name="action" value="ip_book">';
		wp_nonce_field( 'ip_book', 'ip_book_nonce' );
		echo '<label>Event<select name="event" required>';
		foreach ( $events as $slug => $e ) {
			echo '<option value="' . esc_attr( $slug ) . '"' . selected( $pick, $slug, false ) . '>' . esc_html( $e['name'] . ' · ' . $e['when'] ) . '</option>';
		}
		echo '</select></label>';
		echo '<div class="ip-book__row"><label>Ticket type<select name="tier"><option value="ga"' . selected( $tier, 'ga', false ) . '>General</option><option value="vip"' . selected( $tier, 'vip', false ) . '>VIP</option><option value="group">Group bundle (6+)</option><option value="table">VIP table (8+)</option></select></label>';
		echo '<label>How many<input type="number" name="qty" min="1" max="60" value="2" required></label></div>';
		echo '<label>Your name<input type="text" name="name" autocomplete="name" required></label>';
		echo '<div class="ip-book__row"><label>Email<input type="email" name="email" autocomplete="email" required></label>';
		echo '<label>Phone (optional)<input type="tel" name="phone" autocomplete="tel"></label></div>';
		echo '<label>Anything else? (optional)<textarea name="note" rows="3" placeholder="Birthday, company outing, seating needs"></textarea></label>';
		echo '<button type="submit" class="ip-book__go">Send booking request</button>';
		echo '<p class="ip-book__fine">No payment is taken now. We confirm prices and availability first.</p>';
		echo '</form></div>';
		return ob_get_clean();
	}
);

/**
 * Saves a booking request (the last 100 are kept) and sends the visitor back with a reference.
 */
function ip_book_handle() {
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/group-vip/' );
	$back = remove_query_arg( array( 'booked' ), $back );
	if ( ! isset( $_POST['ip_book_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ip_book_nonce'] ) ), 'ip_book' ) ) {
		wp_safe_redirect( $back );
		exit;
	}
	$events = ip_refresh_events();
	$ev     = isset( $_POST['event'] ) ? sanitize_key( wp_unslash( $_POST['event'] ) ) : '';
	if ( ! isset( $events[ $ev ] ) ) {
		wp_safe_redirect( $back );
		exit;
	}
	$ref = 'IP-' . strtoupper( wp_generate_password( 6, false, false ) );
	$row = array(
		'ref'   => $ref,
		'at'    => current_time( 'mysql' ),
		'event' => $ev,
		'tier'  => isset( $_POST['tier'] ) ? sanitize_key( wp_unslash( $_POST['tier'] ) ) : 'ga',
		'qty'   => isset( $_POST['qty'] ) ? max( 1, min( 60, absint( $_POST['qty'] ) ) ) : 1,
		'name'  => isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '',
		'email' => isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '',
		'phone' => isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '',
		'note'  => isset( $_POST['note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['note'] ) ) : '',
	);
	$all = get_option( 'ip_booking_requests', array() );
	if ( ! is_array( $all ) ) {
		$all = array();
	}
	array_unshift( $all, $row );
	update_option( 'ip_booking_requests', array_slice( $all, 0, 100 ), false );
	wp_safe_redirect(
		add_query_arg(
			array(
				'booked' => $ref,
				'event'  => $ev,
			),
			$back
		) . '#ip-book'
	);
	exit;
}
add_action( 'admin_post_nopriv_ip_book', 'ip_book_handle' );
add_action( 'admin_post_ip_book', 'ip_book_handle' );

/* ---- Styles, the popup's booking button, and theme cards in date order ---- */
add_action(
	'wp_footer',
	function () {
		if ( is_admin() ) {
			return;
		}
		$events = ip_refresh_events();
		echo '<style id="island-pulse-enhancements">'
			. '.ip-book{display:grid;gap:14px}.ip-form-book{display:grid;gap:14px}.ip-form-book label{display:grid;gap:6px;font-weight:600;color:#f3f1ee;font-size:.95rem}'
			. '.ip-book__row{display:grid;grid-template-columns:1fr 1fr;gap:14px}@media (max-width:600px){.ip-book__row{grid-template-columns:1fr}}'
			. '.ip-form-book input,.ip-form-book select,.ip-form-book textarea{min-height:48px;width:100%}'
			. '.ip-book__go{min-height:50px;border:0;border-radius:999px;background:linear-gradient(135deg,#ff6a4d,#db4f3d);color:#fff;font-weight:700;font-size:1rem;cursor:pointer}'
			. '.ip-book__fine{margin:0;color:#c9c5c0;font-size:.88rem}.ip-book__ok{background:rgba(255,194,61,.12);border:1px solid rgba(255,194,61,.4);color:#f3f1ee;border-radius:14px;padding:14px 16px}'
			. '.ip-ev__mon{white-space:nowrap}#ipm-when{margin:.2rem 0 .6rem;color:#ffc23d;font-weight:600}'
			. '.ip-nights__title{margin:2.4rem 0 .4rem}.ip-nights__lede{color:#c9c5c0;margin:0 0 1rem}a.ip-ev__btn{display:inline-flex;align-items:center;justify-content:center;text-decoration:none}'
			. '</style>';
		?>
<script>
(function(){
	var EV = <?php echo wp_json_encode( $events ); ?>;
	var BOOK = <?php echo wp_json_encode( esc_url_raw( home_url( '/group-vip/' ) ) ); ?>;
	var MONTHS = {JAN:1,FEB:2,MAR:3,APR:4,MAY:5,JUN:6,JUL:7,AUG:8,SEP:9,OCT:10,NOV:11,DEC:12};
	var byName = {};
	Object.keys(EV).forEach(function(k){ byName[EV[k].name] = k; });
	// Popup: show the dates and send "Reserve" to a booking form for that event.
	var nameEl = document.getElementById('ipm-name'), go = document.getElementById('ipm-go');
	if (nameEl && go) {
		var when = document.createElement('p'); when.id = 'ipm-when'; nameEl.parentNode.insertBefore(when, nameEl.nextSibling);
		var sync = function(){
			var slug = byName[nameEl.textContent];
			if (!slug) { return; }
			when.textContent = EV[slug].when;
			go.textContent = 'Book tickets';
			go.setAttribute('href', BOOK + '?event=' + encodeURIComponent(slug) + '#ip-book');
		};
		new MutationObserver(sync).observe(nameEl, {childList:true, characterData:true, subtree:true});
	}
	// Home page cards (day + month badge): put them in date order, soonest first.
	var keyOf = function(c){
		var m = (c.textContent || '').match(/(\d{1,2})\s*(JAN|FEB|MAR|APR|MAY|JUN|JUL|AUG|SEP|OCT|NOV|DEC)/);
		return m ? MONTHS[m[2]] * 100 + parseInt(m[1], 10) : 9999;
	};
	document.querySelectorAll('article').forEach(function(a){
		var p = a.parentElement; if (!p || p.dataset.ipSorted) { return; }
		var cards = Array.prototype.filter.call(p.children, function(c){ return c.tagName === 'ARTICLE'; });
		if (cards.length < 3 || keyOf(cards[0]) === 9999) { return; }
		cards.sort(function(x,y){ return keyOf(x) - keyOf(y); }).forEach(function(c){ p.appendChild(c); });
		p.dataset.ipSorted = '1';
	});
})();
</script>
		<?php
	},
	120
);
