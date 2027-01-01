<?php
/**
 * Plugin Name: Island Pulse Design
 * Description: Brand styling for the Island Pulse Events redesign (black, coral red and sunset gold).
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Footer credit: "Built by Taje Thomas" (replaces any earlier agency credit).
add_filter(
	'theme_mod_footer_copyright_content',
	function () {
		return '&copy; ' . gmdate( 'Y' ) . ' ' . esc_html( get_bloginfo( 'name' ) ) . ' &middot; Designed and Developed by <strong>Tajé Pierre André Thomas</strong>';
	}
);
add_action(
	'template_redirect',
	function () {
		if ( is_admin() || wp_doing_ajax() ) {
			return;
		}
		ob_start(
			function ( $html ) {
				$html = preg_replace( '~(Created\s+and\s+)?(Designed|Developed|Created|Built|Website)\s+(and\s+\w+\s+)?by\s*<a[^>]*tempah[^>]*>.*?</a>~is', 'Designed and Developed by <strong>Tajé Pierre André Thomas</strong>', $html );
				$html = preg_replace( '~<a[^>]*tempah[^>]*>.*?</a>~is', '', $html );
				$html = preg_replace( '~A\s+Tempah\s+L[Tt][Dd]\.?\s+Service~', '', $html );
				return preg_replace( '~Tempah\s*(Studios\s*)?(Limited|Ltd\.?|LTd\.?)~i', 'Taje Thomas', $html );
			}
		);
	}
);
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'pw-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- external Google Fonts file; a version string would only break its caching.
		wp_register_style( 'pw-design', false, array(), '1.0' );
		wp_enqueue_style( 'pw-design' );
		wp_add_inline_style( 'pw-design', ip_design_css() );
	},
	99
);

add_action(
	'wp_footer',
	function () { ?>
<script>
(function(){if(window.matchMedia('(prefers-reduced-motion: reduce)').matches)return;var els=document.querySelectorAll('.pw-reveal,.pw-cards>.pw-card,.pw-steps>.wp-block-column,.pw-quote,.pw-faq details,.ip-ev');
if(!('IntersectionObserver' in window)){return}document.documentElement.classList.add('pw-anim');
var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('is-in');io.unobserve(e.target)}})},{threshold:.1,rootMargin:'0px 0px -40px 0px'});
[].forEach.call(els,function(el,i){el.style.transitionDelay=(i%3)*90+'ms';io.observe(el)})})();
</script>
		<?php
	},
	99
);

add_action(
	'enqueue_block_editor_assets',
	function () {
		wp_enqueue_style( 'pw-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700;800&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- external Google Fonts file; a version string would only break its caching.
	}
);

function ip_design_css() {
	return <<<'CSS'
:root{--ip-black:#050505;--ip-ink:#0E0E0F;--ip-card:#151517;--ip-line:rgba(255,255,255,.09);--ip-red:#DB4F3D;--ip-red-d:#B93A2A;--ip-gold:#FFC23D;--ip-green:#5BBF4A;--ip-text:#F3F1EE;--ip-muted:#A8A4A0;--pw-radius:18px}
html,body{background:var(--ip-black)!important}
body{font-family:Inter,system-ui,-apple-system,"Segoe UI",sans-serif;color:var(--ip-text);-webkit-font-smoothing:antialiased}
body .neve-main,body #content,.nv-content-wrap,.single-page-container,.container-wrap{background:transparent!important}
h1,h2,h3,h4,h5,.site-title{font-family:Poppins,Inter,sans-serif;color:#fff;letter-spacing:-.015em}
p,li,td,dd,dt,label{color:inherit}
a{color:var(--ip-gold)}a:hover{color:#fff}
/* header */
.hfg_header,.header-main,.header-main-inner,.hfg_header .header--row,.header-top,.header-bottom{background:rgba(5,5,5,.92)!important;border:0!important}
.hfg_header{position:sticky;top:0;z-index:60;backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);box-shadow:0 1px 0 var(--ip-line)}
.admin-bar .hfg_header{top:32px}
.nav-ul a,.nav-menu-primary a{font-weight:600!important;color:#fff!important}
.nav-ul a:hover,.nav-ul li.current-menu-item>.wrap>a{color:var(--ip-gold)!important}
.nav-ul .sub-menu{background:#121214!important;border:1px solid var(--ip-line);border-radius:14px;padding:6px 0}
.nav-ul .sub-menu a{color:#E8E6E3!important}
.nav-ul li.pw-menu-cta>.wrap>a,.nav-ul li.pw-menu-cta>a{background:var(--ip-red-d);color:#fff!important;border-radius:999px;padding:.55em 1.25em!important;box-shadow:0 8px 22px rgba(219,79,61,.35)}
.nav-ul li.pw-menu-cta>.wrap>a:hover{background:#9e2f21}
.builder-item--header_cart_icon svg,.header .nv-icon svg,.menu-item-nav-search svg{fill:#fff!important;color:#fff!important}
/* wordmark */
.site-logo .brand img{display:none!important}
.site-logo .brand{display:inline-flex!important;align-items:center;gap:11px;text-decoration:none!important}
.site-logo .brand::before{content:"";width:42px;height:42px;flex:none;border-radius:12px;background:var(--ip-red) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 9a3 3 0 0 0 0 6v3a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1v-3a3 3 0 0 0 0-6V6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1z'/%3E%3Cpath d='M13 5v2M13 11v2M13 17v2'/%3E%3C/svg%3E") center/24px no-repeat;box-shadow:0 8px 20px rgba(219,79,61,.4);transform:rotate(-8deg)}
.site-logo .brand::after{content:"Island Pulse";font-family:Poppins,sans-serif;font-weight:800;font-size:1.45rem;letter-spacing:-.02em;color:#fff;white-space:nowrap}
.site-logo,.site-logo .brand{white-space:nowrap;flex-wrap:nowrap}
.builder-item--logo{min-width:max-content}
.site-description,.site-logo .title-logo-wrapper{display:none!important}
/* buttons */
.wp-block-button__link,.button,button[type=submit],input[type=submit],.tribe-common-c-btn,.tribe-common .tribe-common-c-btn,.tribe-tickets__tickets-buy,.tribe-common-c-btn-border{background:var(--ip-red-d)!important;color:#fff!important;border:0!important;border-radius:999px!important;padding:.85em 1.6em!important;font-weight:600!important;font-family:Inter,sans-serif!important;box-shadow:0 10px 24px rgba(219,79,61,.3);transition:transform .15s,background .15s}
.wp-block-button__link:hover,.button:hover,button[type=submit]:hover,input[type=submit]:hover,.tribe-common-c-btn:hover{background:#9e2f21!important;transform:translateY(-1px)}
.is-style-outline .wp-block-button__link{background:transparent!important;color:#fff!important;box-shadow:inset 0 0 0 2px rgba(255,255,255,.7)!important}
/* sections */
.pw-section{padding:clamp(56px,8vw,104px) 20px!important;margin:0!important}
.pw-ink{background:var(--ip-ink)}
.pw-hero{position:relative;overflow:hidden;background:radial-gradient(900px 520px at 88% 0%,rgba(219,79,61,.38),transparent 62%),radial-gradient(700px 420px at 0% 100%,rgba(255,194,61,.16),transparent 60%),var(--ip-black);color:#fff}
.pw-hero h1{color:#fff;font-size:clamp(2.4rem,5.4vw,4.2rem)!important;line-height:1.04;font-weight:800;margin:0 0 .35em}
.pw-hero h1 em{font-style:normal;background:linear-gradient(90deg,var(--ip-gold),var(--ip-red));-webkit-background-clip:text;background-clip:text;color:transparent}
.pw-hero p{color:rgba(255,255,255,.82);font-size:clamp(1.05rem,1.6vw,1.22rem);max-width:600px}
.pw-hero .wp-block-columns{position:relative;z-index:1;gap:56px!important}
.pw-eyebrow{display:inline-block;background:rgba(255,194,61,.12);color:var(--ip-gold)!important;border:1px solid rgba(255,194,61,.25);border-radius:999px;padding:.35em 1em;font-size:.8rem!important;font-weight:700;letter-spacing:.08em;text-transform:uppercase}
p.pw-eyebrow.pw-center{display:table;margin-left:auto!important;margin-right:auto!important}
.pw-center{text-align:center}
.pw-lead{font-size:1.12rem;color:var(--ip-muted);max-width:680px;margin-left:auto!important;margin-right:auto!important}
.pw-section h2{font-size:clamp(1.9rem,3.6vw,2.8rem);font-weight:800;margin-bottom:.35em}
/* cards */
.pw-cards{gap:22px!important}
.pw-card{background:var(--ip-card);border-radius:var(--pw-radius);padding:28px!important;border:1px solid var(--ip-line);height:100%;transition:transform .2s,border-color .2s}
.pw-card:hover{transform:translateY(-4px);border-color:rgba(219,79,61,.45)}
.pw-card h3{font-size:1.18rem;margin:.6em 0 .3em}.pw-card p{color:var(--ip-muted);margin:0}
.pw-icon{width:52px;height:52px;border-radius:14px;background:rgba(219,79,61,.14);display:flex;align-items:center;justify-content:center}
.pw-icon svg{width:27px;height:27px;stroke:var(--ip-gold);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.pw-step-num{font-family:Poppins,sans-serif;font-weight:800;font-size:2.4rem;color:var(--ip-red);line-height:1}
.pw-steps>.wp-block-column{background:var(--ip-card);border:1px solid var(--ip-line);border-radius:var(--pw-radius);padding:28px!important}
.pw-steps>.wp-block-column p{color:var(--ip-muted)}
/* strip */
.pw-strip{background:var(--ip-ink);border-top:1px solid var(--ip-line);border-bottom:1px solid var(--ip-line);padding:20px!important;margin:0!important}
.pw-strip ul{list-style:none;margin:0 auto;padding:0;display:flex;flex-wrap:wrap;justify-content:center;gap:12px 36px;max-width:1140px}
.pw-strip li{display:flex;align-items:center;gap:10px;font-weight:600;color:#fff;font-size:.95rem}
.pw-strip svg{width:22px;height:22px;stroke:var(--ip-gold);fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
/* cta */
.pw-cta{border-radius:28px;background:radial-gradient(600px 300px at 100% 0%,rgba(255,194,61,.35),transparent 60%),linear-gradient(135deg,var(--ip-red) 0%,#8E2318 100%);color:#fff;padding:clamp(36px,5vw,64px)!important}
.pw-cta h2,.pw-cta p{color:#fff}.pw-cta .wp-block-button__link{background:#000!important;box-shadow:none}
/* quotes */
.pw-quote{background:var(--ip-card);border:1px solid var(--ip-line);border-radius:var(--pw-radius);padding:28px!important;height:100%}
.pw-quote p.pw-stars{color:var(--ip-gold);letter-spacing:3px;margin:0 0 10px}
.pw-quote p.pw-q{font-size:1.02rem;color:#EDEBE8;margin:0 0 18px}
.pw-quote p.pw-who{margin:0;font-weight:600;color:#fff}.pw-quote p.pw-who span{display:block;font-weight:400;color:var(--ip-muted);font-size:.88rem}
/* FAQ */
.pw-faq details{background:var(--ip-card);border:1px solid var(--ip-line);border-radius:16px;padding:0 22px;margin-bottom:12px}
.pw-faq summary{cursor:pointer;list-style:none;padding:20px 30px 20px 0;font-weight:600;color:#fff;position:relative}
.pw-faq summary::-webkit-details-marker{display:none}
.pw-faq summary::after{content:"+";position:absolute;right:0;top:50%;transform:translateY(-50%);font-size:1.5rem;color:var(--ip-red);transition:transform .2s}
.pw-faq details[open] summary::after{transform:translateY(-50%) rotate(45deg)}
.pw-faq details p{margin:0 0 20px;color:var(--ip-muted)}
/* page head */
.nv-page-title-wrap,.nv-big-title{display:none}
.pw-page-head{background:radial-gradient(800px 360px at 90% 0%,rgba(219,79,61,.35),transparent 60%),var(--ip-black);border-bottom:1px solid var(--ip-line);padding:76px 20px 64px!important;margin:0!important}
.pw-page-head h1{color:#fff;font-size:clamp(2.1rem,4.4vw,3.3rem);font-weight:800;margin:0 0 .3em}
.pw-page-head p{color:rgba(255,255,255,.8);font-size:1.1rem;margin:0}
/* forms */
input[type=text],input[type=email],input[type=tel],input[type=number],input[type=date],input[type=search],input[type=password],select,textarea{background:#0B0B0C!important;color:#fff!important;border:1px solid rgba(255,255,255,.16)!important;border-radius:12px!important;padding:.75em 1em!important}
input:focus,select:focus,textarea:focus{border-color:var(--ip-red)!important;box-shadow:0 0 0 3px rgba(219,79,61,.25)!important;outline:0}
::placeholder{color:#77726E}
.everest-forms{background:var(--ip-card);border:1px solid var(--ip-line);border-radius:22px;padding:28px}
.everest-forms label,.evf-field-label{color:#fff!important;font-weight:600}
/* footer */
.site-footer,.hfg_footer .footer--row,.footer-bottom{background:#000!important;color:rgba(255,255,255,.7);border-top:1px solid var(--ip-line)}
.site-footer a{color:#fff}
#placeholder-widget-text{display:none!important}
/* mobile menu */
.header-menu-sidebar,.header-menu-sidebar-bg,.header-menu-sidebar-inner{background:#0A0A0B!important}
.header-menu-sidebar .nav-ul li>.wrap>a,.header-menu-sidebar .nav-ul li>a{color:#fff!important;font-size:1.1rem!important;font-weight:600!important;padding:14px 0!important}
.header-menu-sidebar .nav-ul li{border-bottom:1px solid var(--ip-line)}
.header-menu-sidebar .nav-ul li.current-menu-item>.wrap>a{color:var(--ip-gold)!important}
.header-menu-sidebar .sub-menu{background:transparent!important;border:0}
.header-menu-sidebar .sub-menu a{font-size:1rem!important;font-weight:500!important;color:rgba(255,255,255,.78)!important}
.header-menu-sidebar .caret-wrap,.header-menu-sidebar .caret svg{color:var(--ip-gold)!important;fill:var(--ip-gold)!important}
.header-menu-sidebar .nav-ul li.pw-menu-cta{border-bottom:0;margin-top:14px}
.header-menu-sidebar .nav-ul li.pw-menu-cta>.wrap>a,.header-menu-sidebar .nav-ul li.pw-menu-cta>a{justify-content:center!important;text-align:center;padding:14px 20px!important;width:100%}
.navbar-toggle,.menu-mobile-toggle{background:transparent!important;color:#fff!important;box-shadow:none!important;border:1px solid rgba(255,255,255,.25)!important;border-radius:12px!important;padding:10px 12px!important}
.navbar-toggle .icon-bar{background:#fff!important}
@media(min-width:960px){.header-main .nav-ul{flex-wrap:nowrap!important}.header-main .nav-ul>li>.wrap>a{white-space:nowrap}}
/* reveal */
.pw-anim .pw-reveal,.pw-anim .pw-cards>.pw-card,.pw-anim .pw-steps>.wp-block-column,.pw-anim .pw-quote,.pw-anim .pw-faq details,.pw-anim .ip-ev{opacity:0;transform:translateY(22px);transition:opacity .6s ease,transform .6s ease}
.pw-anim .is-in{opacity:1!important;transform:none!important}
/* The Events Calendar + tickets, dark */
.tribe-common,.tribe-events,.tribe-events-pg-template,.tribe-events-single,#tribe-events-pg-template{--tec-color-background:#050505;--tec-color-background-events:#050505;--tec-color-text-primary:#F3F1EE;--tec-color-text-secondary:#A8A4A0;--tec-color-text-event-title:#fff;--tec-color-text-event-date:#FFC23D;--tec-color-link-primary:#FFC23D;--tec-color-link-accent:#FFC23D;--tec-color-accent-primary:#DB4F3D;--tec-color-accent-primary-hover:#B93A2A;--tec-color-button-primary:#DB4F3D;--tec-color-border-default:rgba(255,255,255,.12);--tec-color-border-secondary:rgba(255,255,255,.12);--tec-color-background-secondary:#151517;--tec-color-icon-primary:#FFC23D;--tec-color-icon-active:#DB4F3D;--tec-color-day-marker-month:#FFC23D;--tec-color-background-transparent:rgba(5,5,5,.9)}
.tribe-events-pg-template,.tribe-events-single{color:var(--ip-text)}
.tribe-events .tribe-events-c-top-bar__datepicker-button,.tribe-events-c-search__input{color:#fff!important}
.tribe-events .tribe-events-calendar-list__event-row{background:var(--ip-card);border:1px solid var(--ip-line);border-radius:20px;padding:20px;margin-bottom:18px}
.tribe-events-single-event-title{font-family:Poppins,sans-serif!important;color:#fff!important}
.tribe-events-single .tribe-events-event-meta{background:var(--ip-card)!important;border:1px solid var(--ip-line)!important;border-radius:18px;color:var(--ip-text)}
.tribe-events-meta-group .tribe-events-single-section-title,.tribe-events-event-meta dt{color:#fff!important}
.tribe-events-event-meta dd,.tribe-events-event-meta a{color:var(--ip-muted)!important}
.tribe-tickets__tickets-wrapper,.tribe-tickets__rsvp-wrapper,.tribe-common .tribe-tickets__tickets-form,.tribe-tickets__tickets-item{background:var(--ip-card)!important;border-color:var(--ip-line)!important;color:var(--ip-text)!important;border-radius:18px}
.tribe-tickets__tickets-title,.tribe-tickets__tickets-item-content-title,.tribe-tickets__tickets-sale-price,.tribe-tickets__tickets-footer-total,.tribe-tickets__tickets-footer-quantity,.tribe-tickets__tickets-item-extra-available{color:#fff!important}
.tribe-tickets__tickets-item-quantity-number-input{background:#0B0B0C!important;color:#fff!important}
.tribe-tickets__tickets-item-quantity-add,.tribe-tickets__tickets-item-quantity-remove{color:var(--ip-gold)!important}
.tribe-tickets__commerce-checkout,.tribe-tickets__commerce-checkout-cart,.tribe-tickets__commerce-order{color:var(--ip-text)}
.tribe-tickets__commerce-checkout-header-title,.tribe-tickets__commerce-checkout-cart-header-title,.tribe-tickets__commerce-order-header-title{color:#fff!important}
.single-tribe_events .nv-single-post-wrap,.single-tribe_events .tribe-events-single,.single-tribe_events #tribe-events-pg-template,.single-tribe_events .tribe_events{max-width:1000px!important;margin-left:auto!important;margin-right:auto!important}
.single-tribe_events .tribe-block__event-price,.single-tribe_events .tribe-block__event-price *,.tribe-block__organizer__title h3,.tribe-block__organizer__details,.tribe-block__venue__name h3,.tribe-events-schedule *{color:#F3F1EE!important}
.tribe-block__event-price__cost{color:var(--ip-gold)!important;font-weight:700}
.tribe-events-c-subscribe-dropdown__button-text{background:transparent!important;color:#fff!important}
.tribe-events-c-subscribe-dropdown__button{background:transparent!important;border:1px solid rgba(255,255,255,.25)!important;box-shadow:none!important}
.single-tribe_events #comments,.single-tribe_events .comment-respond{display:none!important}
.comment-respond,.comments-area{background:var(--ip-card)!important;border:1px solid var(--ip-line);border-radius:20px;color:var(--ip-text)}
.ip-single{display:grid;grid-template-columns:320px 1fr;gap:32px;align-items:center;background:var(--ip-card);border:1px solid var(--ip-line);border-radius:24px;padding:22px;margin:10px 0 34px}
.ip-single-poster{width:100%;border-radius:18px;display:block;box-shadow:0 24px 50px rgba(0,0,0,.5)}
.ip-single-pitch{font-size:1.15rem;color:#EDEBE8;margin:.6em 0}
.ip-single-dress{color:var(--ip-muted)}
@media (max-width:781px){.ip-single{grid-template-columns:1fr}}
.tribe-tickets__commerce-checkout *:not(a):not(button){color:#E8E6E3}
.tribe-tickets__commerce-checkout-cart-footer-quantity-label,.tribe-tickets__commerce-checkout-cart-footer-total-label,.tribe-tickets__commerce-checkout-cart-item-details-toggle,.tribe-tickets__commerce-checkout-cart-item-details-button--more{color:var(--ip-muted)!important}
.tribe-tickets__commerce-checkout-header{margin-top:40px}
.tribe-events-notices{background:rgba(255,194,61,.1)!important;border:1px solid rgba(255,194,61,.3)!important;color:var(--ip-gold)!important;border-radius:14px}
/* Island Pulse components */
.ip-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:22px}
.ip-ev{display:flex;flex-direction:column;background:var(--ip-card);border:1px solid var(--ip-line);border-radius:22px;overflow:hidden;text-decoration:none!important;color:var(--ip-text)!important;transition:transform .25s,border-color .25s,box-shadow .25s}
.ip-ev:hover{transform:translateY(-6px);border-color:rgba(219,79,61,.5);box-shadow:0 24px 50px rgba(0,0,0,.5)}
.ip-ev-img{position:relative;height:0;padding-top:125%;background:#222 center/cover no-repeat}
.pw-wrap{width:100%}
.hfg_footer .builder-item--footer_copyright,.hfg_footer .component-wrap{min-width:max-content}
.hfg_footer .footer-bottom-inner p,.footer-copyright{white-space:nowrap}
.ip-ev-date{position:absolute;left:14px;top:14px;background:#fff;color:#000;border-radius:14px;padding:8px 12px;text-align:center;line-height:1;font-family:Poppins,sans-serif;box-shadow:0 10px 24px rgba(0,0,0,.35)}
.ip-ev-date b{display:block;font-size:1.6rem;font-weight:800}.ip-ev-date span{font-size:.72rem;font-weight:700;letter-spacing:.08em;color:var(--ip-red)}
.ip-ev-vibe{position:absolute;right:14px;top:14px;background:rgba(0,0,0,.6);backdrop-filter:blur(6px);color:var(--ip-gold);border:1px solid rgba(255,194,61,.35);border-radius:999px;padding:.3em .8em;font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.05em}
.ip-ev-body{padding:18px 20px 20px;display:flex;flex-direction:column;gap:6px;flex:1}
.ip-ev-body h3{margin:0;font-size:1.3rem;color:#fff}
.ip-ev-meta{color:var(--ip-muted);font-size:.9rem;display:flex;gap:6px;align-items:center}
.ip-ev-foot{display:flex;justify-content:space-between;align-items:center;margin-top:auto;padding-top:12px;border-top:1px solid var(--ip-line)}
.ip-ev-price{font-weight:700;color:#fff}.ip-ev-price small{display:block;font-weight:500;color:var(--ip-muted);font-size:.75rem}
.ip-ev-cta{background:var(--ip-red-d);color:#fff;border-radius:999px;padding:.55em 1.1em;font-weight:600;font-size:.88rem}
.ip-ev-left{font-size:.78rem;color:var(--ip-green);font-weight:600}
.ip-count{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;max-width:420px}
.ip-count div{background:rgba(255,255,255,.06);border:1px solid var(--ip-line);border-radius:16px;padding:12px 6px;text-align:center}
.ip-count b{display:block;font-family:Poppins,sans-serif;font-size:1.9rem;font-weight:800;color:#fff;line-height:1}
.ip-count span{font-size:.7rem;color:var(--ip-muted);text-transform:uppercase;letter-spacing:.08em}
.ip-hero-poster{position:relative;max-width:420px;margin-left:auto}
.ip-hero-poster img{width:100%;border-radius:26px;box-shadow:0 40px 80px rgba(0,0,0,.6);display:block}
.ip-hero-poster .ip-tag{position:absolute;left:-28px;bottom:36px;background:#fff;color:#000;border-radius:18px;padding:12px 16px;box-shadow:0 20px 40px rgba(0,0,0,.45);font-weight:700;font-size:.9rem;animation:ipfloat 5s ease-in-out infinite}
.ip-hero-poster .ip-tag small{display:block;font-weight:500;color:#666;font-size:.78rem}
.ip-hero-poster .ip-tag{bottom:auto;top:44%}
.ip-hero-poster .ip-tag2{left:auto;right:-22px;top:auto;bottom:-18px;animation-delay:-2.5s}
@keyframes ipfloat{50%{transform:translateY(-8px)}}
.ip-next{background:var(--ip-card);border:1px solid var(--ip-line);border-radius:22px;padding:22px}
.ip-next h3{margin:.2em 0 .1em;font-size:1.5rem}
.ip-finder{background:var(--ip-card);border:1px solid var(--ip-line);border-radius:24px;padding:26px}
.ip-chips{display:flex;flex-wrap:wrap;gap:8px;margin:8px 0 18px}
.ip-chip{background:#0B0B0C;border:1px solid rgba(255,255,255,.16);color:#fff;border-radius:999px;padding:.5em 1em;font-weight:600;font-size:.9rem;cursor:pointer;transition:all .15s;box-shadow:none!important}
.ip-chip:hover{border-color:var(--ip-gold)}
.ip-chip.on{background:var(--ip-red-d);border-color:var(--ip-red-d)}
.ip-finder h4{margin:0;font-size:.82rem;text-transform:uppercase;letter-spacing:.08em;color:var(--ip-gold);font-family:Inter,sans-serif}
.ip-empty{grid-column:1/-1;text-align:center;color:var(--ip-muted);padding:30px;border:1px dashed var(--ip-line);border-radius:18px}
.ip-form{background:var(--ip-card);border:1px solid var(--ip-line);border-radius:24px;padding:28px;display:grid;grid-template-columns:1fr 1fr;gap:14px 16px}
.ip-form label{display:flex;flex-direction:column;gap:6px;font-weight:600;font-size:.9rem;color:#fff}
.ip-form .full{grid-column:1/-1}
.ip-form .ip-hp{position:absolute;left:-9999px}
.ip-ok{background:rgba(91,191,74,.12);border:1px solid rgba(91,191,74,.4);color:#BDF2B1;border-radius:16px;padding:16px 20px;margin-bottom:18px}
.ip-err{background:rgba(219,79,61,.12);border:1px solid rgba(219,79,61,.4);color:#FFC1B8;border-radius:16px;padding:16px 20px;margin-bottom:18px}
.ip-photo{margin:0;border-radius:24px;overflow:hidden;border:1px solid var(--ip-line)}.ip-photo img{display:block;width:100%}
/* WooCommerce / account */
.woocommerce,.woocommerce-account .woocommerce{color:var(--ip-text)}
.woocommerce table.shop_table,.woocommerce-MyAccount-navigation{background:var(--ip-card);border-color:var(--ip-line)!important;border-radius:16px;color:var(--ip-text)}
.woocommerce table.shop_table th,.woocommerce table.shop_table td{border-color:var(--ip-line)!important;color:var(--ip-text)}
.woocommerce-MyAccount-navigation a{color:#fff!important}
@media (max-width:900px){.pw-wrap [style*="grid-template-columns:1"],.pw-wrap [style*="grid-template-columns:."],#request{grid-template-columns:1fr!important}.ip-grid{grid-template-columns:repeat(auto-fill,minmax(240px,1fr))}}
@media (max-width:781px){.pw-hero .wp-block-columns{gap:36px!important}.ip-ev-img{padding-top:100%}.ip-hero-poster{margin:0 auto}.ip-hero-poster .ip-tag{left:8px}.ip-hero-poster .ip-tag2{right:8px}.ip-form{grid-template-columns:1fr}.ip-count b{font-size:1.5rem}}
CSS;
}
