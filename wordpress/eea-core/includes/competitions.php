<?php
/** Competitions as the public website sees them. Missing details are null ("to be announced"). */

defined( 'ABSPATH' ) || exit;

function eea_competition_from_row( array $r ): array {
	return array(
		'id'                  => $r['id'],
		'slug'                => $r['slug'],
		'name'                => $r['name'],
		'code'                => $r['code'],
		'kind'                => $r['kind'],
		'accent'              => in_array( $r['accent'], array( 'gold', 'blue', 'magenta', 'navy' ), true ) ? $r['accent'] : 'blue',
		'icon'                => $r['icon'],
		'summary'             => $r['summary'],
		'grade_from'          => null === $r['grade_from'] ? null : (int) $r['grade_from'],
		'grade_to'            => null === $r['grade_to'] ? null : (int) $r['grade_to'],
		'modes'               => array_values( array_filter( explode( ',', (string) $r['modes'] ) ) ),
		'levels'              => (int) $r['levels'],
		'duration_minutes'    => null === $r['duration_minutes'] ? null : (int) $r['duration_minutes'],
		'fee_pkr'             => null === $r['fee_pkr'] ? null : (int) $r['fee_pkr'],
		'registration_closes' => $r['registration_closes'],
		'exam_date'           => $r['exam_date'],
		'status'              => $r['status'],
		'sort_order'          => (int) $r['sort_order'],
		'content'             => json_decode( (string) $r['content'], true ) ?: array(),
	);
}

function eea_published_competitions(): array {
	global $wpdb;
	$cached = wp_cache_get( 'published', 'eea_competitions' );
	if ( false !== $cached ) {
		return $cached;
	}
	$rows = $wpdb->get_results( 'SELECT * FROM ' . eea_table( 'competitions' ) . " WHERE status = 'published' ORDER BY sort_order, name", ARRAY_A );
	$list = array_map( 'eea_competition_from_row', $rows );
	wp_cache_set( 'published', $list, 'eea_competitions', HOUR_IN_SECONDS );
	return $list;
}

function eea_published_competition( string $slug ): ?array {
	foreach ( eea_published_competitions() as $c ) {
		if ( $c['slug'] === $slug ) {
			return $c;
		}
	}
	return null;
}

function eea_get_competition( string $id ): ?array {
	global $wpdb;
	$row = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . eea_table( 'competitions' ) . ' WHERE id = %s', $id ), ARRAY_A );
	return $row ? eea_competition_from_row( $row ) : null;
}

/** All details needed before schools can register. */
function eea_registration_ready( array $c ): bool {
	return null !== $c['grade_from'] && null !== $c['grade_to'] && null !== $c['fee_pkr'] && $c['exam_date'] && $c['registration_closes'] && $c['modes'];
}

/** Published, complete and not yet closed. */
function eea_registration_open( array $c ): bool {
	return eea_registration_ready( $c ) && $c['registration_closes'] >= eea_today();
}

function eea_competitions_changed(): void {
	wp_cache_delete( 'published', 'eea_competitions' );
}

/** Name and summary in the visitor's language, falling back to what staff entered. */
function eea_competition_text( array $c ): array {
	$tr = eea_t()['competitionNames'][ $c['slug'] ] ?? null;
	return array(
		'name'    => $tr['name'] ?? $c['name'],
		'summary' => $tr['summary'] ?? $c['summary'],
	);
}

function eea_modes_text( array $modes ): string {
	$t = eea_t();
	return implode( ' ' . $t['common']['or'] . ' ', array_map( fn( $m ) => 'online' === $m ? $t['common']['online'] : $t['common']['paper'], $modes ) );
}

function eea_accent_styles( string $accent ): array {
	$map = array(
		'gold'    => array( 'soft' => 'bg-gold-50', 'text' => 'text-gold-700', 'ring' => 'ring-gold/30', 'solid' => 'bg-gold' ),
		'blue'    => array( 'soft' => 'bg-brand-blue-50', 'text' => 'text-brand-blue', 'ring' => 'ring-brand-blue/25', 'solid' => 'bg-brand-blue' ),
		'magenta' => array( 'soft' => 'bg-magenta-50', 'text' => 'text-magenta', 'ring' => 'ring-magenta/25', 'solid' => 'bg-magenta' ),
		'navy'    => array( 'soft' => 'bg-navy-50', 'text' => 'text-navy-600', 'ring' => 'ring-navy-600/25', 'solid' => 'bg-navy-600' ),
	);
	return $map[ $accent ] ?? $map['blue'];
}
