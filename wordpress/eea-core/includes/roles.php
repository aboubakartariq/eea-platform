<?php
/**
 * Staff and portal roles, as WordPress roles with EEA capabilities.
 * Mirrors the permission list of the Next.js app.
 */

defined( 'ABSPATH' ) || exit;

function eea_capabilities(): array {
	return array(
		'eea_dashboard_view'     => 'See the admin dashboard',
		'eea_competitions_view'  => 'View competitions',
		'eea_competitions_edit'  => 'Create and edit competitions, dates and fees',
		'eea_competitions_publish' => 'Publish and archive competitions',
		'eea_schools_view'       => 'View schools and campuses',
		'eea_schools_edit'       => 'Create and edit schools and campuses',
		'eea_schools_approve'    => 'Approve or reject school registrations',
		'eea_enquiries_view'     => 'Read contact form enquiries',
		'eea_audit_view'         => 'View the audit log',
	);
}

function eea_role_definitions(): array {
	$all = array_fill_keys( array_keys( eea_capabilities() ), true );
	return array(
		'eea_competition_manager' => array(
			'name' => 'Competition Manager',
			'caps' => array( 'eea_dashboard_view' => true, 'eea_competitions_view' => true, 'eea_competitions_edit' => true, 'eea_competitions_publish' => true, 'eea_schools_view' => true ),
		),
		'eea_operations'          => array(
			'name' => 'Operations',
			'caps' => array( 'eea_dashboard_view' => true, 'eea_competitions_view' => true, 'eea_schools_view' => true, 'eea_schools_edit' => true, 'eea_schools_approve' => true, 'eea_enquiries_view' => true ),
		),
		'eea_school_coordinator'  => array( 'name' => 'School Coordinator', 'caps' => array() ),
		'eea_parent'              => array( 'name' => 'Parent', 'caps' => array() ),
		'eea_student'             => array( 'name' => 'Student', 'caps' => array() ),
		'administrator'           => array( 'name' => null, 'caps' => $all ),
	);
}

function eea_install_roles(): void {
	foreach ( eea_role_definitions() as $key => $def ) {
		$role = get_role( $key );
		if ( ! $role && $def['name'] ) {
			// Staff roles can read wp-admin; portal roles cannot.
			$base = str_starts_with( $key, 'eea_school' ) || in_array( $key, array( 'eea_parent', 'eea_student' ), true ) ? array( 'read' => false ) : array( 'read' => true );
			$role = add_role( $key, $def['name'], $base );
		}
		if ( $role ) {
			foreach ( $def['caps'] as $cap => $grant ) {
				$role->add_cap( $cap, $grant );
			}
		}
	}
}

/** Portal accounts never see wp-admin or the admin bar. */
function eea_is_portal_user( ?WP_User $user = null ): bool {
	$user = $user ?? wp_get_current_user();
	return (bool) array_intersect( array( 'eea_school_coordinator', 'eea_parent', 'eea_student' ), (array) $user->roles );
}

// 'init', not 'admin_init': wp-admin refuses accounts without the "read" capability before admin_init runs.
add_action(
	'init',
	function () {
		if ( ! is_admin() || wp_doing_ajax() || ! is_user_logged_in() ) {
			return;
		}
		if ( eea_is_portal_user() ) {
			wp_safe_redirect( home_url( '/' ) );
			exit;
		}
	}
);
add_filter( 'show_admin_bar', fn( $show ) => eea_is_portal_user() ? false : $show );

/** Accounts waiting for approval, or switched off, cannot sign in. */
add_filter(
	'authenticate',
	function ( $user ) {
		if ( $user instanceof WP_User ) {
			$status = get_user_meta( $user->ID, 'eea_status', true );
			if ( 'pending' === $status ) {
				return new WP_Error( 'eea_pending', eea_tr( "Your school's registration is still being reviewed. You can sign in once EEA approves it." ) );
			}
			if ( 'disabled' === $status ) {
				return new WP_Error( 'eea_disabled', eea_tr( 'That email and password don\'t match. Check them and try again.' ) );
			}
		}
		return $user;
	},
	30
);
