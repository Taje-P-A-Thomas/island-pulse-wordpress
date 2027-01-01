<?php
/**
 * The festival finder sorts each event into the right season, vibe and price, keeps only the
 * events that fit every pick, and lists every event in its markup so the page works without scripts.
 *
 * Run: php tests/festival-finder-test.php
 */

define( 'ABSPATH', __DIR__ );

/** Stand-ins for the WordPress functions the file uses. */
function add_action() {}
function add_shortcode() {}
function esc_html( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' );
}
function esc_attr( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' );
}
function esc_url( $s ) {
	return (string) $s;
}
function home_url( $path = '' ) {
	return 'https://example.test' . $path;
}

require dirname( __DIR__ ) . '/mu-plugins/island-pulse-festival-finder.php';

$failures = 0;
/**
 * Records a failed check.
 *
 * @param bool   $ok   Whether the check passed.
 * @param string $what What was checked.
 */
function check( $ok, $what ) {
	global $failures;
	if ( ! $ok ) {
		++$failures;
		echo "FAIL: {$what}\n";
	}
}

$events = array(
	'trinidad'    => array(
		'mon'   => '16 FEB 2027',
		'name'  => 'Trinidad Carnival',
		'place' => 'Port of Spain',
		'tag'   => 'Mas',
		'ga'    => 'from $120',
	),
	'stlucia'     => array(
		'mon'   => '9 MAY 2027',
		'name'  => 'St Lucia Jazz and Arts',
		'place' => 'Gros Islet',
		'tag'   => 'Live',
		'ga'    => 'from $95',
	),
	'sumfest'     => array(
		'mon'   => '19 JUL 2027',
		'name'  => 'Reggae Sumfest',
		'place' => 'Montego Bay',
		'tag'   => 'Dancehall',
		'ga'    => 'from $70',
	),
	'nottinghill' => array(
		'mon'   => '30 AUG 2027',
		'name'  => 'Notting Hill Carnival',
		'place' => 'London',
		'tag'   => 'Street',
		'ga'    => 'Free entry',
	),
);

$want = array(
	'trinidad'    => array(
		'when'  => 'early',
		'vibe'  => 'carnival',
		'price' => 120,
	),
	'stlucia'     => array(
		'when'  => 'summer',
		'vibe'  => 'live',
		'price' => 95,
	),
	'sumfest'     => array(
		'when'  => 'summer',
		'vibe'  => 'dancehall',
		'price' => 70,
	),
	'nottinghill' => array(
		'when'  => 'late',
		'vibe'  => 'carnival',
		'price' => 0,
	),
);
foreach ( $want as $slug => $facts ) {
	check( ip_finder_facts( $events[ $slug ] ) === $facts, "facts for {$slug}" );
}

$fits = function ( $picked ) use ( $events ) {
	$out = array();
	foreach ( $events as $slug => $e ) {
		if ( ip_finder_matches( ip_finder_facts( $e ), $picked ) ) {
			$out[] = $slug;
		}
	}
	return $out;
};

check(
	array_keys( $events ) === $fits(
		array(
			'when'   => 'any',
			'vibe'   => 'any',
			'budget' => 'any',
		)
	),
	'no picks keeps every event'
);
check(
	array( 'stlucia', 'sumfest' ) === $fits(
		array(
			'when'   => 'summer',
			'vibe'   => 'any',
			'budget' => 'any',
		)
	),
	'May to Jul keeps the summer events'
);
check(
	array( 'sumfest', 'nottinghill' ) === $fits(
		array(
			'when'   => 'any',
			'vibe'   => 'any',
			'budget' => '75',
		)
	),
	'up to $75 keeps the cheaper events and free entry'
);
check(
	array() === $fits(
		array(
			'when'   => 'early',
			'vibe'   => 'dancehall',
			'budget' => 'any',
		)
	),
	'picks that nothing fits give no events'
);

$html = ip_finder_html( $events );
check( 4 === substr_count( $html, 'class="ip-ev"' ), 'markup lists every event' );
check( 4 === substr_count( $html, 'data-ip-event=' ), 'every card has a Get tickets button for the event popup' );
check( false !== strpos( $html, 'aria-pressed="true"' ), 'the Any chips start pressed' );
check( false !== strpos( $html, 'class="ip-empty" hidden' ), 'the no-match message starts hidden' );

echo $failures ? "{$failures} checks failed\n" : "festival finder: all checks passed\n";
exit( $failures ? 1 : 0 );
