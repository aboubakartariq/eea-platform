<?php
/** Small shared helpers: tables, time, client IP, rate limits, settings, grades. */

defined( 'ABSPATH' ) || exit;

/** Full table name, e.g. eea_table( 'schools' ) → wp_eea_schools. */
function eea_table( string $name ): string {
	global $wpdb;
	return $wpdb->prefix . 'eea_' . $name;
}

function eea_uuid(): string {
	return wp_generate_uuid4();
}

/** Current time in UTC, as stored in the database. */
function eea_now(): string {
	return gmdate( 'Y-m-d H:i:s' );
}

/** Today's date in Pakistan (the competitions' home time zone). */
function eea_today(): string {
	return ( new DateTime( 'now', new DateTimeZone( 'Asia/Karachi' ) ) )->format( 'Y-m-d' );
}

function eea_client_ip(): ?string {
	$ip = $_SERVER['REMOTE_ADDR'] ?? '';
	return filter_var( $ip, FILTER_VALIDATE_IP ) ? $ip : null;
}

/**
 * Allows at most $limit hits per $window seconds for $key. Returns false when over.
 * Uses transients, so it works on any host without extra services.
 */
function eea_rate_limit( string $key, int $limit, int $window ): bool {
	$name   = 'eea_rl_' . md5( $key );
	$bucket = get_transient( $name );
	$now    = time();
	if ( ! is_array( $bucket ) || $bucket['reset'] <= $now ) {
		$bucket = array( 'count' => 0, 'reset' => $now + $window );
	}
	$bucket['count']++;
	set_transient( $name, $bucket, max( 1, $bucket['reset'] - $now ) );
	return $bucket['count'] <= $limit;
}

/**
 * Site settings staff can change under EEA › Settings. Empty values are hidden on the
 * site rather than replaced with made-up details.
 */
function eea_setting( string $key ): string {
	$defaults = array(
		'legal_name'     => 'Educational Extracurricular Activities Pvt. Ltd.',
		'contact_email'  => '',
		'contact_phone'  => '',
		'whatsapp'       => '',
		'address'        => '',
		'preview_notice' => '1',
		'facebook'       => '',
		'instagram'      => '',
		'youtube'        => '',
		'linkedin'       => '',
	);
	$all = get_option( 'eea_settings', array() );
	return (string) ( $all[ $key ] ?? $defaults[ $key ] ?? '' );
}

/** "Grade 5", "KG", in the reader's language. */
function eea_grade_label( int $grade ): string {
	$t = eea_t();
	return 0 === $grade ? $t['grades']['kg'] : eea_fill( $t['grades']['grade'], array( 'n' => $grade ) );
}

function eea_grades_label( ?int $from, ?int $to ): string {
	$t = eea_t();
	if ( null === $from || null === $to ) {
		return $t['grades']['tba'];
	}
	if ( $from === $to ) {
		return eea_grade_label( $from );
	}
	return 0 === $from
		? eea_fill( $t['grades']['kgRange'], array( 'to' => $to ) )
		: eea_fill( $t['grades']['range'], array( 'from' => $from, 'to' => $to ) );
}

/** Dates are stored as Y-m-d and shown in the reader's language, in Pakistan time. */
function eea_date( ?string $ymd, string $style = 'long' ): string {
	if ( ! $ymd ) {
		return '';
	}
	$intl = eea_locale_info()['intl'];
	if ( class_exists( 'IntlDateFormatter' ) ) {
		$fmt = new IntlDateFormatter(
			$intl,
			IntlDateFormatter::NONE,
			IntlDateFormatter::NONE,
			'Asia/Karachi',
			IntlDateFormatter::GREGORIAN,
			'long' === $style ? 'd MMMM y' : 'd MMM'
		);
		$out = $fmt->format( new DateTime( $ymd . ' 00:00:00', new DateTimeZone( 'Asia/Karachi' ) ) );
		if ( false !== $out ) {
			return $out;
		}
	}
	return date_i18n( 'long' === $style ? 'j F Y' : 'j M', strtotime( $ymd ) );
}

function eea_pkr( int $amount ): string {
	return 'PKR ' . number_format( $amount );
}

/** Escapes and prints. */
function eea_e( ?string $s ): void {
	echo esc_html( (string) $s );
}

/** Inline SVG icon from the theme's icon set (Lucide, MIT licence). */
function eea_icon( string $name, string $class = 'size-5' ): string {
	static $cache = array();
	if ( ! isset( $cache[ $name ] ) ) {
		$file           = get_template_directory() . '/assets/icons/' . sanitize_file_name( $name ) . '.svg';
		$cache[ $name ] = file_exists( $file ) ? (string) file_get_contents( $file ) : '';
	}
	if ( '' === $cache[ $name ] ) {
		return '';
	}
	return preg_replace( '/<svg\b/', '<svg aria-hidden="true" focusable="false" class="' . esc_attr( $class ) . '"', $cache[ $name ], 1 );
}

/** Joins CSS class names, skipping empty ones. */
function eea_cn( ...$parts ): string {
	return trim( implode( ' ', array_filter( $parts ) ) );
}

function eea_button_class( string $variant = 'primary', string $size = 'md', string $extra = '' ): string {
	$variants = array(
		'primary' => 'bg-navy-600 text-white hover:bg-navy-700 shadow-sm shadow-navy-900/10',
		'gold'    => 'bg-gold text-navy-900 hover:bg-[#f9a540] shadow-sm shadow-gold-700/20',
		'outline' => 'border border-navy-200 text-navy-700 hover:border-navy-600 hover:bg-navy-50',
		'ghost'   => 'text-navy-700 hover:bg-navy-50',
		'white'   => 'bg-white text-navy-800 hover:bg-navy-50',
	);
	$sizes    = array(
		'sm' => 'h-9 px-4 text-sm',
		'md' => 'h-11 px-5 text-sm',
		'lg' => 'h-13 px-7 text-base',
	);
	return eea_cn( 'inline-flex items-center justify-center gap-2 rounded-full font-semibold transition-colors duration-200 whitespace-nowrap', $variants[ $variant ] ?? '', $sizes[ $size ] ?? '', $extra );
}

/** An SVG QR code for $text (vendor/qrcode, MIT). */
function eea_qr_svg( string $text, string $dark = '#1B1D63' ): string {
	require_once EEA_DIR . 'vendor/qrcode/qrcode.php';
	$qr = QRCode::getMinimumQRCode( $text, QR_ERROR_CORRECT_LEVEL_M );
	$n  = $qr->getModuleCount();
	$d  = '';
	for ( $r = 0; $r < $n; $r++ ) {
		for ( $c = 0; $c < $n; $c++ ) {
			if ( $qr->isDark( $r, $c ) ) {
				$d .= "M{$c} {$r}h1v1h-1z";
			}
		}
	}
	return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $n . ' ' . $n . '" shape-rendering="crispEdges" aria-hidden="true"><path fill="' . esc_attr( $dark ) . '" d="' . $d . '"/></svg>';
}
