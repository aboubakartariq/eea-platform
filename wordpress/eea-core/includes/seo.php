<?php
/** Titles, descriptions, language tags, alternates and link previews for public pages. */

defined( 'ABSPATH' ) || exit;

/** Which dictionary entry under meta.* describes this page. */
function eea_page_meta(): array {
	$t    = eea_t();
	$page = (string) get_query_var( 'eea_page' );
	$map  = array( 'register-school' => 'schoolSignup', 'register-parent' => 'parentSignup' );
	$key  = $map[ $page ] ?? $page;
	if ( 'competition' === $page ) {
		$c = eea_published_competition( (string) get_query_var( 'eea_slug' ) );
		if ( $c ) {
			$text = eea_competition_text( $c );
			return array( 'title' => $text['name'], 'description' => $text['summary'] );
		}
	}
	if ( is_singular( 'post' ) ) {
		$post = get_queried_object();
		return array( 'title' => get_the_title( $post ), 'description' => wp_strip_all_tags( get_the_excerpt( $post ) ) );
	}
	if ( 'home' === $page ) {
		return array( 'title' => $t['meta']['siteTitle'], 'description' => $t['meta']['description'], 'full' => true );
	}
	$m = $t['meta'][ $key ] ?? null;
	return is_array( $m ) ? $m : array( 'title' => get_bloginfo( 'name' ), 'description' => $t['meta']['description'] );
}

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		if ( ! eea_is_public_request() ) {
			return $title;
		}
		$m = eea_page_meta();
		return ! empty( $m['full'] ) ? $m['title'] : $m['title'] . ' | EEA';
	}
);

add_filter(
	'language_attributes',
	function ( $out ) {
		$info = eea_locale_info();
		return 'lang="' . esc_attr( $info['code'] ) . '" dir="' . esc_attr( $info['dir'] ) . '"';
	}
);

add_action(
	'wp_head',
	function () {
		if ( ! eea_is_public_request() ) {
			echo '<meta name="robots" content="noindex,nofollow">' . "\n";
			return;
		}
		$m    = eea_page_meta();
		$path = eea_current_path();
		$info = eea_locale_info();
		echo '<meta name="description" content="' . esc_attr( $m['description'] ?? '' ) . '">' . "\n";
		echo '<link rel="canonical" href="' . esc_url( eea_href( $path ) ) . '">' . "\n";
		foreach ( eea_locale_codes() as $code ) {
			echo '<link rel="alternate" hreflang="' . esc_attr( $code ) . '" href="' . esc_url( eea_href( $path, $code ) ) . '">' . "\n";
		}
		echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( eea_href( $path, 'en' ) ) . '">' . "\n";
		$image = 'partners' === get_query_var( 'eea_page' )
			? get_template_directory_uri() . '/assets/og/partners-' . $info['code'] . '.png'
			: get_template_directory_uri() . '/assets/brand/eea-seal.svg';
		$og    = array(
			'og:type'        => 'website',
			'og:site_name'   => 'Educational Extracurricular Activities',
			'og:title'       => $m['title'] ?? '',
			'og:description' => $m['description'] ?? '',
			'og:url'         => eea_href( $path ),
			'og:locale'      => $info['og'],
			'og:image'       => $image,
		);
		foreach ( $og as $k => $v ) {
			echo '<meta property="' . esc_attr( $k ) . '" content="' . esc_attr( $v ) . '">' . "\n";
		}
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
		$noindex = '1' === eea_setting( 'preview_notice' ) || in_array( get_query_var( 'eea_page' ), array( 'verify-code', 'register-school', 'register-parent' ), true );
		if ( $noindex ) {
			echo '<meta name="robots" content="noindex,nofollow">' . "\n";
		}
		$org = array(
			'@context'      => 'https://schema.org',
			'@type'         => 'EducationalOrganization',
			'name'          => eea_setting( 'legal_name' ),
			'alternateName' => 'EEA',
			'url'           => home_url( '/' ),
			'logo'          => get_template_directory_uri() . '/assets/brand/eea-seal.svg',
		);
		echo '<script type="application/ld+json">' . wp_json_encode( $org ) . "</script>\n";
	},
	1
);

// The site sets its own robots tag while in preview.
remove_action( 'wp_head', 'wp_robots', 1 );
add_filter( 'wp_robots', '__return_empty_array' );
