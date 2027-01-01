<?php
/**
 * Plugin Name: Island Pulse festival finder
 * Description: The [ip_finder] block on the Festival Finder page: pick when you are free, your vibe and your budget, and only the fetes that fit stay on screen. Built by Taje Thomas.
 * Version: 1.0.0
 * Author: Taje Thomas
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The choices shown as chips. Each value matches what ip_finder_facts() works out for an event.
 *
 * @return array<string, array{label: string, options: array<string, string>}>
 */
function ip_finder_groups() {
	return array(
		'when'   => array(
			'label'   => 'When are you free?',
			'options' => array(
				'any'    => 'Any time',
				'early'  => 'Jan to Apr',
				'summer' => 'May to Jul',
				'late'   => 'Aug to Dec',
			),
		),
		'vibe'   => array(
			'label'   => 'Your vibe',
			'options' => array(
				'any'       => 'Anything goes',
				'carnival'  => 'Carnival and mas',
				'live'      => 'Live music',
				'dancehall' => 'Dancehall',
			),
		),
		'budget' => array(
			'label'   => 'Budget per ticket',
			'options' => array(
				'any' => 'Any price',
				'75'  => 'Up to $75',
				'100' => 'Up to $100',
			),
		),
	);
}

/**
 * What the finder needs to know about one event: its season, its vibe and its lowest price.
 *
 * @param array $event One entry from ip_refresh_events().
 * @return array{when: string, vibe: string, price: int}
 */
function ip_finder_facts( $event ) {
	$months = array(
		'JAN' => 1,
		'FEB' => 2,
		'MAR' => 3,
		'APR' => 4,
		'MAY' => 5,
		'JUN' => 6,
		'JUL' => 7,
		'AUG' => 8,
		'SEP' => 9,
		'OCT' => 10,
		'NOV' => 11,
		'DEC' => 12,
	);
	$month  = 0;
	if ( preg_match( '/\b(JAN|FEB|MAR|APR|MAY|JUN|JUL|AUG|SEP|OCT|NOV|DEC)\b/', strtoupper( (string) $event['mon'] ), $m ) ) {
		$month = $months[ $m[1] ];
	}
	if ( $month >= 1 && $month <= 4 ) {
		$when = 'early';
	} elseif ( $month >= 5 && $month <= 7 ) {
		$when = 'summer';
	} else {
		$when = 'late';
	}

	$tag = strtolower( (string) $event['tag'] );
	if ( 'live' === $tag ) {
		$vibe = 'live';
	} elseif ( 'dancehall' === $tag ) {
		$vibe = 'dancehall';
	} else {
		$vibe = 'carnival';
	}

	// "Free entry" is 0; "from $120" is 120.
	$price = preg_match( '/(\d+)/', (string) $event['ga'], $p ) ? (int) $p[1] : 0;

	return array(
		'when'  => $when,
		'vibe'  => $vibe,
		'price' => $price,
	);
}

/**
 * Whether an event fits the picked chips. Used by the tests; the page does the same in the browser.
 *
 * @param array $facts  From ip_finder_facts().
 * @param array $picked Keys when, vibe and budget; 'any' matches everything.
 * @return bool
 */
function ip_finder_matches( $facts, $picked ) {
	if ( 'any' !== $picked['when'] && $facts['when'] !== $picked['when'] ) {
		return false;
	}
	if ( 'any' !== $picked['vibe'] && $facts['vibe'] !== $picked['vibe'] ) {
		return false;
	}
	if ( 'any' !== $picked['budget'] && $facts['price'] > (int) $picked['budget'] ) {
		return false;
	}
	return true;
}

/**
 * The finder's markup. Every event is in the page, so it still lists them all without scripts.
 *
 * @param array $events Events keyed by slug, as ip_refresh_events() returns them.
 * @return string
 */
function ip_finder_html( $events ) {
	$html = '<div class="ip-finder" id="ip-finder">';
	foreach ( ip_finder_groups() as $key => $group ) {
		$html .= '<h4 id="ipf-' . esc_attr( $key ) . '">' . esc_html( $group['label'] ) . '</h4>'
		. '<div class="ip-chips" role="group" aria-labelledby="ipf-' . esc_attr( $key ) . '">';
		foreach ( $group['options'] as $value => $label ) {
			$on    = 'any' === $value;
			$html .= '<button type="button" class="ip-chip' . ( $on ? ' on' : '' ) . '" data-ipf-group="' . esc_attr( $key ) . '" data-ipf-value="' . esc_attr( $value ) . '" aria-pressed="' . ( $on ? 'true' : 'false' ) . '">' . esc_html( $label ) . '</button>';
		}
		$html .= '</div>';
	}
	$html .= '<p class="ipf-count" role="status" aria-live="polite">' . esc_html( sprintf( '%d fetes fit', count( $events ) ) ) . '</p>';
	$html .= '<div class="ip-ev-grid">';
	foreach ( $events as $slug => $e ) {
		$f     = ip_finder_facts( $e );
		$html .= '<div class="ip-ev" data-ipf-when="' . esc_attr( $f['when'] ) . '" data-ipf-vibe="' . esc_attr( $f['vibe'] ) . '" data-ipf-price="' . esc_attr( (string) $f['price'] ) . '">'
		. '<div class="ip-ev__top"><span class="ip-ev__mon">' . esc_html( $e['mon'] ) . '</span><span class="ip-ev__tag">' . esc_html( $e['tag'] ) . '</span></div>'
		. '<p class="ip-ev__name">' . esc_html( $e['name'] ) . '</p>'
		. '<p class="ip-ev__place">' . esc_html( $e['place'] . ' · ' . $e['ga'] ) . '</p>'
		. '<button type="button" class="ip-ev__btn" data-ip-event="' . esc_attr( $slug ) . '">Get tickets</button>'
		. '</div>';
	}
	$html .= '<p class="ip-empty" hidden>No fetes fit all three picks. Try another month or a bigger budget, or <a href="' . esc_url( home_url( '/group-vip/' ) ) . '">ask us to build a package</a>.</p>';
	$html .= '</div></div>';
	return $html;
}

add_shortcode(
	'ip_finder',
	function () {
		if ( ! function_exists( 'ip_refresh_events' ) ) {
			return '';
		}
		return ip_finder_html( ip_refresh_events() );
	}
);

/* Chip picks filter the cards in place. */
add_action(
	'wp_footer',
	function () {
		if ( ! is_page( 'festival-finder' ) ) {
			return;
		}
		?>
<style>.ipf-count{color:var(--ip-muted,#b9b9c0);margin:0 0 14px;font-weight:600}.ip-finder .ip-ev[hidden]{display:none!important}</style>
<script>
(function(){
	var box = document.getElementById('ip-finder');
	if(!box) return;
	var picked = {when:'any', vibe:'any', budget:'any'};
	var cards = box.querySelectorAll('.ip-ev');
	var empty = box.querySelector('.ip-empty');
	var count = box.querySelector('.ipf-count');
	function apply(){
		var shown = 0;
		cards.forEach(function(c){
			var ok = (picked.when === 'any' || c.dataset.ipfWhen === picked.when)
				&& (picked.vibe === 'any' || c.dataset.ipfVibe === picked.vibe)
				&& (picked.budget === 'any' || parseInt(c.dataset.ipfPrice, 10) <= parseInt(picked.budget, 10));
			c.hidden = !ok;
			if(ok){ shown++; }
		});
		empty.hidden = shown > 0;
		count.textContent = shown === 1 ? '1 fete fits' : shown + ' fetes fit';
	}
	box.querySelectorAll('[data-ipf-group]').forEach(function(b){
		b.addEventListener('click', function(){
			var g = b.dataset.ipfGroup;
			picked[g] = b.dataset.ipfValue;
			box.querySelectorAll('[data-ipf-group="' + g + '"]').forEach(function(o){
				var on = o === b;
				o.classList.toggle('on', on);
				o.setAttribute('aria-pressed', on ? 'true' : 'false');
			});
			apply();
		});
	});
})();
</script>
		<?php
	},
	100
);
