<?php
/** All competitions, with filters by type, mode and grade (filtering happens in the browser). */
defined( 'ABSPATH' ) || exit;
$t     = eea_t();
$l     = $t['competitions'];
$items = eea_published_competitions();
$chip  = function ( string $filter, string $value, string $label, bool $on ) {
	$cls = $on ? 'bg-navy-600 text-white ring-navy-600' : 'bg-white text-ink ring-line hover:ring-navy-200';
	echo '<button type="button" data-filter="' . esc_attr( $filter ) . '" data-value="' . esc_attr( $value ) . '" aria-pressed="' . ( $on ? 'true' : 'false' ) . '" class="h-10 rounded-full px-4 text-sm font-medium ring-1 transition-colors ' . esc_attr( $cls ) . '">' . esc_html( $label ) . '</button>';
};
get_header();
eea_page_hero( $l['eyebrow'], $l['title'], $l['intro'] );
?>
<section class="bg-surface py-14 sm:py-16">
	<div class="container-page" data-browser>
		<div class="flex flex-col gap-5 rounded-[var(--radius-card)] border border-line bg-white p-5 sm:p-6">
			<div class="flex flex-wrap items-center gap-2">
				<span class="me-2 w-20 text-sm font-semibold text-navy-900"><?php eea_e( $l['type'] ); ?></span>
				<?php $chip( 'kind', 'all', $l['all'], true ); $chip( 'kind', 'olympiad', $t['nav']['olympiads'], false ); $chip( 'kind', 'activity', $t['nav']['extracurricular'], false ); ?>
			</div>
			<div class="flex flex-wrap items-center gap-2">
				<span class="me-2 w-20 text-sm font-semibold text-navy-900"><?php eea_e( $l['mode'] ); ?></span>
				<?php $chip( 'mode', 'all', $l['any'], true ); $chip( 'mode', 'online', $t['common']['online'], false ); $chip( 'mode', 'paper', $t['common']['paper'], false ); ?>
			</div>
			<div class="flex flex-wrap items-center gap-2">
				<label for="grade" class="me-2 w-20 text-sm font-semibold text-navy-900"><?php eea_e( $l['grade'] ); ?></label>
				<select id="grade" data-grade class="h-10 rounded-full bg-white px-4 text-sm ring-1 ring-line focus:ring-navy-600">
					<option value="all"><?php eea_e( $t['grades']['all'] ); ?></option>
					<?php for ( $g = 1; $g <= 10; $g++ ) : ?><option value="<?php echo (int) $g; ?>"><?php eea_e( eea_grade_label( $g ) ); ?></option><?php endfor; ?>
				</select>
			</div>
		</div>
		<p class="mt-8 text-sm text-muted" aria-live="polite" data-count data-template="<?php echo esc_attr( $l['found'] ); ?>"><?php eea_e( eea_fill( $l['found'], array( 'n' => count( $items ) ) ) ); ?></p>
		<ul class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
			<?php foreach ( $items as $c ) : ?><li><?php eea_competition_card( $c ); ?></li><?php endforeach; ?>
		</ul>
		<div data-empty <?php echo $items ? 'hidden' : ''; ?> class="mt-6 rounded-[var(--radius-card)] border border-dashed border-line p-10 text-center text-muted"><?php eea_e( $l['none'] ); ?></div>
	</div>
</section>
<?php
get_footer();
