<?php
/** Append-only record of sign-ins, account changes and sensitive actions. */

defined( 'ABSPATH' ) || exit;

function eea_audit( string $action, ?string $entity_type = null, ?string $entity_id = null, ?array $before = null, ?array $after = null, ?int $actor = null ): void {
	global $wpdb;
	$wpdb->insert(
		eea_table( 'audit_log' ),
		array(
			'actor_user_id' => $actor ?? ( get_current_user_id() ?: null ),
			'action'        => $action,
			'entity_type'   => $entity_type,
			'entity_id'     => $entity_id,
			'before_data'   => $before ? wp_json_encode( $before ) : null,
			'after_data'    => $after ? wp_json_encode( $after ) : null,
			'ip'            => eea_client_ip(),
			'user_agent'    => substr( (string) ( $_SERVER['HTTP_USER_AGENT'] ?? '' ), 0, 400 ),
			'created_at'    => eea_now(),
		)
	);
}

add_action( 'wp_login', fn( $login, $user ) => eea_audit( 'auth.login', 'user', (string) $user->ID, null, null, $user->ID ), 10, 2 );
add_action( 'wp_login_failed', fn( $login ) => eea_audit( 'auth.login_failed', 'user', null, null, array( 'login' => substr( (string) $login, 0, 80 ) ) ) );
add_action( 'wp_logout', fn( $user_id ) => eea_audit( 'auth.logout', 'user', (string) $user_id, null, null, (int) $user_id ) );
