<?php
/** For students: what taking part looks like, and entering on your own. */
defined( 'ABSPATH' ) || exit;
$t     = eea_t();
$p     = $t['students'];
$icons = array( 'book-open-check', 'id-card', 'timer', 'chart-no-axes-column', 'medal', 'folder-heart' );
get_header();
$buttons = '<div class="flex flex-wrap gap-3"><a href="' . esc_url( eea_href( '/competitions' ) ) . '" class="' . esc_attr( eea_button_class( 'gold', 'lg' ) ) . '">' . esc_html( $p['find'] ) . '</a><a href="' . esc_url( eea_href( '/resources' ) ) . '" class="' . esc_attr( eea_button_class( 'outline', 'lg' ) ) . '">' . esc_html( $p['resources'] ) . '</a></div>';
eea_page_hero( $p['eyebrow'], $p['title'], $p['intro'], $buttons );
?>
<section class="py-20">
	<div class="container-page">
		<?php eea_section_heading( $p['journeyTitle'], '', $p['journeyEyebrow'] ); ?>
		<div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
			<?php foreach ( $p['items'] as $i => $b ) : ?>
				<div class="rounded-[var(--radius-card)] border border-line p-7">
					<?php echo eea_icon( $icons[ $i ] ?? 'medal', 'size-8 text-magenta [stroke-width:1.6]' ); // phpcs:ignore ?>
					<h3 class="mt-4 text-lg font-semibold"><?php eea_e( $b['title'] ); ?></h3>
					<p class="mt-2 leading-relaxed text-muted"><?php eea_e( $b['text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<section class="pb-24">
	<div class="container-page">
		<div class="rounded-[2rem] bg-navy-50 p-8 sm:p-12">
			<h2 class="text-2xl font-bold sm:text-3xl"><?php eea_e( $p['soloTitle'] ); ?></h2>
			<p class="mt-3 max-w-2xl text-lg text-muted"><?php eea_e( $p['soloText'] ); ?></p>
			<a href="<?php echo esc_url( eea_href( '/register/parent' ) ); ?>" class="<?php echo esc_attr( eea_button_class( 'primary', 'lg', 'mt-6' ) ); ?>"><?php eea_e( $p['soloButton'] ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
