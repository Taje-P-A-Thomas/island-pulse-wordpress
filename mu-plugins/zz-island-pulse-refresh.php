<?php
/**
 * Plugin Name: Island Pulse — Refresh (look, events, ticket detail, favicon)
 * Description: New visual look (keeps the dark + coral scheme), coral favicon, [ip_events] shortcode, and an event-detail popup so every "Get tickets" button leads somewhere. Self-contained; edits no other files.
 * Version: 2.1.0
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'ip_refresh_events' ) ) {
	function ip_refresh_events() {
		return array(
			'sumfest'     => array(
				'mon'   => 'JUL',
				'name'  => 'Reggae Sumfest',
				'place' => 'Montego Bay, Jamaica',
				'tag'   => 'Dancehall',
				'blurb' => 'Seven nights of the biggest reggae and dancehall acts on the island, right on the Montego Bay waterfront.',
				'ga'    => 'from $70',
				'vip'   => 'VIP $180',
			),
			'cropover'    => array(
				'mon'   => 'AUG',
				'name'  => 'Crop Over Grand Kadooment',
				'place' => 'Bridgetown, Barbados',
				'tag'   => 'Soca',
				'blurb' => 'Barbados\' carnival finale — feathers, soca trucks and a road march from sunrise to sundown.',
				'ga'    => 'from $85',
				'vip'   => 'VIP $210',
			),
			'trinidad'    => array(
				'mon'   => 'FEB',
				'name'  => 'Trinidad Carnival',
				'place' => 'Port of Spain, Trinidad',
				'tag'   => 'Mas',
				'blurb' => 'The greatest show on earth: two days of mas bands, pan and the biggest soca anthems of the year.',
				'ga'    => 'from $120',
				'vip'   => 'VIP $320',
			),
			'stlucia'     => array(
				'mon'   => 'MAY',
				'name'  => 'St Lucia Jazz and Arts',
				'place' => 'Gros Islet, St Lucia',
				'tag'   => 'Live',
				'blurb' => 'Island jazz, R&B and world acts on open-air stages across St Lucia\'s north coast.',
				'ga'    => 'from $95',
				'vip'   => 'VIP $240',
			),
			'spicemas'    => array(
				'mon'   => 'AUG',
				'name'  => 'Spice Mas Grenada',
				'place' => 'St George, Grenada',
				'tag'   => 'Jab Jab',
				'blurb' => 'Grenada\'s raw, oil-soaked J\'ouvert and a full carnival weekend of pan and mas.',
				'ga'    => 'from $60',
				'vip'   => 'VIP $150',
			),
			'nottinghill' => array(
				'mon'   => 'AUG',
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

/* ---------- Fonts, favicon, and the refreshed look (load late so it wins) ---------- */
add_action(
	'wp_head',
	function () {
		echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
		echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
		echo '<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">'; // phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedStylesheet -- printed right after the preconnect hints so the fonts start loading early.

		$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">'
		. '<rect width="64" height="64" rx="14" fill="#141110"/>'
		. '<circle cx="32" cy="23" r="9" fill="#db4f3d"/>'
		. '<path d="M22 46V31l20-4v15" fill="none" stroke="#f3f1ee" stroke-width="3.4" stroke-linecap="round"/>'
		. '<circle cx="21.5" cy="46" r="4.2" fill="#f3f1ee"/><circle cx="41.5" cy="42" r="4.2" fill="#f3f1ee"/>'
		. '</svg>';
		echo '<link rel="icon" href="data:image/svg+xml,' . rawurlencode( $svg ) . '">' . "\n";
		?>
<style id="ip-refresh">
:root{--ip-coral:#db4f3d;--ip-coral-2:#ff6a4d;--ip-ink:#0a0807;--ip-cream:#f3f1ee;--ip-cta-1:#c8412d;--ip-cta-2:#a93424;}
/* Ticket buttons: a deeper coral so white text reads at 5:1 or more (the bright coral stays for labels). */
body,.nv-content-wrap,.entry-content{font-family:"Inter",system-ui,sans-serif;}
h1,h2,h3,h4,.wp-block-heading{font-family:"Space Grotesk","Inter",sans-serif !important;letter-spacing:-.02em;}
h1{font-weight:700 !important;line-height:1.02 !important;}
main h1,.hero h1{font-size:clamp(2.6rem,6vw,4.4rem) !important;}
h2{font-weight:700 !important;font-size:clamp(1.8rem,3.4vw,2.7rem) !important;letter-spacing:-.025em;}
/* Primary buttons / CTAs -> coral gradient */
.wp-block-button__link,a.button,.ip-ev__btn,button.menu-toggle,.nv-navbar .wp-block-button__link{
background:linear-gradient(135deg,var(--ip-cta-1),var(--ip-cta-2)) !important;color:#fff !important;
border:0 !important;border-radius:999px !important;font-weight:600 !important;letter-spacing:.01em;
box-shadow:0 10px 26px rgba(219,79,61,.32) !important;transition:transform .18s ease,box-shadow .18s ease !important;}
.wp-block-button__link:hover,a.button:hover,.ip-ev__btn:hover{transform:translateY(-2px) !important;box-shadow:0 16px 34px rgba(219,79,61,.44) !important;}
/* Nav: tracked, lighter */
.nv-navbar-wrap .menu-item>a,.primary-menu-container .menu-item>a{font-weight:600 !important;letter-spacing:.01em;}
/* Cards (event posters, feature cards) on the dark theme */
article,.nv-card,.wp-block-column.is-layout-flow,.entry-content .wp-block-group{border-radius:18px;}
/* My own event strip, recoloured to coral to match the brand */
.ip-ev-grid{display:grid;gap:18px;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));margin:10px 0;}
.ip-ev{display:flex;flex-direction:column;gap:11px;padding:20px;border-radius:18px;
background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.1);backdrop-filter:blur(6px);}
.ip-ev__top{display:flex;align-items:center;gap:10px;}
.ip-ev__mon{font-family:"Space Grotesk",sans-serif;font-weight:700;font-size:12.5px;letter-spacing:.12em;
color:var(--ip-coral-2);background:rgba(219,79,61,.15);padding:4px 10px;border-radius:999px;}
.ip-ev__tag{font-size:12px;color:#c9c3bd;font-weight:600;}
.ip-ev__name{font-family:"Space Grotesk",sans-serif;font-weight:700;font-size:18px;line-height:1.2;color:#fff;margin:0;}
.ip-ev__place{font-size:14px;color:#b9b2ab;margin:0;}
.ip-ev__btn{margin-top:auto;text-align:center;font-size:14px;padding:11px 15px;cursor:pointer;}
/* Event detail popup */
#ip-modal{position:fixed;inset:0;z-index:99999;display:none;align-items:center;justify-content:center;padding:20px;
background:rgba(5,5,5,.74);backdrop-filter:blur(4px);}
#ip-modal.open{display:flex;}
#ip-modal .ip-card{max-width:460px;width:100%;background:#141110;border:1px solid rgba(255,255,255,.12);
border-radius:22px;padding:26px;color:var(--ip-cream);box-shadow:0 30px 80px rgba(0,0,0,.6);}
#ip-modal .ip-badge{display:inline-flex;gap:8px;align-items:center;font-family:"Space Grotesk",sans-serif;
font-weight:700;font-size:12.5px;letter-spacing:.12em;color:var(--ip-coral-2);background:rgba(219,79,61,.15);
padding:5px 11px;border-radius:999px;}
#ip-modal h3{font-size:1.7rem;margin:.5rem 0 .25rem;color:#fff;}
#ip-modal .ip-place{color:#c9c3bd;margin:0 0 1rem;}
#ip-modal .ip-blurb{color:#d7d1cb;line-height:1.55;margin:0 0 1.1rem;}
#ip-modal .ip-tiers{display:flex;gap:10px;margin-bottom:1.2rem;}
#ip-modal .ip-tier{flex:1;border:1px solid rgba(255,255,255,.14);border-radius:14px;padding:12px;text-align:center;}
#ip-modal .ip-tier b{display:block;font-family:"Space Grotesk",sans-serif;color:#fff;font-size:1.05rem;}
#ip-modal .ip-tier span{font-size:12px;color:#b9b2ab;letter-spacing:.06em;text-transform:uppercase;}
#ip-modal .ip-go{display:block;text-align:center;text-decoration:none;color:#fff;font-weight:600;padding:13px;
border-radius:999px;background:linear-gradient(135deg,var(--ip-cta-1),var(--ip-cta-2));box-shadow:0 10px 26px rgba(219,79,61,.32);}
#ip-modal .ip-x{float:right;cursor:pointer;color:#b9b2ab;font-size:22px;line-height:1;border:0;background:none;}
#ip-modal .ip-note{font-size:12px;color:#9a938c;text-align:center;margin:.8rem 0 0;}
</style>
		<?php
	},
	999
);

/* ---------- [ip_events] compact strip ---------- */
add_shortcode(
	'ip_events',
	function ( $atts ) {
		$atts   = shortcode_atts( array( 'limit' => 4 ), $atts, 'ip_events' );
		$limit  = max( 1, (int) $atts['limit'] );
		$events = array_slice( ip_refresh_events(), 0, $limit, true );
		$html   = '<div class="ip-ev-grid">';
		foreach ( $events as $slug => $e ) {
			$html .= '<div class="ip-ev">'
				. '<div class="ip-ev__top"><span class="ip-ev__mon">' . esc_html( $e['mon'] ) . '</span>'
				. '<span class="ip-ev__tag">' . esc_html( $e['tag'] ) . '</span></div>'
				. '<p class="ip-ev__name">' . esc_html( $e['name'] ) . '</p>'
				. '<p class="ip-ev__place">' . esc_html( $e['place'] ) . '</p>'
				. '<button type="button" class="ip-ev__btn" data-ip-event="' . esc_attr( $slug ) . '">Get tickets</button>'
				. '</div>';
		}
		$html .= '</div>';
		return $html;
	}
);

/* ---------- Modal markup + wiring (footer) ---------- */
add_action(
	'wp_footer',
	function () {
		$events  = ip_refresh_events();
		$enquire = home_url( '/group-vip/' );
		echo '<div id="ip-modal" role="dialog" aria-modal="true" aria-label="Event tickets"><div class="ip-card">'
		. '<button class="ip-x" type="button" aria-label="Close">&times;</button>'
		. '<span class="ip-badge" id="ipm-badge"></span>'
		. '<h3 id="ipm-name"></h3><p class="ip-place" id="ipm-place"></p>'
		. '<p class="ip-blurb" id="ipm-blurb"></p>'
		. '<div class="ip-tiers"><div class="ip-tier"><b id="ipm-ga"></b><span>General</span></div>'
		. '<div class="ip-tier"><b id="ipm-vip"></b><span>VIP</span></div></div>'
		. '<a class="ip-go" id="ipm-go" href="' . esc_url( $enquire ) . '">Reserve / enquire</a>'
		. '<p class="ip-note">E-tickets emailed instantly. Group &amp; VIP packages available.</p>'
		. '</div></div>';
		?>
<script>
(function(){
	var DATA = <?php echo wp_json_encode( $events ); ?>;
	var modal = document.getElementById('ip-modal');
	if(!modal) return;
	function openEv(slug){
	var e = DATA[slug]; if(!e){return;}
	document.getElementById('ipm-badge').textContent = e.mon + ' · ' + e.tag;
	document.getElementById('ipm-name').textContent = e.name;
	document.getElementById('ipm-place').textContent = e.place;
	document.getElementById('ipm-blurb').textContent = e.blurb;
	document.getElementById('ipm-ga').textContent = e.ga;
	document.getElementById('ipm-vip').textContent = e.vip;
	modal.classList.add('open');
	}
	function close(){ modal.classList.remove('open'); }
	modal.addEventListener('click', function(ev){ if(ev.target===modal || ev.target.classList.contains('ip-x')) close(); });
	document.addEventListener('keydown', function(ev){ if(ev.key==='Escape') close(); });
	// Buttons from the shortcode strip
	document.querySelectorAll('[data-ip-event]').forEach(function(b){
	b.addEventListener('click', function(){ openEv(b.getAttribute('data-ip-event')); });
	});
	// Theme's hardcoded "Get tickets" cards: match by event name to open the right popup
	var WHATSON = <?php echo wp_json_encode( esc_url_raw( home_url( '/whats-on/' ) ) ); ?>;
	var BOOKING = <?php echo wp_json_encode( esc_url_raw( home_url( '/group-vip/' ) ) ); ?>;
	var byName = {};
	Object.keys(DATA).forEach(function(k){ byName[DATA[k].name.toLowerCase().replace(/[^a-z]/g,'')] = k; });
	document.querySelectorAll('a').forEach(function(a){
	var t=(a.textContent||'').replace(/→/g,'').trim().toLowerCase();
	if(t==='see all events'){ a.setAttribute('href', WHATSON); }
	});
	document.querySelectorAll('a,button').forEach(function(a){
	var t=(a.textContent||'').replace(/→/g,'').trim().toLowerCase();
	if(t!=='get tickets') return;
	if(a.hasAttribute('data-ip-event')) return;
	var card = a.closest('article,li,.wp-block-column,.wp-block-group,div');
	var slug = null;
	for(var tries=0; card && tries<4 && !slug; tries++){
		var h = card.querySelector('h1,h2,h3,h4,.ip-ev__name');
		if(h){ var key=h.textContent.toLowerCase().replace(/[^a-z]/g,''); if(byName[key]){slug=byName[key];} }
		card = card.parentElement;
	}
	var href = a.tagName==='A' ? (a.getAttribute('href')||'') : '';
	if(slug){
		// A real address too, so the link still works opened in a new tab or before scripts load.
		if(a.tagName==='A' && (href==='' || href==='#')){ a.setAttribute('href', BOOKING + '?event=' + encodeURIComponent(slug) + '#ip-book'); }
		a.addEventListener('click', function(ev){ ev.preventDefault(); openEv(slug); });
	}
	// Only links that lead nowhere go to What's On; the calendar's own "Get Tickets" keep their event page.
	else if(a.tagName==='A' && (href==='' || href==='#')){ a.setAttribute('href', WHATSON); }
	});
})();
</script>
		<?php
	},
	99
);
