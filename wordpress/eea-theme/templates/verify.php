<?php
/** Certificate verification: type the code, or arrive from the QR code at /verify/{code}. */
defined( 'ABSPATH' ) || exit;
if ( isset( $_GET['code'] ) ) {
	$code = preg_replace( '/[^A-Z0-9]/', '', strtoupper( sanitize_text_field( wp_unslash( $_GET['code'] ) ) ) );
	if ( 10 === strlen( $code ) ) {
		wp_safe_redirect( eea_href( '/verify/' . $code ), 303 );
		exit;
	}
}
$t = eea_t();
get_header();
eea_page_hero( $t['verify']['eyebrow'], $t['verify']['title'], $t['verify']['intro'] );
?>
<section class="py-16">
	<div class="container-page grid gap-10 lg:grid-cols-[auto_1fr] lg:items-start">
		<div class="grid size-40 place-items-center rounded-[var(--radius-card)] bg-navy-50 text-navy-600"><?php echo eea_icon( 'qr-code', 'size-20 [stroke-width:1.4]' ); // phpcs:ignore ?></div>
		<?php eea_verify_form( isset( $code ) ? (string) $code : '' ); ?>
	</div>
</section>
<?php
get_footer();
