<?php
/**
 * Eight languages. Public pages carry the language in the address ("/fr/competitions",
 * English has no prefix). Portal pages keep one address and use the saved choice.
 * Words come from data/i18n/*.json, exported from the same dictionaries as the Next.js app.
 */

defined( 'ABSPATH' ) || exit;

const EEA_LOCALE_COOKIE = 'eea_lang';

function eea_locales(): array {
	static $list = null;
	if ( null === $list ) {
		$list = json_decode( (string) file_get_contents( EEA_DIR . 'data/i18n/locales.json' ), true );
	}
	return $list;
}

function eea_locale_codes(): array {
	return array_column( eea_locales(), 'code' );
}

function eea_is_locale( ?string $code ): bool {
	return is_string( $code ) && in_array( $code, eea_locale_codes(), true );
}

/** The language of this request: from the address on public pages, else the saved choice. */
function eea_locale(): string {
	static $locale = null;
	if ( null !== $locale ) {
		return $locale;
	}
	$q = get_query_var( 'eea_lang' );
	if ( eea_is_locale( $q ) ) {
		return $locale = $q;
	}
	if ( eea_is_public_request() ) {
		return $locale = 'en';
	}
	$saved = $_COOKIE[ EEA_LOCALE_COOKIE ] ?? '';
	if ( eea_is_locale( $saved ) ) {
		return $locale = $saved;
	}
	return $locale = eea_locale_from_header();
}

/** Public pages are the ones routed with a language segment (portals and wp-admin are not). */
function eea_is_public_request(): bool {
	return (bool) get_query_var( 'eea_public' );
}

function eea_locale_from_header(): string {
	$header = strtolower( $_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '' );
	foreach ( explode( ',', $header ) as $part ) {
		$code = substr( trim( explode( ';', $part )[0] ), 0, 2 );
		if ( eea_is_locale( $code ) ) {
			return $code;
		}
	}
	return 'en';
}

function eea_locale_info( ?string $code = null ): array {
	$code = $code ?? eea_locale();
	foreach ( eea_locales() as $l ) {
		if ( $l['code'] === $code ) {
			return $l;
		}
	}
	return eea_locales()[0];
}

/** The public dictionary for the current (or given) language. */
function eea_t( ?string $code = null ): array {
	static $cache = array();
	$code = $code ?? eea_locale();
	if ( ! isset( $cache[ $code ] ) ) {
		$cache[ $code ] = json_decode( (string) file_get_contents( EEA_DIR . "data/i18n/public.$code.json" ), true );
	}
	return $cache[ $code ];
}

/** Fills {name} style placeholders. */
function eea_fill( string $s, array $vars ): string {
	return preg_replace_callback( '/\{(\w+)\}/', fn( $m ) => array_key_exists( $m[1], $vars ) ? (string) $vars[ $m[1] ] : $m[0], $s );
}

/** "/competitions" → "/fr/competitions" for the current language. */
function eea_href( string $path, ?string $locale = null ): string {
	$locale = $locale ?? eea_locale();
	if ( preg_match( '#^(https?:|mailto:|tel:|\#)#', $path ) ) {
		return $path;
	}
	$p = '/' . ltrim( $path, '/' );
	if ( 'en' !== $locale ) {
		$p = '/' === $p ? "/$locale" : "/$locale$p";
	}
	return home_url( $p );
}

/** Removes the language prefix from a path. */
function eea_strip_locale( string $path ): string {
	if ( preg_match( '#^/([a-z]{2})(?=/|$)#', $path, $m ) && eea_is_locale( $m[1] ) ) {
		return substr( $path, 3 ) ?: '/';
	}
	return $path;
}

/* ---------------------------------------------------------------- Portal and admin words
 * Portals and staff screens use the English text as the key: eea_tr( 'Sign in' ).
 * A missing translation shows the English.
 */

function eea_catalogue( string $part, string $code ): array {
	static $cache = array();
	if ( 'en' === $code ) {
		return array();
	}
	$key = "$part.$code";
	if ( ! isset( $cache[ $key ] ) ) {
		$file          = EEA_DIR . "data/i18n/$part.$code.json";
		$cache[ $key ] = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array();
	}
	return $cache[ $key ];
}

function eea_tr( string $s, array $vars = array() ): string {
	$code = eea_locale();
	$out  = eea_catalogue( 'admin', $code )[ $s ] ?? eea_catalogue( 'portal', $code )[ $s ] ?? $s;
	return $vars ? eea_fill( $out, $vars ) : $out;
}

/**
 * Translates a message that was built with numbers or names ("Row 4: …"), by matching
 * it against catalogue entries that have {placeholders}.
 */
function eea_msg( ?string $s, int $depth = 0 ): string {
	if ( null === $s || '' === $s ) {
		return '';
	}
	$code = eea_locale();
	$cats = array( eea_catalogue( 'admin', $code ), eea_catalogue( 'portal', $code ) );
	foreach ( $cats as $c ) {
		if ( isset( $c[ $s ] ) ) {
			return $c[ $s ];
		}
	}
	if ( $depth > 2 ) {
		return $s;
	}
	foreach ( $cats as $c ) {
		foreach ( $c as $key => $value ) {
			if ( false === strpos( $key, '{' ) ) {
				continue;
			}
			$names = array();
			$re    = preg_replace_callback(
				'/\\\\\{(\w+)\\\\\}/',
				function ( $m ) use ( &$names ) {
					$names[] = $m[1];
					return '(.+?)';
				},
				preg_quote( $key, '/' )
			);
			if ( preg_match( '/^' . $re . '$/su', $s, $mm ) ) {
				$vars = array();
				foreach ( $names as $i => $n ) {
					$vars[ $n ] = eea_msg( $mm[ $i + 1 ], $depth + 1 );
				}
				return eea_fill( $value, $vars );
			}
		}
	}
	if ( 0 === $depth ) {
		$parts = preg_split( '/(?<=[.!?])\s+(?=[A-Z0-9])/u', $s );
		if ( count( $parts ) > 1 ) {
			return implode( ' ', array_map( fn( $p ) => eea_msg( $p, 1 ), $parts ) );
		}
	}
	return $s;
}

/** Public-form messages: the public dictionary keeps its own small map of English → translation. */
function eea_public_msg( ?string $s ): string {
	if ( ! $s ) {
		return '';
	}
	return eea_t()['messages'][ $s ] ?? eea_msg( $s );
}

