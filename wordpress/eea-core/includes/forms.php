<?php
/**
 * Public forms: contact, partnership enquiry, school sign-up, parent sign-up.
 * Each form posts back to its own page with a nonce. On success the visitor is redirected
 * (so a refresh doesn't send twice); on error the page shows the messages and keeps the values.
 */

defined( 'ABSPATH' ) || exit;

/** The state of the form on this page: values, field errors, a general error, or sent. */
function eea_form_state( string $form ): array {
	global $eea_form_states;
	$state = $eea_form_states[ $form ] ?? array( 'values' => array(), 'errors' => array(), 'error' => '', 'data' => null );
	$state['sent'] = isset( $_GET['sent'] ) && $_GET['sent'] === $form;
	return $state;
}

/** Hidden fields every public form needs. */
function eea_form_fields( string $form ): void {
	echo '<input type="hidden" name="eea_form" value="' . esc_attr( $form ) . '">';
	wp_nonce_field( "eea_$form", '_eea_nonce' );
	// Honeypot: hidden from people, often filled by bots.
	echo '<div aria-hidden="true" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap"><label>Website <input name="company_url" tabindex="-1" autocomplete="off"></label></div>';
}

const EEA_SECRET_FIELDS = array( 'password', 'confirm', '_eea_nonce', '_wp_http_referer' );

add_action(
	'template_redirect',
	function () {
		if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['eea_form'] ) ) {
			return;
		}
		$form     = sanitize_key( wp_unslash( $_POST['eea_form'] ) );
		$handlers = apply_filters(
			'eea_form_handlers',
			array(
				'contact'         => 'eea_handle_contact',
				'partner'         => 'eea_handle_partner',
				'register-school' => 'eea_handle_school_signup',
				'register-parent' => 'eea_handle_parent_signup',
				'result-lookup'   => 'eea_handle_result_lookup',
			)
		);
		if ( ! isset( $handlers[ $form ] ) ) {
			return;
		}
		global $eea_form_states;
		$f = new EEA_Form( $_POST );
		if ( ! wp_verify_nonce( (string) ( $_POST['_eea_nonce'] ?? '' ), "eea_$form" ) ) {
			$result = array( 'error' => 'Your session expired. Please try again.' );
		} elseif ( '' !== $f->get( 'company_url' ) ) {
			$result = array( 'redirect' => add_query_arg( 'sent', $form, eea_href( eea_current_path() ) ) );
		} else {
			$result = call_user_func( $handlers[ $form ], $f );
		}
		if ( ! empty( $result['redirect'] ) ) {
			wp_safe_redirect( $result['redirect'], 303 );
			exit;
		}
		$values = array_diff_key( $f->values, array_flip( EEA_SECRET_FIELDS ) );
		$eea_form_states[ $form ] = array(
			'values' => $values,
			'errors' => $result['errors'] ?? $f->errors,
			'error'  => $result['error'] ?? '',
			'data'   => $result['data'] ?? null,
		);
	},
	20
);

function eea_sent_redirect( string $form ): array {
	return array( 'redirect' => add_query_arg( 'sent', $form, eea_href( eea_current_path() ) ) . '#form' );
}

function eea_handle_contact( EEA_Form $f ): array {
	$f->text( 'name', 2, 120, 'Enter your name.' )
		->email( 'email' )
		->regex( 'phone', '/^[+0-9 ()-]{0,32}$/', 'Use digits only.', true )
		->in( 'audience', array( 'parent', 'school', 'student', 'other' ), 'Choose who you are.' )
		->text( 'subject', 3, 160, 'Add a short subject.' )
		->text( 'message', 10, 4000, 'Tell us a little more (at least 10 characters).' );
	if ( ! $f->ok() ) {
		return array();
	}
	if ( ! eea_rate_limit( 'contact:' . eea_client_ip(), 5, HOUR_IN_SECONDS ) ) {
		return array( 'error' => "You've sent several messages recently. Please try again in an hour." );
	}
	$id = eea_save_enquiry( $f->get( 'name' ), $f->get( 'email' ), $f->get( 'phone' ), $f->get( 'audience' ), $f->get( 'subject' ), $f->get( 'message' ) );
	eea_audit( 'enquiry.received', 'enquiry', $id );
	return eea_sent_redirect( 'contact' );
}

function eea_save_enquiry( string $name, string $email, string $phone, string $audience, string $subject, string $message ): string {
	global $wpdb;
	$id = eea_uuid();
	$wpdb->insert(
		eea_table( 'enquiries' ),
		array(
			'id'         => $id,
			'name'       => $name,
			'email'      => $email,
			'phone'      => $phone ?: null,
			'audience'   => $audience,
			'subject'    => mb_substr( $subject, 0, 160 ),
			'message'    => $message,
			'ip'         => eea_client_ip(),
			'created_at' => eea_now(),
			'updated_at' => eea_now(),
		)
	);
	return $id;
}

function eea_handle_partner( EEA_Form $f ): array {
	$types = array(
		'country'       => 'Country representative',
		'schools'       => 'Schools abroad',
		'organisations' => 'Education organisation',
		'sponsors'      => 'Sponsorship',
		'other'         => 'Other',
	);
	$f->text( 'name', 2, 120, 'Enter your name.' )
		->text( 'organisation', 2, 160, "Enter your organisation's name." )
		->text( 'country', 2, 80, 'Enter your country.' )
		->in( 'type', array_keys( $types ), 'Choose a type of partnership.' )
		->email( 'email' )
		->regex( 'phone', '/^[+0-9 ()-]{0,32}$/', 'Enter a valid phone number.', true )
		->regex( 'website', '#^(https?://)?[a-z0-9-]+(\.[a-z0-9-]+)+(/\S*)?$#i', 'Enter a valid website address.', true )
		->optional_max( 'website', 200 )
		->text( 'message', 20, 4000, 'Tell us a little more (at least 20 characters).' );
	if ( ! $f->ok() ) {
		return array();
	}
	if ( ! eea_rate_limit( 'partner:' . eea_client_ip(), 5, HOUR_IN_SECONDS ) ) {
		return array( 'error' => "You've sent several messages recently. Please try again in an hour." );
	}
	$type    = $types[ $f->get( 'type' ) ];
	$message = implode(
		"\n",
		array_filter(
			array(
				'Organisation: ' . $f->get( 'organisation' ),
				'Country: ' . $f->get( 'country' ),
				'Interested in: ' . $type,
				$f->get( 'website' ) ? 'Website: ' . $f->get( 'website' ) : null,
				'Language of the page: ' . eea_locale(),
				'',
				$f->get( 'message' ),
			),
			fn( $x ) => null !== $x
		)
	);
	$id = eea_save_enquiry( $f->get( 'name' ), $f->get( 'email' ), $f->get( 'phone' ), 'partner', 'Partnership: ' . $type . ' · ' . $f->get( 'country' ), $message );
	eea_audit( 'enquiry.received', 'enquiry', $id, null, array( 'kind' => 'partnership', 'type' => $f->get( 'type' ), 'country' => $f->get( 'country' ) ) );
	return eea_sent_redirect( 'partner' );
}

function eea_normalise_phone( string $raw ): ?string {
	$digits = preg_replace( '/[^\d+]/', '', trim( $raw ) );
	if ( preg_match( '/^03\d{9}$/', $digits ) ) {
		return '+92' . substr( $digits, 1 );
	}
	if ( preg_match( '/^923\d{9}$/', $digits ) ) {
		return '+' . $digits;
	}
	if ( preg_match( '/^\+\d{8,15}$/', $digits ) ) {
		return $digits;
	}
	return null;
}

function eea_handle_school_signup( EEA_Form $f ): array {
	global $wpdb;
	$phone = '/^\+?[0-9 ()-]{7,20}$/';
	$f->text( 'schoolName', 3, 200, "Enter the school's name." )
		->text( 'principalName', 3, 120, "Enter the principal's name." )
		->email( 'officialEmail' )
		->regex( 'schoolPhone', $phone, 'Enter a valid phone number.' )
		->text( 'address', 5, 400, "Enter the school's address." )
		->text( 'city', 2, 80, 'Enter the city.' )
		->text( 'coordinatorName', 3, 120, "Enter the coordinator's name." )
		->email( 'coordinatorEmail' )
		->regex( 'coordinatorPhone', $phone, 'Enter a valid phone number.' )
		->check( 'consent', 'on' === $f->get( 'consent' ), 'Please confirm to continue.' );
	$password = (string) wp_unslash( $_POST['password'] ?? '' );
	$f->check( 'confirm', $password === (string) wp_unslash( $_POST['confirm'] ?? '' ), "The passwords don't match." );
	if ( ! $f->ok() ) {
		return array( 'error' => 'Please check the highlighted fields.' );
	}
	$problem = eea_password_problem( $password, $f->get( 'coordinatorEmail' ) );
	if ( $problem ) {
		return array( 'errors' => array( 'password' => $problem ) );
	}
	if ( ! eea_rate_limit( 'school-signup:' . eea_client_ip(), 5, HOUR_IN_SECONDS ) ) {
		return array( 'error' => 'Too many registrations from this connection. Please try again in an hour.' );
	}
	if ( email_exists( $f->get( 'coordinatorEmail' ) ) ) {
		return array( 'errors' => array( 'coordinatorEmail' => 'An account with this email already exists. Sign in instead, or use another email.' ) );
	}

	$school_id = eea_uuid();
	$wpdb->query( 'START TRANSACTION' );
	$ok = $wpdb->insert(
		eea_table( 'schools' ),
		array(
			'id'             => $school_id,
			'name'           => $f->get( 'schoolName' ),
			'principal_name' => $f->get( 'principalName' ),
			'official_email' => $f->get( 'officialEmail' ),
			'phone'          => $f->get( 'schoolPhone' ),
			'address'        => $f->get( 'address' ),
			'city'           => $f->get( 'city' ),
			'created_at'     => eea_now(),
			'updated_at'     => eea_now(),
		)
	);
	$user_id = $ok ? wp_insert_user(
		array(
			'user_login'   => $f->get( 'coordinatorEmail' ),
			'user_email'   => $f->get( 'coordinatorEmail' ),
			'user_pass'    => $password,
			'display_name' => $f->get( 'coordinatorName' ),
			'role'         => 'eea_school_coordinator',
		)
	) : new WP_Error( 'db', 'insert failed' );
	if ( is_wp_error( $user_id ) ) {
		$wpdb->query( 'ROLLBACK' );
		return array( 'error' => 'Registration is not available right now. Please contact EEA.' );
	}
	update_user_meta( $user_id, 'eea_school_id', $school_id );
	update_user_meta( $user_id, 'eea_status', 'pending' );
	update_user_meta( $user_id, 'eea_phone', $f->get( 'coordinatorPhone' ) );
	$wpdb->query( 'COMMIT' );
	eea_audit( 'school.registered', 'school', $school_id, null, array( 'name' => $f->get( 'schoolName' ), 'city' => $f->get( 'city' ), 'coordinator' => $f->get( 'coordinatorEmail' ) ) );
	return eea_sent_redirect( 'register-school' );
}

function eea_handle_parent_signup( EEA_Form $f ): array {
	$f->text( 'name', 3, 120, 'Enter your full name.' )
		->email( 'email' )
		->check( 'consent', 'on' === $f->get( 'consent' ), 'Please confirm to continue.' );
	$password = (string) wp_unslash( $_POST['password'] ?? '' );
	$f->check( 'confirm', $password === (string) wp_unslash( $_POST['confirm'] ?? '' ), "The passwords don't match." );
	$phone = eea_normalise_phone( $f->get( 'phone' ) );
	$f->check( 'phone', null !== $phone, 'Enter a valid mobile number, e.g. 0300 1234567.' );
	if ( ! $f->ok() ) {
		return array( 'error' => 'Please check the highlighted fields.' );
	}
	$problem = eea_password_problem( $password, $f->get( 'email' ) );
	if ( $problem ) {
		return array( 'errors' => array( 'password' => $problem ) );
	}
	if ( ! eea_rate_limit( 'parent-signup:' . eea_client_ip(), 5, HOUR_IN_SECONDS ) ) {
		return array( 'error' => 'Too many sign-ups from this connection. Please try again in an hour.' );
	}
	if ( email_exists( $f->get( 'email' ) ) ) {
		return array( 'errors' => array( 'email' => 'An account with this email already exists. Sign in instead.' ) );
	}
	$user_id = wp_insert_user(
		array(
			'user_login'   => $f->get( 'email' ),
			'user_email'   => $f->get( 'email' ),
			'user_pass'    => $password,
			'display_name' => $f->get( 'name' ),
			'role'         => 'eea_parent',
		)
	);
	if ( is_wp_error( $user_id ) ) {
		return array( 'error' => 'Sign-up is not available right now. Please contact EEA.' );
	}
	update_user_meta( $user_id, 'eea_phone', $phone );
	update_user_meta( $user_id, 'eea_status', 'active' );
	eea_audit( 'parent.registered', 'user', (string) $user_id, null, null, $user_id );
	wp_set_current_user( $user_id );
	wp_set_auth_cookie( $user_id, false, is_ssl() );
	return array( 'redirect' => home_url( '/parent/?welcome=1' ) );
}

/**
 * Public result lookup. Needs the roll number and the date of birth, so results can't be browsed.
 * The lookup itself is the `eea_find_result` filter, which the results module (stage 4) provides;
 * until then nothing is published, and the honest answer is "no published result".
 */
function eea_handle_result_lookup( EEA_Form $f ): array {
	$roll = strtoupper( mb_substr( $f->get( 'roll' ), 0, 24 ) );
	$dob  = $f->get( 'dob' );
	$f->values['roll'] = $roll;
	if ( ! preg_match( '/^[A-Z]{2,8}-\d{2}-\d{4,10}$/', $roll ) ) {
		return array( 'error' => 'Enter the roll number exactly as it is on the admit card, e.g. MMO-27-100245.' );
	}
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $dob ) ) {
		return array( 'error' => 'Enter the date of birth.' );
	}
	if ( ! eea_rate_limit( 'result-lookup:' . eea_client_ip(), 20, 10 * MINUTE_IN_SECONDS ) ) {
		return array( 'error' => 'Too many searches. Please wait a few minutes.' );
	}
	$result = apply_filters( 'eea_find_result', null, $roll, $dob );
	// Same message whether the roll number, the date of birth or the publication is the problem.
	if ( ! $result ) {
		return array( 'error' => 'No published result matches that roll number and date of birth. Results appear only after EEA publishes them.' );
	}
	return array( 'data' => $result );
}
