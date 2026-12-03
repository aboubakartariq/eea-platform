<?php
defined( 'ABSPATH' ) || exit;
$n = eea_t()['notFound'];
get_header();
?>
<section class="py-24 sm:py-32">
	<div class="container-page max-w-2xl text-center">
		<p class="font-display text-7xl font-extrabold text-navy-100">404</p>
		<h1 class="mt-4 text-3xl font-bold"><?php eea_e( $n['title'] ); ?></h1>
		<p class="mt-3 text-muted"><?php eea_e( $n['text'] ); ?></p>
		<div class="mt-8 flex flex-wrap justify-center gap-3">
			<a href="<?php echo esc_url( eea_href( '/' ) ); ?>" class="<?php echo esc_attr( eea_button_class( 'primary', 'lg' ) ); ?>"><?php eea_e( $n['home'] ); ?></a>
			<a href="<?php echo esc_url( eea_href( '/competitions' ) ); ?>" class="<?php echo esc_attr( eea_button_class( 'outline', 'lg' ) ); ?>"><?php eea_e( $n['competitions'] ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
