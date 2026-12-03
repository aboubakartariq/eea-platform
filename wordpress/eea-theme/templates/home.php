<?php
/** Home: the winners' stage, the olympiads, how it works, checkable certificates, FAQ. */
defined( 'ABSPATH' ) || exit;
$t     = eea_t();
$h     = $t['home'];
$comps = eea_published_competitions();
usort( $comps, fn( $a, $b ) => strcmp( $a['exam_date'] ?? '9999', $b['exam_date'] ?? '9999' ) );
$next  = null;
foreach ( $comps as $c ) {
	if ( $c['exam_date'] ) { $next = $c; break; }
}
$journey_icons = array( 'school', 'file-spreadsheet', 'monitor-smartphone', 'graduation-cap', 'badge-check' );
$verify_icons  = array( 'users', 'graduation-cap', 'badge-check' );
$short = function ( array $c ) use ( $t ) {
	if ( null === $c['grade_from'] || null === $c['grade_to'] ) {
		return $t['common']['soon'];
	}
	$a = $c['grade_from'] ?: 'KG';
	return $c['grade_from'] === $c['grade_to'] ? (string) $a : "$a–{$c['grade_to']}";
};
$posts = get_posts( array( 'numberposts' => 3, 'post_status' => 'publish' ) );
get_header();
?>
<section class="relative isolate overflow-hidden bg-[#14164F] text-white">
	<div aria-hidden="true" class="absolute inset-0 -z-10 bg-[radial-gradient(60%_70%_at_75%_45%,#2E3192_0%,transparent_70%),radial-gradient(40%_50%_at_95%_90%,rgba(236,0,140,0.28)_0%,transparent_70%),radial-gradient(40%_50%_at_45%_100%,rgba(0,114,188,0.35)_0%,transparent_70%)]"></div>
	<div class="container-page grid min-h-[calc(100svh-4.5rem)] items-center gap-6 py-14 lg:grid-cols-[1fr_1.05fr] lg:py-10">
		<div class="relative z-10 order-2 max-w-xl animate-fade-up lg:order-none">
			<h1 class="font-display text-[clamp(2.6rem,5.2vw,4.75rem)] leading-[0.98] font-extrabold tracking-[-0.03em] text-white"><?php eea_e( $h['title'] ); ?></h1>
			<p class="mt-7 max-w-[34rem] text-lg leading-relaxed text-white/75 sm:text-xl"><?php eea_e( $h['intro'] ); ?></p>
			<div class="mt-10 flex flex-wrap gap-3">
				<a href="<?php echo esc_url( eea_href( '/schools' ) ); ?>" class="<?php echo esc_attr( eea_button_class( 'gold', 'lg' ) ); ?>"><?php eea_e( $h['registerSchool'] ); ?></a>
				<a href="<?php echo esc_url( eea_href( '/competitions' ) ); ?>" class="inline-flex h-13 items-center rounded-full px-7 text-base font-semibold text-white ring-1 ring-white/35 transition-colors hover:bg-white/10"><?php eea_e( $h['seeCompetitions'] ); ?></a>
			</div>
			<?php if ( $next ) : ?>
				<a href="<?php echo esc_url( eea_href( '/competitions/' . $next['slug'] ) ); ?>" class="mt-10 inline-flex items-center gap-3 rounded-2xl bg-white/[0.07] px-4 py-3 ring-1 ring-white/15 backdrop-blur transition-colors hover:bg-white/[0.12]">
					<?php echo eea_icon( 'calendar-days', 'size-6 text-gold' ); // phpcs:ignore ?>
					<span class="text-sm leading-snug"><span class="block text-white/60"><?php eea_e( $h['nextCompetition'] ); ?></span><span class="font-semibold"><?php eea_e( eea_competition_text( $next )['name'] . ', ' . eea_date( $next['exam_date'], 'short' ) ); ?></span></span>
				</a>
			<?php endif; ?>
		</div>
		<div class="relative order-1 -mx-4 h-[360px] sm:h-[480px] lg:order-none lg:mx-0 lg:h-[min(720px,82svh)]">
			<div class="relative h-full w-full" data-podium data-fallback="<?php echo esc_url( get_template_directory_uri() . '/assets/brand/eea-seal.svg' ); ?>">
				<div aria-hidden="true" class="absolute inset-x-[8%] bottom-[6%] h-[38%] rounded-[50%] bg-[radial-gradient(closest-side,rgba(255,236,200,0.22),transparent)]"></div>
				<div aria-hidden="true" class="absolute top-0 left-1/2 h-full w-[60%] -translate-x-1/2 bg-[conic-gradient(from_180deg_at_50%_0%,transparent_160deg,rgba(255,244,224,0.10)_180deg,transparent_200deg)]"></div>
			</div>
		</div>
	</div>
</section>

<section class="py-20 sm:py-28" aria-labelledby="olympiads-h">
	<div class="container-page">
		<div class="flex flex-wrap items-end justify-between gap-6">
			<h2 id="olympiads-h" class="max-w-2xl font-display text-4xl leading-tight font-bold tracking-[-0.02em] sm:text-5xl"><?php eea_e( $h['olympiadsTitle'] ); ?></h2>
			<a href="<?php echo esc_url( eea_href( '/competitions' ) ); ?>" class="font-semibold text-navy-600 underline-offset-4 hover:underline"><?php eea_e( $h['allCompetitions'] ); ?></a>
		</div>
		<ul class="mt-12 divide-y divide-line border-y border-line">
			<?php foreach ( $comps as $c ) : $a = eea_accent_styles( $c['accent'] ); $text = eea_competition_text( $c ); ?>
				<li>
					<a href="<?php echo esc_url( eea_href( '/competitions/' . $c['slug'] ) ); ?>" class="group relative grid items-center gap-x-8 gap-y-3 py-7 ps-6 transition-colors hover:bg-surface sm:grid-cols-[auto_1fr_auto] sm:py-9">
						<span aria-hidden="true" class="<?php echo esc_attr( 'absolute top-0 bottom-0 start-0 w-1.5 origin-bottom scale-y-50 transition-transform duration-300 group-hover:scale-y-100 ' . $a['solid'] ); ?>"></span>
						<?php echo eea_competition_icon( $c, 'hidden sm:grid' ); // phpcs:ignore ?>
						<span>
							<span class="block font-display text-2xl font-bold tracking-[-0.01em] text-navy-900 sm:text-3xl"><?php eea_e( $text['name'] ); ?></span>
							<span class="mt-1.5 block max-w-2xl text-muted"><?php eea_e( $text['summary'] ); ?></span>
						</span>
						<?php if ( null === $c['grade_from'] && ! $c['exam_date'] && ! $c['fee_pkr'] ) : ?>
							<span class="text-sm text-muted sm:w-[25rem] sm:text-end"><?php eea_e( $h['detailsSoon'] ); ?></span>
						<?php else : ?>
							<dl class="grid grid-cols-3 gap-x-6 text-sm sm:w-[25rem]">
								<div><dt class="text-muted"><?php eea_e( $h['grades'] ); ?></dt><dd class="mt-0.5 font-semibold text-navy-900"><?php eea_e( $short( $c ) ); ?></dd></div>
								<div><dt class="text-muted"><?php eea_e( $h['exam'] ); ?></dt><dd class="mt-0.5 font-semibold text-navy-900"><?php eea_e( $c['exam_date'] ? eea_date( $c['exam_date'], 'short' ) : $t['common']['soon'] ); ?></dd></div>
								<div><dt class="text-muted"><?php eea_e( $h['fee'] ); ?></dt><dd class="mt-0.5 font-semibold text-navy-900"><?php eea_e( $c['fee_pkr'] ? eea_pkr( $c['fee_pkr'] ) : $t['common']['soon'] ); ?></dd></div>
							</dl>
						<?php endif; ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<p class="mt-5 text-sm text-muted"><?php eea_e( $h['detailsOnPage'] ); ?></p>
	</div>
</section>

<section class="bg-surface py-20 sm:py-28" aria-labelledby="journey-h">
	<div class="container-page">
		<h2 id="journey-h" class="max-w-2xl font-display text-4xl leading-tight font-bold tracking-[-0.02em] sm:text-5xl"><?php eea_e( $h['journeyTitle'] ); ?></h2>
		<p class="mt-4 max-w-xl text-lg text-muted"><?php eea_e( $h['journeyIntro'] ); ?></p>
		<ol class="relative mt-14 grid gap-10 md:grid-cols-5 md:gap-6">
			<span aria-hidden="true" class="absolute top-6 inset-x-[10%] hidden h-px bg-gradient-to-r rtl:bg-gradient-to-l from-gold via-brand-blue to-magenta md:block"></span>
			<?php foreach ( $h['journey'] as $i => $s ) : ?>
				<li class="relative">
					<span class="relative grid size-12 place-items-center rounded-full bg-white font-display text-lg font-bold text-navy-800 shadow-sm ring-1 ring-line"><?php echo (int) $i + 1; ?></span>
					<h3 class="mt-5 flex items-center gap-2 text-lg font-semibold"><?php echo eea_icon( $journey_icons[ $i ] ?? 'badge-check', 'size-5 shrink-0 text-brand-blue' ); // phpcs:ignore ?><?php eea_e( $s['title'] ); ?></h3>
					<p class="mt-2 text-muted"><?php eea_e( $s['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
		<div class="mt-12 flex flex-wrap gap-3">
			<a href="<?php echo esc_url( eea_href( '/schools' ) ); ?>" class="<?php echo esc_attr( eea_button_class( 'primary', 'lg' ) ); ?>"><?php eea_e( $h['howForSchools'] ); ?></a>
			<a href="<?php echo esc_url( eea_href( '/register/parent' ) ); ?>" class="<?php echo esc_attr( eea_button_class( 'outline', 'lg' ) ); ?>"><?php eea_e( $h['enterChild'] ); ?></a>
		</div>
	</div>
</section>

<section class="overflow-hidden py-20 sm:py-28" aria-labelledby="verify-h">
	<div class="container-page grid items-center gap-16 lg:grid-cols-2">
		<div>
			<h2 id="verify-h" class="max-w-xl font-display text-4xl leading-tight font-bold tracking-[-0.02em] sm:text-5xl"><?php eea_e( $h['verifyTitle'] ); ?></h2>
			<p class="mt-5 max-w-lg text-lg leading-relaxed text-muted"><?php eea_e( $h['verifyIntro'] ); ?></p>
			<ul class="mt-8 space-y-4">
				<?php foreach ( $h['verifyPoints'] as $i => $text ) : ?>
					<li class="flex gap-3"><?php echo eea_icon( $verify_icons[ $i ] ?? 'badge-check', 'mt-0.5 size-5 shrink-0 text-brand-blue' ); // phpcs:ignore ?><span><?php eea_e( $text ); ?></span></li>
				<?php endforeach; ?>
			</ul>
			<a href="<?php echo esc_url( eea_href( '/verify' ) ); ?>" class="<?php echo esc_attr( eea_button_class( 'outline', 'lg', 'mt-10' ) ); ?>"><?php eea_e( $h['checkCertificate'] ); ?></a>
		</div>
		<div class="relative">
			<div aria-hidden="true" class="absolute -inset-10 -z-10 rounded-full bg-[radial-gradient(closest-side,rgba(247,148,29,0.18),transparent)]"></div>
			<?php $s = $h['sample']; ?>
			<figure class="relative mx-auto w-full max-w-md rotate-[-2deg] rtl:rotate-[2deg] rounded-xl bg-white p-2 shadow-[0_40px_80px_-30px_rgba(27,29,99,0.45)] ring-1 ring-navy-100">
				<div class="rounded-lg border-2 border-navy-700 p-1.5">
					<div class="flex flex-col items-center rounded-md border border-gold px-6 pt-6 pb-5 text-center">
						<p class="font-display text-[10px] font-bold tracking-[0.2em] text-navy-700">EDUCATIONAL EXTRACURRICULAR ACTIVITIES</p>
						<p class="mt-3 font-display text-2xl font-bold text-navy-900"><?php eea_e( $s['certificate'] ); ?></p>
						<p class="font-display text-sm font-semibold text-gold-700"><?php eea_e( $s['award'] ); ?></p>
						<p class="mt-3 text-[11px] text-muted"><?php eea_e( $s['presentedTo'] ); ?></p>
						<p class="border-b border-gold px-4 pb-1 font-display text-lg font-bold text-navy-900"><?php eea_e( $s['studentName'] ); ?></p>
						<div class="mt-5 flex w-full items-end justify-between gap-4 text-start">
							<div class="text-[10px] leading-relaxed text-muted">
								<p><?php eea_e( $s['number'] ); ?> <span class="font-semibold text-ink" dir="ltr">EEA-C-27-…</span></p>
								<p><?php eea_e( $s['code'] ); ?> <span class="font-semibold text-ink" dir="ltr">XXXXX-XXXXX</span></p>
							</div>
							<div class="w-16 shrink-0"><?php echo eea_qr_svg( home_url( '/verify' ) ); // phpcs:ignore -- generated SVG ?></div>
						</div>
					</div>
				</div>
				<figcaption class="sr-only"><?php eea_e( $s['alt'] ); ?></figcaption>
			</figure>
		</div>
	</div>
</section>

<?php if ( $posts ) : ?>
<section class="py-20 sm:py-24">
	<div class="container-page">
		<h2 class="font-display text-4xl font-bold tracking-[-0.02em]"><?php eea_e( $h['newsTitle'] ); ?></h2>
		<ul class="mt-10 grid gap-6 md:grid-cols-3">
			<?php foreach ( $posts as $p ) : ?>
				<li><a href="<?php echo esc_url( eea_href( '/news/' . $p->post_name ) ); ?>" class="block rounded-[var(--radius-card)] border border-line p-6 hover:border-navy-200">
					<p class="text-sm text-muted"><?php eea_e( eea_date( get_the_date( 'Y-m-d', $p ) ) ); ?></p>
					<h3 class="mt-2 text-lg font-semibold"><?php eea_e( get_the_title( $p ) ); ?></h3>
					<p class="mt-2 text-muted"><?php eea_e( wp_strip_all_tags( get_the_excerpt( $p ) ) ); ?></p>
				</a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
<?php endif; ?>

<section class="border-t border-line py-20 sm:py-28">
	<div class="container-page grid gap-12 lg:grid-cols-[0.8fr_1.2fr]">
		<div>
			<h2 class="font-display text-4xl leading-tight font-bold tracking-[-0.02em]"><?php eea_e( $h['faqTitle'] ); ?></h2>
			<p class="mt-6 text-muted"><?php eea_e( $h['faqMore'] ); ?> <a href="<?php echo esc_url( eea_href( '/contact' ) ); ?>" class="font-semibold text-navy-600 underline underline-offset-4"><?php eea_e( $t['common']['contactUs'] ); ?></a>.</p>
		</div>
		<?php eea_faq( $t['faqs'] ); ?>
	</div>
</section>

<section class="relative isolate overflow-hidden bg-[#14164F] py-20 text-white sm:py-24">
	<div aria-hidden="true" class="absolute inset-0 -z-10 bg-[radial-gradient(50%_80%_at_50%_120%,rgba(247,148,29,0.35),transparent_70%)]"></div>
	<div class="container-page flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-end">
		<h2 class="max-w-2xl font-display text-4xl leading-tight font-extrabold tracking-[-0.02em] text-white sm:text-5xl"><?php eea_e( $h['closingTitle'] ); ?></h2>
		<div class="flex flex-wrap gap-3">
			<a href="<?php echo esc_url( eea_href( '/register' ) ); ?>" class="<?php echo esc_attr( eea_button_class( 'gold', 'lg' ) ); ?>"><?php eea_e( $t['common']['registerNow'] ); ?></a>
			<a href="<?php echo esc_url( eea_href( '/competitions' ) ); ?>" class="inline-flex h-13 items-center rounded-full px-7 text-base font-semibold text-white ring-1 ring-white/35 hover:bg-white/10"><?php eea_e( $h['browse'] ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
