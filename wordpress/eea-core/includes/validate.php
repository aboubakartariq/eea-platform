<?php
/**
 * A tiny validator for form posts. Each rule returns an English message (translated when shown)
 * or null. Values are trimmed; nothing from the request is trusted.
 */

defined( 'ABSPATH' ) || exit;

final class EEA_Form {
	public array $values = array();
	public array $errors = array();

	public function __construct( array $source ) {
		foreach ( $source as $k => $v ) {
			$this->values[ $k ] = is_string( $v ) ? trim( wp_unslash( $v ) ) : $v;
		}
	}

	public function get( string $k ): string {
		$v = $this->values[ $k ] ?? '';
		return is_string( $v ) ? $v : '';
	}

	private function fail( string $k, string $msg ): void {
		if ( ! isset( $this->errors[ $k ] ) ) {
			$this->errors[ $k ] = $msg;
		}
	}

	public function text( string $k, int $min, int $max, string $msg ): self {
		$len = mb_strlen( $this->get( $k ) );
		if ( $len < $min || $len > $max ) {
			$this->fail( $k, $msg );
		}
		return $this;
	}

	public function optional_max( string $k, int $max ): self {
		if ( mb_strlen( $this->get( $k ) ) > $max ) {
			$this->fail( $k, 'Please check the highlighted fields.' );
		}
		return $this;
	}

	public function email( string $k, string $msg = 'Enter a valid email address.' ): self {
		$v = strtolower( $this->get( $k ) );
		$this->values[ $k ] = $v;
		if ( strlen( $v ) > 254 || ! is_email( $v ) ) {
			$this->fail( $k, $msg );
		}
		return $this;
	}

	public function regex( string $k, string $pattern, string $msg, bool $optional = false ): self {
		$v = $this->get( $k );
		if ( ( $optional && '' === $v ) ) {
			return $this;
		}
		if ( ! preg_match( $pattern, $v ) ) {
			$this->fail( $k, $msg );
		}
		return $this;
	}

	public function in( string $k, array $allowed, string $msg ): self {
		if ( ! in_array( $this->get( $k ), $allowed, true ) ) {
			$this->fail( $k, $msg );
		}
		return $this;
	}

	public function check( string $k, bool $ok, string $msg ): self {
		if ( ! $ok ) {
			$this->fail( $k, $msg );
		}
		return $this;
	}

	public function ok(): bool {
		return ! $this->errors;
	}
}

/** Returns a reason the password is not acceptable, or null. Same rules as the Next.js app. */
function eea_password_problem( string $password, string $email = '', int $min = 10 ): ?string {
	if ( mb_strlen( $password ) < $min ) {
		return "Use at least $min characters.";
	}
	if ( mb_strlen( $password ) > 128 ) {
		return 'Use at most 128 characters.';
	}
	$common = array( 'password', 'password1', 'password123', '1234567890', '12345678910', 'qwertyuiop', 'pakistan123', 'admin12345', 'iloveyou12', 'welcome123' );
	if ( in_array( strtolower( $password ), $common, true ) ) {
		return 'This password is too common.';
	}
	$local = strtolower( explode( '@', $email )[0] ?? '' );
	if ( strlen( $local ) >= 4 && str_contains( strtolower( $password ), $local ) ) {
		return "Don't include your email address.";
	}
	if ( ! preg_match( '/[a-zA-Z]/', $password ) || ! preg_match( '/[0-9\W_]/', $password ) ) {
		return 'Mix letters with numbers or symbols.';
	}
	return null;
}
