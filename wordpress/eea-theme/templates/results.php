<?php
/** Results: look up one result by roll number and date of birth; how results are decided. */
defined( 'ABSPATH' ) || exit;
$t     = eea_t();
$p     = $t['results'];
$l     = $p['lookup'];
$icons = array( 'circle-check', 'list-ordered', 'scale', 'shield-check' );
$r     = eea_form_state( 'result-lookup' )['data'];
get_header();
eea_page_hero( $p['eyebrow'], $p['title'], $p['intro'] );
?>
<section class="py-16">
	<div class="container-page space-y-14">
		<div class="grid gap-8 lg:grid-cols-2">
			<form method="post" id="form" class="space-y-4 rounded-[var(--radius-card)] bg-white p-6 ring-1 ring-line">
				<h2 class="text-xl font-bold"><?php eea_e( $l['title'] ); ?></h2>
				<?php eea_form_fields( 'result-lookup' ); eea_form_message( 'result-lookup' ); ?>
				<?php eea_field( 'result-lookup', 'roll', $l['roll'], array( 'dir' => 'ltr', 'placeholder' => 'MMO-27-100245', 'required' => true, 'autocomplete' => 'off' ) ); ?>
				<?php eea_field( 'result-lookup', 'dob', $l['dob'], array( 'type' => 'date', 'required' => true, 'value' => '' ) ); ?>
				<?php eea_submit( $l['submit'], $l['searching'], 'primary', 'sm:w-auto' ); ?>
			</form>
			<?php if ( $r ) : ?>
				<div class="rounded-[var(--radius-card)] bg-navy-50 p-6 ring-1 ring-navy-100" role="status">
					<p class="text-sm font-semibold text-brand-blue"><?php eea_e( $r['competition'] . ' · ' . $r['grade'] ); ?></p>
					<p class="mt-1 text-2xl font-bold text-navy-900"><?php eea_e( $r['name'] ); ?></p>
					<?php if ( $r['absent'] ) : ?>
						<p class="mt-3 text-muted"><?php eea_e( $l['absent'] ); ?></p>
					<?php else : ?>
						<dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
							<div><dt class="text-muted"><?php eea_e( $l['score'] ); ?></dt><dd class="text-lg font-bold"><?php eea_e( "{$r['score']} ({$r['percent']})" ); ?></dd></div>
							<div><dt class="text-muted"><?php eea_e( $l['rank'] ); ?></dt><dd class="text-lg font-bold"><?php eea_e( $r['rank'] ); ?></dd></div>
							<?php if ( $r['award'] ) : ?><div class="col-span-2"><dt class="text-muted"><?php eea_e( $l['award'] ); ?></dt><dd class="text-lg font-bold text-gold-700"><?php eea_e( $r['award'] ); ?></dd></div><?php endif; ?>
						</dl>
					<?php endif; ?>
					<p class="mt-4 text-xs text-muted"><?php eea_e( $l['portals'] ); ?></p>
				</div>
			<?php endif; ?>
		</div>
		<div>
			<?php eea_section_heading( $p['howTitle'], '', $p['howEyebrow'] ); ?>
			<div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
				<?php foreach ( $p['steps'] as $i => $s ) : ?>
					<div class="rounded-[var(--radius-card)] border border-line p-6">
						<?php echo eea_icon( $icons[ $i ] ?? 'circle-check', 'size-7 text-brand-blue' ); // phpcs:ignore ?>
						<h3 class="mt-4 font-semibold"><?php eea_e( $s['title'] ); ?></h3>
						<p class="mt-2 text-sm leading-relaxed text-muted"><?php eea_e( $s['text'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="flex flex-wrap items-center gap-4 rounded-[var(--radius-card)] bg-surface p-6">
			<p class="flex-1 text-muted"><?php eea_e( $p['haveCertificate'] ); ?></p>
			<a href="<?php echo esc_url( eea_href( '/verify' ) ); ?>" class="<?php echo esc_attr( eea_button_class( 'outline' ) ); ?>"><?php eea_e( $p['verify'] ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
