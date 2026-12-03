<?php
/** School sign-up and approval. A school's coordinator is a WordPress user linked by user meta. */

defined( 'ABSPATH' ) || exit;

function eea_get_school( string $id ): ?array {
	global $wpdb;
	return $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . eea_table( 'schools' ) . ' WHERE id = %s', $id ), ARRAY_A ) ?: null;
}

/** Users that belong to a school (its coordinators). */
function eea_school_user_ids( string $school_id ): array {
	return get_users(
		array(
			'meta_key'   => 'eea_school_id',
			'meta_value' => $school_id,
			'fields'     => 'ID',
		)
	);
}

/** "Lahore" → "LAH". */
function eea_city_code( string $city ): string {
	$letters = strtoupper( substr( preg_replace( '/[^a-z]/i', '', $city ), 0, 3 ) );
	return str_pad( $letters ?: 'PAK', 3, 'X' );
}

/**
 * Approve, reject, suspend or reinstate. Returns [ 'ok' => message ] or [ 'error' => message ].
 * Approval issues a permanent school ID (EEA-LAH-00101) and lets the coordinator sign in.
 */
function eea_review_school( string $id, string $decision ): array {
	global $wpdb;
	if ( ! current_user_can( 'eea_schools_approve' ) ) {
		return array( 'error' => "You're not allowed to do that." );
	}
	$school = eea_get_school( $id );
	if ( ! $school ) {
		return array( 'error' => 'School not found.' );
	}
	$users = eea_school_user_ids( $id );

	if ( in_array( $decision, array( 'approve', 'reinstate' ), true ) ) {
		if ( 'approve' === $decision && 'pending' !== $school['status'] ) {
			return array( 'error' => 'Only pending schools can be approved.' );
		}
		$code = $school['code'];
		if ( ! $code ) {
			$n    = eea_next_sequence( 'school_code', 101 );
			$code = 'EEA-' . eea_city_code( $school['city'] ) . '-' . str_pad( (string) $n, 5, '0', STR_PAD_LEFT );
		}
		$wpdb->update(
			eea_table( 'schools' ),
			array(
				'status'      => 'approved',
				'code'        => $code,
				'approved_at' => $school['approved_at'] ?: eea_now(),
				'approved_by' => $school['approved_by'] ?: get_current_user_id(),
				'updated_at'  => eea_now(),
			),
			array( 'id' => $id )
		);
		foreach ( $users as $u ) {
			update_user_meta( $u, 'eea_status', 'active' );
		}
		eea_audit( 'approve' === $decision ? 'school.approved' : 'school.reinstated', 'school', $id, array( 'status' => $school['status'] ), array( 'status' => 'approved', 'code' => $code ) );
		return array( 'ok' => 'approve' === $decision ? "Approved. School ID $code. The coordinator can now sign in." : 'School reinstated.' );
	}

	if ( ! in_array( $decision, array( 'reject', 'suspend' ), true ) ) {
		return array( 'error' => 'Unknown action.' );
	}
	$status = 'reject' === $decision ? 'rejected' : 'suspended';
	$wpdb->update( eea_table( 'schools' ), array( 'status' => $status, 'updated_at' => eea_now() ), array( 'id' => $id ) );
	foreach ( $users as $u ) {
		update_user_meta( $u, 'eea_status', 'disabled' );
		WP_Session_Tokens::get_instance( $u )->destroy_all();
	}
	eea_audit( "school.$status", 'school', $id, array( 'status' => $school['status'] ), array( 'status' => $status ) );
	return array( 'ok' => 'rejected' === $status ? 'Registration rejected. The coordinator account is disabled.' : 'School suspended and its users signed out.' );
}
