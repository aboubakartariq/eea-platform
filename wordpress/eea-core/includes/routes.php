<?php
/**
 * Public addresses. Every public page exists in eight languages:
 *   /competitions, /fr/competitions, /ar/competitions …  (English has no prefix; /en/… redirects)
 * The theme renders each page from templates/{page}.php.
 */

defined( 'ABSPATH' ) || exit;

const EEA_PUBLIC_PAGES = array( 'competitions', 'olympiads', 'activities', 'schools', 'students', 'resources', 'results', 'verify', 'news', 'about', 'contact', 'partners', 'register', 'privacy', 'terms', 'refunds' );

function eea_register_routes(): void {
	add_rewrite_tag( '%eea_page%', '([a-z0-9-]+)' );
	add_rewrite_tag( '%eea_lang%', '([a-z]{2})' );
	add_rewrite_tag( '%eea_slug%', '([A-Za-z0-9-]+)' );
	add_rewrite_tag( '%eea_public%', '([01])' );

	$langs = implode( '|', array_diff( eea_locale_codes(), array( 'en' ) ) );
	$l     = "(?:($langs)/)?";
	$pages = implode( '|', EEA_PUBLIC_PAGES );
	$base  = 'index.php?eea_public=1&eea_lang=$matches[1]';

	add_rewrite_rule( "^($langs)/?$", 'index.php?eea_public=1&eea_lang=$matches[1]&eea_page=home', 'top' );
	add_rewrite_rule( "^{$l}register/(school|parent)/?$", $base . '&eea_page=register-$matches[2]', 'top' );
	add_rewrite_rule( "^{$l}competitions/([a-z0-9-]+)/?$", $base . '&eea_page=competition&eea_slug=$matches[2]', 'top' );
	add_rewrite_rule( "^{$l}verify/([A-Za-z0-9-]+)/?$", $base . '&eea_page=verify-code&eea_slug=$matches[2]', 'top' );
	add_rewrite_rule( "^{$l}news/page/([0-9]+)/?$", $base . '&eea_page=news&paged=$matches[2]', 'top' );
	add_rewrite_rule( "^($langs)/news/([^/]+)/?$", 'index.php?eea_public=1&eea_lang=$matches[1]&name=$matches[2]', 'top' );
	add_rewrite_rule( "^{$l}($pages)/?$", $base . '&eea_page=$matches[2]', 'top' );
	add_rewrite_rule( '^sitemap\.xml$', 'index.php?eea_page=sitemap', 'top' );
}
add_action( 'init', 'eea_register_routes' );

/** The front page and English news posts are public pages too. */
add_filter(
	'request',
	function ( array $vars ) {
		if ( is_admin() ) {
			return $vars;
		}
		if ( empty( $vars ) ) {
			return array( 'eea_public' => '1', 'eea_page' => 'home' );
		}
		if ( isset( $vars['name'] ) && ! isset( $vars['eea_page'] ) ) {
			$vars['eea_public'] = '1';
		}
		return $vars;
	}
);

/** /en/… goes to the plain English address and remembers English. */
add_action(
	'parse_request',
	function () {
		$path = (string) parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
		if ( preg_match( '#^/en(/.*)?$#', $path, $m ) ) {
			eea_set_locale_cookie( 'en' );
			$q = $_SERVER['QUERY_STRING'] ?? '';
			wp_safe_redirect( home_url( ( $m[1] ?? '' ) ?: '/' ) . ( $q ? "?$q" : '' ), 308 );
			exit;
		}
	},
	1
);

function eea_set_locale_cookie( string $code ): void {
	if ( ! headers_sent() ) {
		setcookie( EEA_LOCALE_COOKIE, $code, array( 'expires' => time() + YEAR_IN_SECONDS, 'path' => '/', 'samesite' => 'Lax', 'secure' => is_ssl() ) );
	}
}

/** First visit to an English address: send the visitor once to their browser's language. */
add_action(
	'template_redirect',
	function () {
		if ( ! eea_is_public_request() || get_query_var( 'eea_lang' ) || 'GET' !== ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) ) {
			return;
		}
		if ( isset( $_COOKIE[ EEA_LOCALE_COOKIE ] ) || 'sitemap' === get_query_var( 'eea_page' ) ) {
			return;
		}
		$pref = eea_locale_from_header();
		if ( 'en' !== $pref ) {
			$path = (string) parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
			$q    = $_SERVER['QUERY_STRING'] ?? '';
			wp_safe_redirect( eea_href( $path, $pref ) . ( $q ? "?$q" : '' ), 307 );
			exit;
		}
	},
	5
);

/** Picks the theme template for our pages; unknown pages and unpublished competitions are 404. */
add_filter(
	'template_include',
	function ( $template ) {
		$page = get_query_var( 'eea_page' );
		if ( 'sitemap' === $page ) {
			eea_render_sitemap();
			exit;
		}
		if ( ! $page ) {
			return $template;
		}
		if ( 'competition' === $page && ! eea_published_competition( (string) get_query_var( 'eea_slug' ) ) ) {
			$page = '404';
		}
		$found = locate_template( "templates/$page.php" );
		if ( ! $found || '404' === $page ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
			return get_404_template() ?: $template;
		}
		// Our own pages are not WordPress posts; stop WordPress treating them as a missing post.
		global $wp_query;
		$wp_query->is_404  = false;
		$wp_query->is_home = 'home' === $page;
		status_header( 200 );
		return $found;
	},
	99
);

/** Path of the current page without the language, e.g. "/competitions/english-olympiad". */
function eea_current_path(): string {
	$path = (string) parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH );
	$home = (string) parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( '/' !== $home && str_starts_with( $path, rtrim( $home, '/' ) ) ) {
		$path = substr( $path, strlen( rtrim( $home, '/' ) ) ) ?: '/';
	}
	return eea_strip_locale( $path );
}

function eea_render_sitemap(): void {
	header( 'Content-Type: application/xml; charset=utf-8' );
	$paths = array_merge( array( '/' ), array_map( fn( $p ) => "/$p", EEA_PUBLIC_PAGES ), array( '/register/school', '/register/parent' ) );
	foreach ( eea_published_competitions() as $c ) {
		$paths[] = '/competitions/' . $c['slug'];
	}
	foreach ( get_posts( array( 'numberposts' => 500, 'post_status' => 'publish', 'fields' => 'ids' ) ) as $id ) {
		$paths[] = '/news/' . get_post_field( 'post_name', $id );
	}
	echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
	echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
	foreach ( $paths as $p ) {
		foreach ( eea_locale_codes() as $code ) {
			echo '<url><loc>' . esc_url( eea_href( $p, $code ) ) . '</loc>';
			foreach ( eea_locale_codes() as $alt ) {
				echo '<xhtml:link rel="alternate" hreflang="' . esc_attr( $alt ) . '" href="' . esc_url( eea_href( $p, $alt ) ) . '"/>';
			}
			echo "</url>\n";
		}
	}
	echo '</urlset>';
}
add_filter( 'wp_sitemaps_enabled', '__return_false' );

/** Our addresses have no trailing slash; don't let WordPress add one. */
add_filter( 'redirect_canonical', fn( $redirect ) => get_query_var( 'eea_page' ) ? false : $redirect );
