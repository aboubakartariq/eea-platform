<?php
/** International partnership: who we work with abroad, what the platform offers, how to start, enquiry form. */
defined( 'ABSPATH' ) || exit;
$t = eea_t();
$p = $t['partners'];
$f = $p['form'];
$type_icons  = array( 'country' => 'earth', 'schools' => 'graduation-cap', 'organisations' => 'building-2', 'sponsors' => 'hand-coins' );
$type_accent = array( 'country' => 'bg-gold text-navy-900', 'schools' => 'bg-brand-blue text-white', 'organisations' => 'bg-navy-600 text-white', 'sponsors' => 'bg-magenta text-white' );
$platform_icons = array( 'languages', 'monitor-smartphone', 'library', 'scale', 'badge-check', 'file-spreadsheet' );
$words = array( array( 'EN', 'en', 'Olympiad' ), array( 'AR', 'ar', 'أولمبياد' ), array( 'MS', 'ms', 'Olimpiad' ), array( 'TR', 'tr', 'Olimpiyat' ), array( 'JA', 'ja', 'オリンピアード' ), array( 'NL', 'nl', 'Olympiade' ), array( 'FR', 'fr', 'Olympiade' ), array( 'RU', 'ru', 'Олимпиада' ) );
$state = eea_form_state( 'partner' );
get_header();
?>
<section class="relative overflow-hidden bg-navy-900 text-white">
	<div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_80%_40%,rgba(0,114,188,0.35),transparent_55%)]" aria-hidden="true"></div>
	<div class="container-page relative grid items-center gap-12 py-16 lg:grid-cols-[1.05fr_1fr] lg:py-24">
		<div>
			<p class="font-display text-sm font-semibold text-gold"><?php eea_e( $p['eyebrow'] ); ?></p>
			<h1 class="mt-4 font-display text-4xl leading-[1.05] font-extrabold text-balance text-white sm:text-5xl lg:text-6xl"><?php eea_e( $p['title'] ); ?></h1>
			<p class="mt-6 max-w-xl text-lg leading-relaxed text-navy-100"><?php eea_e( $p['intro'] ); ?></p>
			<div class="mt-9 flex flex-wrap gap-3">
				<a href="#enquiry" class="<?php echo esc_attr( eea_button_class( 'gold', 'lg' ) ); ?>"><?php eea_e( $p['cta'] ); ?></a>
				<a href="#how" class="inline-flex items-center rounded-full px-6 py-3 font-semibold text-white ring-1 ring-white/30 transition-colors hover:bg-white/10 focus-visible:ring-2 focus-visible:ring-gold focus-visible:outline-none"><?php eea_e( $p['ctaSecondary'] ); ?></a>
			</div>
		</div>
		<figure class="relative mx-auto aspect-square w-full max-w-[30rem] px-2" aria-label="<?php echo esc_attr( $p['ringLabel'] ); ?>">
			<div class="absolute inset-[6%] rounded-full border border-white/10" aria-hidden="true"></div>
			<div class="absolute inset-[22%] rounded-full border border-dashed border-gold/40" aria-hidden="true"></div>
			<div class="absolute inset-[34%] rounded-full bg-white/5 ring-1 ring-white/10" aria-hidden="true"></div>
			<div class="absolute inset-[37%] grid place-items-center rounded-full bg-white shadow-[0_0_80px_rgba(247,148,29,0.35)]">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/brand/eea-seal.svg' ); ?>" alt="" width="140" height="140" class="w-[78%]">
			</div>
			<ul class="absolute inset-0 [--ring-r:37%] sm:[--ring-r:44%] animate-[spin_90s_linear_infinite] motion-reduce:animate-none" dir="ltr">
				<?php foreach ( $words as $i => $w ) : $a = $i / count( $words ) * 2 * M_PI; ?>
					<li class="absolute -translate-x-1/2 -translate-y-1/2" style="<?php echo esc_attr( sprintf( 'left:calc(50%% + %.4f * var(--ring-r));top:calc(50%% - %.4f * var(--ring-r))', sin( $a ), cos( $a ) ) ); ?>">
						<div class="animate-[spin_90s_linear_infinite_reverse] motion-reduce:animate-none">
							<span class="block rounded-xl bg-navy-800/80 px-2.5 py-1.5 text-center ring-1 ring-white/15 backdrop-blur-sm sm:rounded-2xl sm:px-3.5 sm:py-2">
								<span lang="<?php echo esc_attr( $w[1] ); ?>" class="block font-display text-sm font-extrabold whitespace-nowrap text-white sm:text-lg"><?php eea_e( $w[2] ); ?></span>
								<span class="block text-[0.65rem] font-semibold tracking-[0.2em] text-gold"><?php eea_e( $w[0] ); ?></span>
							</span>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
		</figure>
	</div>
</section>

<section class="py-20">
	<div class="container-page">
		<div class="max-w-2xl"><h2 class="font-display text-3xl font-extrabold sm:text-4xl"><?php eea_e( $p['typesTitle'] ); ?></h2><p class="mt-3 text-lg text-muted"><?php eea_e( $p['typesIntro'] ); ?></p></div>
		<div class="mt-12 grid gap-6 md:grid-cols-2">
			<?php foreach ( $p['types'] as $ty ) : $key = $ty['key']; ?>
				<article class="flex gap-5 rounded-[var(--radius-card)] border border-line bg-white p-7">
					<span class="<?php echo esc_attr( 'grid size-14 shrink-0 place-items-center rounded-2xl ' . ( $type_accent[ $key ] ?? 'bg-navy-600 text-white' ) ); ?>"><?php echo eea_icon( $type_icons[ $key ] ?? 'earth', 'size-7' ); // phpcs:ignore ?></span>
					<div>
						<h3 class="text-xl font-bold"><?php eea_e( $ty['title'] ); ?></h3>
						<p class="mt-2 leading-relaxed text-muted"><?php eea_e( $ty['text'] ); ?></p>
						<ul class="mt-4 space-y-2 text-sm"><?php foreach ( $ty['points'] as $pt ) : ?><li class="flex gap-2"><?php echo eea_icon( 'badge-check', 'mt-0.5 size-4 shrink-0 text-emerald-600' ); // phpcs:ignore ?><span><?php eea_e( $pt ); ?></span></li><?php endforeach; ?></ul>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="bg-surface py-20">
	<div class="container-page">
		<div class="max-w-2xl"><h2 class="font-display text-3xl font-extrabold sm:text-4xl"><?php eea_e( $p['platformTitle'] ); ?></h2><p class="mt-3 text-lg text-muted"><?php eea_e( $p['platformIntro'] ); ?></p></div>
		<dl class="mt-12 grid gap-x-10 gap-y-9 sm:grid-cols-2 lg:grid-cols-3">
			<?php foreach ( $p['platform'] as $i => $x ) : ?>
				<div class="border-s-2 border-gold ps-5">
					<dt class="flex items-center gap-2.5 text-lg font-bold text-navy-900"><?php echo eea_icon( $platform_icons[ $i ] ?? 'badge-check', 'size-5 text-navy-600' ); // phpcs:ignore ?><?php eea_e( $x['title'] ); ?></dt>
					<dd class="mt-2 leading-relaxed text-muted"><?php eea_e( $x['text'] ); ?></dd>
				</div>
			<?php endforeach; ?>
		</dl>
	</div>
</section>

<section id="how" class="scroll-mt-24 py-20">
	<div class="container-page">
		<h2 class="font-display text-3xl font-extrabold sm:text-4xl"><?php eea_e( $p['stepsTitle'] ); ?></h2>
		<ol class="mt-12 grid gap-8 md:grid-cols-4">
			<?php foreach ( $p['steps'] as $i => $s ) : ?>
				<li class="relative">
					<span class="grid size-12 place-items-center rounded-full bg-navy-900 font-display text-lg font-extrabold text-gold"><?php echo (int) $i + 1; ?></span>
					<?php if ( $i < count( $p['steps'] ) - 1 ) : ?><span class="absolute top-6 start-14 end-0 hidden h-px bg-line md:block" aria-hidden="true"></span><?php endif; ?>
					<h3 class="mt-5 text-lg font-bold"><?php eea_e( $s['title'] ); ?></h3>
					<p class="mt-2 leading-relaxed text-muted"><?php eea_e( $s['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section id="enquiry" class="scroll-mt-24 bg-navy-900 py-20">
	<div class="container-page grid gap-10 lg:grid-cols-[1fr_1.5fr]">
		<div class="text-white"><h2 class="font-display text-3xl font-extrabold text-white sm:text-4xl"><?php eea_e( $p['formTitle'] ); ?></h2><p class="mt-4 text-lg leading-relaxed text-navy-100"><?php eea_e( $p['formIntro'] ); ?></p></div>
		<div id="form" class="relative scroll-mt-24 rounded-[1.75rem] bg-white p-6 sm:p-10">
			<?php if ( $state['sent'] ) : eea_sent_panel( $f['sentTitle'], $f['sent'] ); else : ?>
				<form method="post" action="#form" class="space-y-5" novalidate>
					<?php eea_form_fields( 'partner' ); eea_form_message( 'partner' ); ?>
					<div class="grid gap-5 sm:grid-cols-2">
						<?php
						eea_field( 'partner', 'name', $f['name'], array( 'autocomplete' => 'name', 'required' => true, 'maxlength' => 120 ) );
						eea_field( 'partner', 'organisation', $f['organisation'], array( 'autocomplete' => 'organization', 'required' => true, 'maxlength' => 160 ) );
						eea_field( 'partner', 'country', $f['country'], array( 'autocomplete' => 'country-name', 'required' => true, 'maxlength' => 80 ) );
						eea_field( 'partner', 'email', $f['email'], array( 'type' => 'email', 'autocomplete' => 'email', 'required' => true ) );
						eea_field( 'partner', 'phone', $f['phone'], array( 'type' => 'tel', 'autocomplete' => 'tel', 'maxlength' => 32 ) );
						eea_field( 'partner', 'website', $f['website'], array( 'type' => 'url', 'autocomplete' => 'url', 'maxlength' => 200 ) );
						?>
					</div>
					<?php eea_radio_chips( 'partner', 'type', $f['type'], array( 'country', 'schools', 'organisations', 'sponsors', 'other' ), $f['types'] ); ?>
					<?php eea_textarea( 'partner', 'message', $f['message'], 6, array( 'required' => true, 'maxlength' => 4000 ) ); ?>
					<p class="text-xs text-muted"><?php eea_e( $f['privacy'] ); ?> <a href="<?php echo esc_url( eea_href( '/privacy' ) ); ?>" class="underline"><?php eea_e( $f['privacyLink'] ); ?></a>.</p>
					<?php eea_submit( $f['send'], $f['sending'], 'gold', 'sm:w-auto' ); ?>
				</form>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="py-20">
	<div class="container-page max-w-3xl"><h2 class="font-display text-3xl font-extrabold sm:text-4xl"><?php eea_e( $p['faqTitle'] ); ?></h2><div class="mt-8"><?php eea_faq( $p['faqs'] ); ?></div></div>
</section>
<?php
get_footer();
