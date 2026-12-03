<?php
/** One competition: key facts, then overview, eligibility, dates, format, syllabus, rules, awards, results, FAQ. */
defined( 'ABSPATH' ) || exit;
$c     = eea_published_competition( (string) get_query_var( 'eea_slug' ) );
$k     = $c['content'];
$t     = eea_t();
$d     = $t['competition'];
$tba   = $t['common']['tba'];
$text  = eea_competition_text( $c );
$ready = eea_registration_ready( $c );
$grades = eea_grades_label( $c['grade_from'], $c['grade_to'] );
$facts = array(
	array( 'users', $d['facts']['grades'], null === $c['grade_from'] ? $tba : $grades ),
	array( 'monitor-smartphone', $d['facts']['mode'], $c['modes'] ? eea_modes_text( $c['modes'] ) : $tba ),
	array( 'clock', $d['facts']['duration'], $c['duration_minutes'] ? eea_fill( $d['facts']['minutes'], array( 'n' => $c['duration_minutes'] ) ) : $tba ),
	array( 'layers', $d['facts']['levels'], (string) $c['levels'] ),
	array( 'calendar-days', $d['facts']['examDate'], $c['exam_date'] ? eea_date( $c['exam_date'] ) : $tba ),
	array( 'wallet', $d['facts']['fee'], null !== $c['fee_pkr'] ? eea_pkr( $c['fee_pkr'] ) : $tba ),
);
$sections = array_filter(
	array(
		'overview'    => true,
		'eligibility' => true,
		'dates'       => true,
		'format'      => ! empty( $k['format'] ),
		'syllabus'    => true,
		'rules'       => ! empty( $k['rules'] ),
		'awards'      => true,
		'results'     => true,
		'faqs'        => ! empty( $k['faqs'] ),
	)
);
$check = eea_icon( 'circle-check', 'mt-0.5 size-5 shrink-0 text-brand-blue' );
get_header();
?>
<section class="relative overflow-hidden border-b border-line bg-surface">
	<div class="dot-grid absolute inset-0 opacity-60 [mask-image:linear-gradient(to_bottom,black,transparent)]" aria-hidden="true"></div>
	<div class="container-page relative py-14 sm:py-18">
		<nav aria-label="Breadcrumb" class="text-sm text-muted">
			<a href="<?php echo esc_url( eea_href( '/competitions' ) ); ?>" class="hover:text-navy-700"><?php eea_e( $d['breadcrumb'] ); ?></a>
			<span class="mx-2">/</span><span class="text-ink"><?php eea_e( $text['name'] ); ?></span>
		</nav>
		<div class="mt-6 flex flex-col gap-6 sm:flex-row sm:items-start">
			<?php echo eea_competition_icon( $c, 'size-16 rounded-3xl [&_svg]:size-8' ); // phpcs:ignore ?>
			<div class="flex-1">
				<?php echo eea_badge( 'olympiad' === $c['kind'] ? $t['common']['olympiad'] : $t['common']['extracurricular'], $c['accent'] ); // phpcs:ignore ?>
				<h1 class="mt-3 text-4xl font-bold sm:text-5xl"><?php eea_e( $text['name'] ); ?></h1>
				<p class="mt-4 max-w-2xl text-lg text-muted"><?php eea_e( $text['summary'] ); ?></p>
			</div>
			<div class="flex flex-col gap-2 sm:items-end">
				<a href="<?php echo esc_url( eea_href( '/register' ) ); ?>" class="<?php echo esc_attr( eea_button_class( 'gold', 'lg' ) ); ?>"><?php eea_e( $ready ? $d['register'] : $d['howToRegister'] ); ?></a>
				<p class="text-xs text-muted"><?php eea_e( $c['registration_closes'] ? eea_fill( $d['closes'], array( 'date' => eea_date( $c['registration_closes'] ) ) ) : $d['datesTba'] ); ?></p>
			</div>
		</div>
		<dl class="mt-10 grid grid-cols-2 gap-px overflow-hidden rounded-[var(--radius-card)] bg-line ring-1 ring-line sm:grid-cols-3 lg:grid-cols-6">
			<?php foreach ( $facts as $f ) : ?>
				<div class="bg-white p-5">
					<dt class="flex items-center gap-1.5 text-xs text-muted"><?php echo eea_icon( $f[0], 'size-4 text-brand-blue' ); // phpcs:ignore ?><?php eea_e( $f[1] ); ?></dt>
					<dd class="<?php echo esc_attr( 'mt-1 font-semibold ' . ( $f[2] === $tba ? 'text-muted' : 'text-navy-900' ) ); ?>"><?php eea_e( $f[2] ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

<div class="container-page grid gap-12 py-14 lg:grid-cols-[220px_1fr]">
	<aside class="hidden lg:block">
		<nav aria-label="<?php echo esc_attr( $d['onThisPage'] ); ?>" class="sticky top-28">
			<p class="eyebrow mb-3"><?php eea_e( $d['onThisPage'] ); ?></p>
			<ul class="space-y-1 border-s border-line">
				<?php foreach ( array_keys( $sections ) as $id ) : ?>
					<li><a href="#<?php echo esc_attr( $id ); ?>" class="-ms-px block border-s-2 border-transparent py-1.5 ps-4 text-sm text-muted hover:border-navy-600 hover:text-navy-800"><?php eea_e( $d['sections'][ $id ] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
	</aside>

	<div class="min-w-0 space-y-16 [&>section]:scroll-mt-28">
		<?php if ( 'en' !== eea_locale() ) : ?><p class="rounded-2xl bg-surface px-4 py-3 text-sm text-muted"><?php eea_e( $d['englishOnly'] ); ?></p><?php endif; ?>
		<section id="overview">
			<h2 class="text-2xl font-bold"><?php eea_e( $d['sections']['overview'] ); ?></h2>
			<p class="mt-4 text-lg leading-relaxed text-muted" <?php echo ! empty( $k['overview'] ) ? 'lang="en"' : ''; ?>><?php eea_e( $k['overview'] ?? $text['summary'] ); ?></p>
			<?php if ( ! empty( $k['objectives'] ) ) : ?>
				<h3 class="mt-8 text-lg font-semibold"><?php eea_e( $d['objectives'] ); ?></h3>
				<ul class="mt-4 grid gap-3 sm:grid-cols-2">
					<?php foreach ( $k['objectives'] as $o ) : ?><li class="flex gap-3 rounded-2xl bg-surface p-4"><?php echo eea_icon( 'circle-check', 'size-5 shrink-0 text-brand-blue' ); // phpcs:ignore ?><span><?php eea_e( $o ); ?></span></li><?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</section>

		<section id="eligibility">
			<h2 class="text-2xl font-bold"><?php eea_e( $d['sections']['eligibility'] ); ?></h2>
			<ul class="mt-4 space-y-2 text-muted">
				<li class="flex gap-3"><?php echo $check; // phpcs:ignore ?><?php eea_e( null !== $c['grade_from'] ? eea_fill( $d['eligibleGrades'], array( 'grades' => $grades ) ) : $d['eligibleTba'] ); ?></li>
				<li class="flex gap-3"><?php echo $check; // phpcs:ignore ?><?php eea_e( $d['eligibleHow'] ); ?></li>
				<?php foreach ( $k['eligibility'] ?? array() as $e ) : ?><li class="flex gap-3"><?php echo $check; // phpcs:ignore ?><?php eea_e( $e ); ?></li><?php endforeach; ?>
			</ul>
		</section>

		<section id="dates">
			<h2 class="text-2xl font-bold"><?php eea_e( $d['sections']['dates'] ); ?></h2>
			<div class="mt-5 overflow-hidden rounded-[var(--radius-card)] border border-line">
				<table class="w-full text-start text-sm"><tbody class="divide-y divide-line">
					<tr><th class="w-1/2 bg-surface p-4 text-start font-medium"><?php eea_e( $d['registrationCloses'] ); ?></th><td class="p-4"><?php eea_e( $c['registration_closes'] ? eea_date( $c['registration_closes'] ) : $tba ); ?></td></tr>
					<tr><th class="bg-surface p-4 text-start font-medium"><?php eea_e( $c['levels'] > 1 ? $d['level1'] : $d['facts']['examDate'] ); ?></th><td class="p-4"><?php eea_e( $c['exam_date'] ? eea_date( $c['exam_date'] ) : $tba ); ?></td></tr>
					<?php if ( $c['levels'] > 1 ) : ?><tr><th class="bg-surface p-4 text-start font-medium"><?php eea_e( $d['level2'] ); ?></th><td class="p-4"><?php eea_e( $d['level2Text'] ); ?></td></tr><?php endif; ?>
					<tr><th class="bg-surface p-4 text-start font-medium"><?php eea_e( $d['feePerStudent'] ); ?></th><td class="p-4"><?php eea_e( null !== $c['fee_pkr'] ? eea_pkr( $c['fee_pkr'] ) : $tba ); ?></td></tr>
				</tbody></table>
			</div>
		</section>

		<?php if ( ! empty( $k['format'] ) ) : ?>
			<section id="format">
				<h2 class="text-2xl font-bold"><?php eea_e( $d['sections']['format'] ); ?></h2>
				<dl class="mt-5 divide-y divide-line rounded-[var(--radius-card)] border border-line">
					<?php foreach ( $k['format'] as $f ) : ?><div class="grid gap-1 p-4 sm:grid-cols-[200px_1fr]"><dt class="font-medium text-navy-900"><?php eea_e( $f['label'] ); ?></dt><dd class="text-muted"><?php eea_e( $f['value'] ); ?></dd></div><?php endforeach; ?>
				</dl>
			</section>
		<?php endif; ?>

		<section id="syllabus">
			<h2 class="text-2xl font-bold"><?php eea_e( $d['syllabusTitle'] ); ?></h2>
			<div class="mt-5">
				<?php if ( ! empty( $k['syllabus'] ) ) : ?>
					<div class="grid gap-4 sm:grid-cols-2">
						<?php foreach ( $k['syllabus'] as $s ) : ?>
							<div class="rounded-[var(--radius-card)] border border-line p-5"><h3 class="font-semibold"><?php eea_e( $s['band'] ); ?></h3>
								<ul class="mt-3 space-y-1.5 text-sm text-muted"><?php foreach ( $s['topics'] as $tp ) : ?><li>• <?php eea_e( $tp ); ?></li><?php endforeach; ?></ul></div>
						<?php endforeach; ?>
					</div>
				<?php else : eea_notice( $d['syllabusSoonTitle'], $d['syllabusSoon'] ); endif; ?>
			</div>
		</section>

		<?php if ( ! empty( $k['rules'] ) ) : ?>
			<section id="rules">
				<h2 class="text-2xl font-bold"><?php eea_e( $d['rulesTitle'] ); ?></h2>
				<ol class="mt-5 list-decimal space-y-2 ps-5 text-muted marker:font-semibold marker:text-navy-600"><?php foreach ( $k['rules'] as $r ) : ?><li class="ps-1"><?php eea_e( $r ); ?></li><?php endforeach; ?></ol>
			</section>
		<?php endif; ?>

		<section id="awards">
			<h2 class="text-2xl font-bold"><?php eea_e( $d['awardsTitle'] ); ?></h2>
			<div class="mt-5">
				<?php if ( ! empty( $k['awards'] ) ) : ?>
					<ul class="grid gap-4 sm:grid-cols-2">
						<?php foreach ( $k['awards'] as $a ) : ?>
							<li class="flex gap-4 rounded-[var(--radius-card)] border border-line p-5"><?php echo eea_icon( 'award', 'size-7 shrink-0 text-gold' ); // phpcs:ignore ?><div><h3 class="font-semibold"><?php eea_e( $a['title'] ); ?></h3><p class="mt-1 text-sm text-muted"><?php eea_e( $a['detail'] ); ?></p></div></li>
						<?php endforeach; ?>
					</ul>
				<?php else : eea_notice( $d['awardsSoonTitle'], $d['awardsSoon'] ); endif; ?>
			</div>
		</section>

		<section id="results">
			<h2 class="text-2xl font-bold"><?php eea_e( $d['resultsTitle'] ); ?></h2>
			<div class="mt-5 rounded-[var(--radius-card)] border border-dashed border-navy-200 bg-navy-50/50 p-6 sm:p-8">
				<h3 class="text-lg font-semibold"><?php eea_e( $d['resultsNoticeTitle'] ); ?></h3>
				<p class="mt-2 leading-relaxed text-muted"><?php eea_e( $d['resultsNotice'] ); ?> <a href="<?php echo esc_url( eea_href( '/results' ) ); ?>" class="font-semibold text-navy-600 underline underline-offset-4"><?php eea_e( $d['howResultsWork'] ); ?></a></p>
			</div>
		</section>

		<?php if ( ! empty( $k['faqs'] ) ) : ?>
			<section id="faqs"><h2 class="text-2xl font-bold"><?php eea_e( $d['faqsTitle'] ); ?></h2><div class="mt-5"><?php eea_faq( $k['faqs'] ); ?></div></section>
		<?php endif; ?>
	</div>
</div>
<?php
if ( $c['exam_date'] ) {
	$event = array(
		'@context'            => 'https://schema.org',
		'@type'               => 'Event',
		'name'                => $c['name'],
		'startDate'           => $c['exam_date'],
		'eventAttendanceMode' => in_array( 'online', $c['modes'], true ) ? 'https://schema.org/MixedEventAttendanceMode' : 'https://schema.org/OfflineEventAttendanceMode',
		'organizer'           => array( '@type' => 'Organization', 'name' => eea_setting( 'legal_name' ), 'url' => home_url( '/' ) ),
		'description'         => $k['overview'] ?? $c['summary'],
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $event ) . '</script>';
}
get_footer();
