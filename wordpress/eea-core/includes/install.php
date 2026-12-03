<?php
/** Database tables. Created on activation and upgraded when EEA_DB_VERSION changes. */

defined( 'ABSPATH' ) || exit;

function eea_install_tables(): void {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$c = $wpdb->get_charset_collate();

	dbDelta(
		'CREATE TABLE ' . eea_table( 'competitions' ) . " (
  id char(36) NOT NULL,
  slug varchar(80) NOT NULL,
  name varchar(120) NOT NULL,
  code varchar(8) NOT NULL,
  kind varchar(16) NOT NULL DEFAULT 'olympiad',
  accent varchar(12) NOT NULL DEFAULT 'blue',
  icon varchar(16) NOT NULL DEFAULT 'book',
  summary varchar(240) NOT NULL DEFAULT '',
  grade_from tinyint NULL,
  grade_to tinyint NULL,
  modes varchar(32) NOT NULL DEFAULT 'online,paper',
  levels tinyint NOT NULL DEFAULT 1,
  duration_minutes smallint NULL,
  fee_pkr int NULL,
  registration_closes date NULL,
  exam_date date NULL,
  status varchar(16) NOT NULL DEFAULT 'draft',
  sort_order smallint NOT NULL DEFAULT 0,
  content longtext NOT NULL,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY slug (slug),
  UNIQUE KEY code (code),
  KEY status (status)
) $c;"
	);

	dbDelta(
		'CREATE TABLE ' . eea_table( 'schools' ) . " (
  id char(36) NOT NULL,
  code varchar(24) NULL,
  name varchar(200) NOT NULL,
  principal_name varchar(120) NOT NULL,
  official_email varchar(254) NOT NULL,
  phone varchar(32) NOT NULL,
  address text NOT NULL,
  city varchar(80) NOT NULL,
  country char(2) NOT NULL DEFAULT 'PK',
  status varchar(16) NOT NULL DEFAULT 'pending',
  approved_at datetime NULL,
  approved_by bigint(20) unsigned NULL,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY code (code),
  KEY status (status),
  KEY city (city)
) $c;"
	);

	dbDelta(
		'CREATE TABLE ' . eea_table( 'enquiries' ) . " (
  id char(36) NOT NULL,
  name varchar(120) NOT NULL,
  email varchar(254) NOT NULL,
  phone varchar(32) NULL,
  audience varchar(20) NOT NULL,
  subject varchar(160) NOT NULL,
  message text NOT NULL,
  status varchar(16) NOT NULL DEFAULT 'new',
  ip varchar(45) NULL,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY status (status)
) $c;"
	);

	dbDelta(
		'CREATE TABLE ' . eea_table( 'audit_log' ) . " (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  actor_user_id bigint(20) unsigned NULL,
  action varchar(64) NOT NULL,
  entity_type varchar(40) NULL,
  entity_id varchar(64) NULL,
  before_data longtext NULL,
  after_data longtext NULL,
  ip varchar(45) NULL,
  user_agent varchar(400) NULL,
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  KEY action (action),
  KEY actor (actor_user_id),
  KEY created (created_at)
) $c;"
	);

	// Counters (school IDs etc.) that must never repeat.
	dbDelta(
		'CREATE TABLE ' . eea_table( 'sequences' ) . " (
  name varchar(40) NOT NULL,
  value bigint(20) unsigned NOT NULL,
  PRIMARY KEY  (name)
) $c;"
	);

	update_option( 'eea_db_version', EEA_DB_VERSION );
}

/** Next value of a named counter, safe when two requests arrive together. */
function eea_next_sequence( string $name, int $start ): int {
	global $wpdb;
	$t = eea_table( 'sequences' );
	$wpdb->query( $wpdb->prepare( "INSERT INTO $t (name, value) VALUES (%s, %d) ON DUPLICATE KEY UPDATE value = LAST_INSERT_ID(value + 1)", $name, $start ) );
	$id = (int) $wpdb->get_var( 'SELECT LAST_INSERT_ID()' );
	// On the first insert LAST_INSERT_ID() is 0 (no AUTO_INCREMENT), so the start value applies.
	return $id > 0 ? $id : $start;
}

/** EEA's four olympiads, inserted once. Later edits in the admin are never overwritten. */
function eea_seed_competitions(): void {
	global $wpdb;
	$seed = json_decode( (string) file_get_contents( EEA_DIR . 'data/competitions-seed.json' ), true );
	foreach ( $seed as $c ) {
		$exists = $wpdb->get_var( $wpdb->prepare( 'SELECT id FROM ' . eea_table( 'competitions' ) . ' WHERE slug = %s', $c['slug'] ) );
		if ( $exists ) {
			continue;
		}
		$wpdb->insert(
			eea_table( 'competitions' ),
			array(
				'id'         => eea_uuid(),
				'slug'       => $c['slug'],
				'name'       => $c['name'],
				'code'       => $c['code'],
				'kind'       => 'olympiad',
				'accent'     => $c['accent'],
				'icon'       => $c['icon'],
				'summary'    => $c['summary'],
				'status'     => 'published',
				'sort_order' => $c['sortOrder'],
				'content'    => wp_json_encode( $c['content'] ),
				'created_at' => eea_now(),
				'updated_at' => eea_now(),
			)
		);
	}
}
