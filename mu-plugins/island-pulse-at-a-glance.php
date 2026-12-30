<?php
/**
 * Plugin Name: Island Pulse at a glance
 * Description: A dashboard widget for the group and VIP ticket requests: how many are waiting for payment (amber) or paid with the PayPal sandbox (green), plus the latest ten with their reference, event, tier and size. The requests were only emailed before; now the team can see them in WordPress too.
 * Author: Taje Thomas
 * License: GPL-2.0-or-later
 *
 * Colours follow one rule on every Taje Thomas concept site: green means done or paid,
 * amber means waiting on someone, grey means closed, and red is kept for real errors.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The saved ticket requests (newest first), as the request form stores them. */
function island_pulse_glance_requests() {
	$all = get_option( 'ip_booking_requests', array() );
	return is_array( $all ) ? array_values( array_filter( $all, 'is_array' ) ) : array();
}

/** Counts for the widget: all, this week, paid and waiting for payment. */
function island_pulse_glance_counts( $rows, $now ) {
	$counts = array(
		'all'     => count( $rows ),
		'week'    => 0,
		'paid'    => 0,
		'waiting' => 0,
	);
	foreach ( $rows as $row ) {
		$at = isset( $row['at'] ) ? strtotime( $row['at'] ) : false;
		if ( $at && $at >= $now - 7 * DAY_IN_SECONDS ) {
			++$counts['week'];
		}
		if ( ! empty( $row['paypal_sandbox'] ) ) {
			++$counts['paid'];
		} else {
			++$counts['waiting'];
		}
	}
	return $counts;
}

/** Background and text colours for a pill (AA contrast). */
function island_pulse_glance_pill( $tone ) {
	return 'display:inline-block;padding:2px 8px;border-radius:99px;font-weight:600;' . ( 'success' === $tone ? 'background:#d1e7dd;color:#0f5132' : 'background:#fff3cd;color:#664d03' );
}

/** The widget. */
function island_pulse_glance_widget() {
	$rows = island_pulse_glance_requests();
	if ( ! $rows ) {
		echo '<p>No group or VIP ticket requests yet. They appear here as soon as someone sends the request form.</p>';
		return;
	}
	$c = island_pulse_glance_counts( $rows, current_time( 'timestamp' ) ); // phpcs:ignore WordPress.DateTime.CurrentTimeTimestamp.Requested -- the saved times are in site time.
	echo '<p><span style="' . esc_attr( island_pulse_glance_pill( 'pending' ) ) . '">' . (int) $c['waiting'] . ' waiting for payment</span> <span style="' . esc_attr( island_pulse_glance_pill( 'success' ) ) . '">' . (int) $c['paid'] . ' paid (test)</span></p>';
	echo '<p style="color:#41464b">' . (int) $c['week'] . ' this week, ' . (int) $c['all'] . ' in all (the latest 100 are kept).</p>';
	$events = function_exists( 'ip_refresh_events' ) ? ip_refresh_events() : array();
	echo '<table class="widefat striped"><thead><tr><th scope="col">Reference</th><th scope="col">Event</th><th scope="col">Tickets</th><th scope="col">Payment</th></tr></thead><tbody>';
	foreach ( array_slice( $rows, 0, 10 ) as $row ) {
		$paid = ! empty( $row['paypal_sandbox'] );
		$tier = isset( $row['tier'] ) && 'vip' === $row['tier'] ? 'VIP' : 'General';
		$qty  = isset( $row['qty'] ) ? (int) $row['qty'] : 1;
		echo '<tr><td><strong>' . esc_html( isset( $row['ref'] ) ? $row['ref'] : '' ) . '</strong><br><small>' . esc_html( isset( $row['name'] ) ? $row['name'] : '' ) . '</small></td>';
		$slug = isset( $row['event'] ) ? (string) $row['event'] : '';
		echo '<td>' . esc_html( isset( $events[ $slug ]['name'] ) ? $events[ $slug ]['name'] : $slug ) . '</td>';
		echo '<td>' . (int) $qty . ' x ' . esc_html( $tier ) . '</td>';
		echo '<td><span style="' . esc_attr( island_pulse_glance_pill( $paid ? 'success' : 'pending' ) ) . '">' . ( $paid ? 'Paid (test)' : 'Waiting' ) . '</span></td></tr>';
	}
	echo '</tbody></table>';
}

add_action(
	'wp_dashboard_setup',
	function () {
		if ( current_user_can( 'edit_posts' ) ) {
			wp_add_dashboard_widget( 'island_pulse_glance', 'Ticket requests at a glance', 'island_pulse_glance_widget' );
		}
	}
);
