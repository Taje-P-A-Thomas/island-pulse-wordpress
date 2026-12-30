<?php
/**
 * The ticket requests widget counts requests the way the team expects: paid (green) when the
 * PayPal sandbox marked them paid, waiting (amber) otherwise, and "this week" by the saved time.
 *
 * Run: php tests/at-a-glance-test.php
 */

define( 'ABSPATH', __DIR__ );
define( 'DAY_IN_SECONDS', 86400 );

/** Stand-in for WordPress's add_action: the file only registers hooks when loaded. */
function add_action() {}

require dirname( __DIR__ ) . '/mu-plugins/island-pulse-at-a-glance.php';

$now  = strtotime( '2027-01-10 12:00:00' );
$rows = array(
	array(
		'ref' => 'IP-AAA111',
		'at'  => '2027-01-09 09:00:00',
	),
	array(
		'ref'            => 'IP-BBB222',
		'at'             => '2027-01-08 18:30:00',
		'paypal_sandbox' => 'Paid US$240 with the PayPal sandbox (test, no real money)',
	),
	array(
		'ref' => 'IP-CCC333',
		'at'  => '2026-12-01 10:00:00',
	),
	array( 'ref' => 'IP-DDD444' ),
);

$got  = island_pulse_glance_counts( $rows, $now );
$want = array(
	'all'     => 4,
	'week'    => 2,
	'paid'    => 1,
	'waiting' => 3,
);
$ok   = $got === $want
	&& false !== strpos( island_pulse_glance_pill( 'success' ), '#d1e7dd;color:#0f5132' )
	&& false !== strpos( island_pulse_glance_pill( 'pending' ), '#fff3cd;color:#664d03' )
	&& array( 'all' => 0, 'week' => 0, 'paid' => 0, 'waiting' => 0 ) === island_pulse_glance_counts( array(), $now ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing

if ( ! $ok ) {
	fwrite( STDERR, 'not ok - counts were ' . var_export( $got, true ) . "\n" );
	exit( 1 );
}
echo "ok - ticket request counts and colours hold\n";
