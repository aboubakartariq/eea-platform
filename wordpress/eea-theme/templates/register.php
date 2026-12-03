<?php
/** Choose how to register: as a school, or a parent entering their own child. */
defined( 'ABSPATH' ) || exit;
$t = eea_t();
$p = $t['register'];
$paths = array(
	array( 'school', 'school', $p['school'], '/register/school', 'gold' ),
	array( 'individual', 'user-round', $p['parent'], '/register/parent', 'primary' ),
);
get_header();
eea_page_hero( $p['eyebrow'], $p['title'], $p['intro'] );
?>
<section class="py-16">
	<div class="container-page space-y-6">
		<div class="grid gap-6 lg:grid-cols-2">
			<?php foreach ( $paths as $x ) : ?>
				<article id="<?php echo esc_attr( $x[0] ); ?>" class="scroll-mt-28 rounded-[1.75rem] border border-line p-8 sm:p-10">
					<span class="grid size-14 place-items-center rounded-2xl bg-navy-50 text-navy-600"><?php echo eea_icon( $x[1], 'size-7' ); // phpcs:ignore ?></span>
					<h2 class="mt-6 text-2xl font-bold"><?php eea_e( $x[2]['title'] ); ?></h2>
					<p class="mt-1 text-muted"><?php eea_e( $x[2]['who'] ); ?></p>
					<ul class="mt-6 space-y-3"><?php foreach ( $x[2]['points'] as $pt ) : ?><li class="flex gap-3"><?php echo eea_icon( 'circle-check', 'mt-0.5 size-5 shrink-0 text-brand-blue' ); // phpcs:ignore ?><?php eea_e( $pt ); ?></li><?php endforeach; ?></ul>
					<a href="<?php echo esc_url( eea_href( $x[3] ) ); ?>" class="<?php echo esc_attr( eea_button_class( $x[4], 'lg', 'mt-8' ) ); ?>"><?php eea_e( $x[2]['button'] ); ?></a>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="text-sm text-muted"><?php eea_e( $t['common']['feesInPkr'] . ' ' . $t['common']['portalsEnglish'] ); ?></p>
	</div>
</section>
<?php
get_footer();
