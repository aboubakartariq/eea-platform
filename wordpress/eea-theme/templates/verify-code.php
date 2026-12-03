<?php
/**
 * The page a certificate's QR code opens. The lookup is the `eea_find_certificate` filter, which the
 * certificates module (stage 4) provides; until then no certificate exists and every code is "not found".
 */
defined( 'ABSPATH' ) || exit;
$t    = eea_t();
$v    = $t['verify'];
$code = preg_replace( '/[^A-Z0-9]/', '', strtoupper( (string) get_query_var( 'eea_slug' ) ) );

$box = function ( string $tone, string $icon, string $title, string $body ) {
	$cls = array(
		'green' => 'bg-emerald-50 ring-emerald-200 text-emerald-700',
		'red'   => 'bg-red-50 ring-red-200 text-red-700',
		'amber' => 'bg-amber-50 ring-amber-200 text-amber-700',
	)[ $tone ];
	echo '<div role="status" class="max-w-2xl rounded-[var(--radius-card)] p-8 ring-1 ' . esc_attr( $cls ) . '"><div class="flex items-center gap-4">' . eea_icon( $icon, 'size-10' ) . '<h1 class="text-2xl font-bold text-navy-900">' . esc_html( $title ) . '</h1></div><div class="mt-3 text-ink">' . $body . '</div></div>'; // phpcs:ignore -- $body is escaped by the caller
};
get_header();
?>
<section class="py-16">
	<div class="container-page space-y-10">
		<?php
		if ( ! eea_rate_limit( 'verify:' . eea_client_ip(), 30, 5 * MINUTE_IN_SECONDS ) ) {
			$box( 'amber', 'shield-alert', $v['tooMany'], esc_html( $v['tooManyText'] ) );
		} else {
			$cert = 10 === strlen( $code ) ? apply_filters( 'eea_find_certificate', null, $code ) : null;
			if ( ! $cert ) {
				$box( 'red', 'shield-x', $v['notFound'], esc_html( $v['notFoundText'] ) );
			} elseif ( ! empty( $cert['revoked_at'] ) ) {
				$box( 'red', 'shield-x', $v['revoked'], esc_html( eea_fill( $v['revokedText'], array( 'serial' => $cert['serial'], 'name' => $cert['student_name'], 'date' => eea_date( substr( $cert['revoked_at'], 0, 10 ) ) ) ) ) );
			} else {
				$rows = array(
					$v['fields']['name']        => $cert['student_name'],
					$v['fields']['award']       => $t['awardNames'][ $cert['award_label'] ] ?? $cert['award_label'],
					$v['fields']['competition'] => $cert['competition'],
					$v['fields']['grade']       => eea_grade_label( (int) $cert['grade'] ),
					$v['fields']['school']      => $cert['school_name'] ?: $v['fields']['individual'],
					$v['fields']['serial']      => $cert['serial'],
					$v['fields']['issued']      => eea_date( substr( $cert['issued_at'], 0, 10 ) ),
				);
				$dl = '<dl class="mt-4 grid grid-cols-[auto_1fr] gap-x-6 gap-y-2 text-[15px]">';
				foreach ( $rows as $k => $val ) {
					$dl .= '<dt class="text-muted">' . esc_html( $k ) . '</dt><dd class="font-semibold text-ink">' . esc_html( (string) $val ) . '</dd>';
				}
				$box( 'green', 'badge-check', $v['genuine'], $dl . '</dl>' );
			}
		}
		?>
		<div>
			<p class="mb-3 text-sm text-muted"><?php eea_e( $v['another'] ); ?></p>
			<?php eea_verify_form(); ?>
		</div>
		<p class="text-sm text-muted"><a href="<?php echo esc_url( eea_href( '/verify' ) ); ?>" class="hover:underline"><?php eea_e( $v['about'] ); ?></a></p>
	</div>
</section>
<?php
get_footer();
