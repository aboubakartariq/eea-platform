<?php
/** For schools: benefits, the sign-up process, and FAQs. */
defined( 'ABSPATH' ) || exit;
$t = eea_t();
$p = $t['schools'];
$benefit_icons = array( 'file-spreadsheet', 'monitor-smartphone', 'receipt', 'clipboard-list', 'chart-line', 'badge-check' );
$partner_icons = array( 'school', 'headphones', 'badge-check' );
get_header();
$buttons = '<div class="flex flex-wrap gap-3"><a href="' . esc_url( eea_href( '/register/school' ) ) . '" class="' . esc_attr( eea_button_class( 'gold', 'lg' ) ) . '">' . esc_html( $p['register'] ) . '</a><a href="' . esc_url( eea_href( '/contact' ) ) . '" class="' . esc_attr( eea_button_class( 'outline', 'lg' ) ) . '">' . esc_html( $p['talk'] ) . '</a></div>';
eea_page_hero( $p['eyebrow'], $p['title'], $p['intro'], $buttons );
?>
<section class="py-20">
	<div class="container-page">
		<?php eea_section_heading( $p['benefitsTitle'], '', $p['benefitsEyebrow'] ); ?>
		<div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
			<?php foreach ( $p['benefits'] as $i => $b ) : ?>
				<div class="rounded-[var(--radius-card)] border border-line p-7">
					<?php echo eea_icon( $benefit_icons[ $i ] ?? 'badge-check', 'size-8 text-navy-600 [stroke-width:1.6]' ); // phpcs:ignore ?>
					<h3 class="mt-4 text-lg font-semibold"><?php eea_e( $b['title'] ); ?></h3>
					<p class="mt-2 leading-relaxed text-muted"><?php eea_e( $b['text'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<section class="border-y border-line bg-surface py-20">
	<div class="container-page grid gap-12 lg:grid-cols-[0.8fr_1.2fr]">
		<?php eea_section_heading( $p['processTitle'], $p['processIntro'], $p['processEyebrow'] ); ?>
		<ol class="relative space-y-8 border-s-2 border-navy-100 ps-8">
			<?php foreach ( $p['process'] as $i => $s ) : ?>
				<li class="relative">
					<span class="absolute -start-[3.05rem] grid size-9 place-items-center rounded-full bg-navy-600 font-display text-sm font-bold text-white ring-4 ring-surface"><?php echo (int) $i + 1; ?></span>
					<h3 class="text-lg font-semibold"><?php eea_e( $s['title'] ); ?></h3>
					<p class="mt-1 leading-relaxed text-muted"><?php eea_e( $s['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
<section class="py-20">
	<div class="container-page grid gap-12 lg:grid-cols-2">
		<div>
			<?php eea_section_heading( $p['partnerTitle'], $p['partnerIntro'], $p['partnerEyebrow'] ); ?>
			<ul class="mt-8 space-y-3">
				<?php foreach ( $p['partnerPoints'] as $i => $text ) : ?><li class="flex items-center gap-3 font-medium"><?php echo eea_icon( $partner_icons[ $i ] ?? 'badge-check', 'size-5 shrink-0 text-gold' ); // phpcs:ignore ?><?php eea_e( $text ); ?></li><?php endforeach; ?>
			</ul>
		</div>
		<?php eea_faq( $p['faqs'] ); ?>
	</div>
</section>
<?php
get_footer();
