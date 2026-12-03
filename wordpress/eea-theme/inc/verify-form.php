<?php
/** The verification-code form. A plain GET form, so it works without JavaScript; verify.php redirects to /verify/{code}. */
defined( 'ABSPATH' ) || exit;
function eea_verify_form( string $initial = '' ): void {
	$v = eea_t()['verify'];
	?>
	<form method="get" action="<?php echo esc_url( eea_href( '/verify' ) ); ?>" class="flex max-w-lg flex-wrap items-end gap-3">
		<label class="min-w-60 flex-1">
			<span class="block text-sm font-semibold text-navy-900"><?php eea_e( $v['code'] ); ?></span>
			<input name="code" value="<?php echo esc_attr( $initial ); ?>" placeholder="<?php echo esc_attr( $v['placeholder'] ); ?>" dir="ltr" autocomplete="off" required pattern="[A-Za-z0-9\- ]{10,13}" class="mt-1.5 h-12 w-full rounded-xl border border-line bg-white px-4 font-mono text-[15px] tracking-wider uppercase outline-none placeholder:normal-case placeholder:tracking-normal focus:border-navy-600">
			<span class="mt-1.5 block text-xs text-muted"><?php eea_e( $v['hint'] ); ?></span>
		</label>
		<button class="<?php echo esc_attr( eea_button_class( 'primary', 'lg' ) ); ?>"><?php eea_e( $v['check'] ); ?></button>
	</form>
	<?php
}
