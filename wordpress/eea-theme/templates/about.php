<?php
/** About EEA: mission, the seal, values. */
defined( 'ABSPATH' ) || exit;
$t     = eea_t();
$p     = $t['about'];
$icons = array( 'scale', 'lightbulb', 'shield-check', 'heart-handshake' );
get_header();
eea_page_hero( $p['eyebrow'], $p['title'], $t['meta']['description'] );
?>
<section class="py-20">
	<div class="container-page grid items-center gap-14 lg:grid-cols-[1fr_0.8fr]">
		<div>
			<?php eea_section_heading( $p['missionTitle'], '', $p['missionEyebrow'] ); ?>
			<div class="prose-eea mt-6 max-w-2xl"><?php foreach ( $p['mission'] as $m ) : ?><p><?php eea_e( $m ); ?></p><?php endforeach; ?></div>
		</div>
		<figure class="rounded-[2rem] bg-surface p-10 text-center">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/brand/eea-seal.svg' ); ?>" alt="<?php echo esc_attr( $p['sealAlt'] ); ?>" width="260" height="260" class="mx-auto">
			<figcaption class="mx-auto mt-6 max-w-sm text-sm leading-relaxed text-muted"><?php eea_e( $p['seal'] ); ?></figcaption>
		</figure>
	</div>
</section>
<section class="border-t border-line bg-surface py-20">
	<div class="container-page">
		<?php eea_section_heading( $p['valuesTitle'], '', $p['valuesEyebrow'], true ); ?>
		<div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
			<?php foreach ( $p['values'] as $i => $v ) : ?>
				<div class="rounded-[var(--radius-card)] bg-white p-7 ring-1 ring-line">
					<?php echo eea_icon( $icons[ $i ] ?? 'scale', 'size-8 text-navy-600 [stroke-width:1.6]' ); // phpcs:ignore ?>
					<h3 class="mt-4 text-lg font-semibold"><?php eea_e( $v['title'] ); ?></h3>
					<p class="mt-2 leading-relaxed text-muted"><?php eea_e( $v['text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="mt-12 text-center"><a href="<?php echo esc_url( eea_href( '/contact' ) ); ?>" class="<?php echo esc_attr( eea_button_class( 'primary', 'lg' ) ); ?>"><?php eea_e( $p['contact'] ); ?></a></div>
	</div>
</section>
<?php
get_footer();
