<?php
/** Small building blocks shared by templates, matching the Next.js components. */

defined( 'ABSPATH' ) || exit;

function eea_page_hero( string $eyebrow, string $title, string $intro = '', string $extra = '' ): void {
	?>
	<section class="relative overflow-hidden border-b border-line bg-surface">
		<div class="dot-grid absolute inset-0 opacity-60 [mask-image:linear-gradient(to_bottom,black,transparent)]" aria-hidden="true"></div>
		<div class="container-page relative py-16 sm:py-20">
			<?php if ( $eyebrow ) : ?><p class="eyebrow mb-3 animate-fade-up"><?php eea_e( $eyebrow ); ?></p><?php endif; ?>
			<h1 class="max-w-3xl animate-fade-up text-4xl font-bold sm:text-5xl"><?php eea_e( $title ); ?></h1>
			<?php if ( $intro ) : ?><p class="mt-5 max-w-2xl animate-fade-up text-lg leading-relaxed text-muted"><?php eea_e( $intro ); ?></p><?php endif; ?>
			<?php if ( $extra ) : ?><div class="mt-8 animate-fade-up"><?php echo $extra; // phpcs:ignore -- built by the template from escaped parts ?></div><?php endif; ?>
		</div>
	</section>
	<?php
}

function eea_section_heading( string $title, string $intro = '', string $eyebrow = '', bool $center = false ): void {
	?>
	<div class="<?php echo esc_attr( eea_cn( 'max-w-2xl', $center ? 'mx-auto text-center' : '' ) ); ?>">
		<?php if ( $eyebrow ) : ?><p class="eyebrow mb-3"><?php eea_e( $eyebrow ); ?></p><?php endif; ?>
		<h2 class="text-3xl font-bold sm:text-4xl"><?php eea_e( $title ); ?></h2>
		<?php if ( $intro ) : ?><p class="mt-4 text-lg leading-relaxed text-muted"><?php eea_e( $intro ); ?></p><?php endif; ?>
	</div>
	<?php
}

/** @param array<array{q:string,a:string}> $items */
function eea_faq( array $items ): void {
	?>
	<div class="divide-y divide-line rounded-[var(--radius-card)] border border-line bg-white">
		<?php foreach ( $items as $item ) : ?>
			<details class="group px-6 py-5 [&_summary::-webkit-details-marker]:hidden">
				<summary class="flex cursor-pointer list-none items-center justify-between gap-6 font-semibold text-navy-900">
					<?php eea_e( $item['q'] ); ?>
					<span aria-hidden="true" class="grid size-7 shrink-0 place-items-center rounded-full bg-navy-50 text-navy-600 transition-transform duration-200 group-open:rotate-45">+</span>
				</summary>
				<p class="mt-3 leading-relaxed text-muted"><?php eea_e( $item['a'] ); ?></p>
			</details>
		<?php endforeach; ?>
	</div>
	<?php
}

function eea_notice( string $title, string $text ): void {
	?>
	<div class="rounded-[var(--radius-card)] border border-dashed border-navy-200 bg-navy-50/50 p-6 sm:p-8">
		<h3 class="text-lg font-semibold"><?php eea_e( $title ); ?></h3>
		<div class="mt-2 leading-relaxed text-muted"><?php eea_e( $text ); ?></div>
	</div>
	<?php
}

function eea_badge( string $text, string $tone = 'navy' ): string {
	$a = eea_accent_styles( $tone );
	return '<span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset ' . esc_attr( "{$a['soft']} {$a['text']} {$a['ring']}" ) . '">' . esc_html( $text ) . '</span>';
}

const EEA_COMPETITION_ICONS = array( 'sigma' => 'sigma', 'flask' => 'flask-conical', 'book' => 'book-open', 'spell' => 'spell-check', 'palette' => 'palette', 'globe' => 'earth', 'brain' => 'brain' );

function eea_competition_icon( array $c, string $extra = '' ): string {
	$a    = eea_accent_styles( $c['accent'] );
	$icon = EEA_COMPETITION_ICONS[ $c['icon'] ] ?? 'book-open';
	return '<span class="' . esc_attr( eea_cn( 'grid size-12 shrink-0 place-items-center rounded-2xl', $a['soft'], $a['text'], $extra ) ) . '">' . eea_icon( $icon, 'size-6' ) . '</span>';
}

function eea_competition_card( array $c ): void {
	$t    = eea_t();
	$text = eea_competition_text( $c );
	?>
	<article class="group relative flex h-full flex-col rounded-[var(--radius-card)] border border-line bg-white p-6 transition-all duration-200 hover:-translate-y-0.5 hover:border-navy-200 hover:shadow-[0_18px_40px_-24px_rgba(20,22,74,0.35)]"
		data-kind="<?php echo esc_attr( $c['kind'] ); ?>" data-modes="<?php echo esc_attr( implode( ' ', $c['modes'] ) ); ?>"
		data-from="<?php echo esc_attr( (string) ( $c['grade_from'] ?? '' ) ); ?>" data-to="<?php echo esc_attr( (string) ( $c['grade_to'] ?? '' ) ); ?>">
		<div class="flex items-start justify-between gap-3">
			<?php echo eea_competition_icon( $c ); // phpcs:ignore ?>
			<div class="flex flex-wrap justify-end gap-1.5">
				<?php foreach ( $c['modes'] as $m ) {
					echo eea_badge( 'online' === $m ? $t['common']['online'] : $t['common']['paper'] ); // phpcs:ignore
				} ?>
			</div>
		</div>
		<h3 class="mt-5 text-xl font-bold">
			<a href="<?php echo esc_url( eea_href( '/competitions/' . $c['slug'] ) ); ?>" class="after:absolute after:inset-0 after:content-['']"><?php eea_e( $text['name'] ); ?></a>
		</h3>
		<p class="mt-1 text-sm font-medium text-brand-blue"><?php eea_e( eea_grades_label( $c['grade_from'], $c['grade_to'] ) ); ?></p>
		<p class="mt-3 flex-1 text-[15px] leading-relaxed text-muted"><?php eea_e( $text['summary'] ); ?></p>
		<dl class="mt-6 grid grid-cols-2 gap-3 border-t border-line pt-5 text-sm">
			<div>
				<dt class="text-xs text-muted"><?php eea_e( $t['competitions']['examDate'] ); ?></dt>
				<dd class="mt-0.5 flex items-center gap-1.5 font-semibold text-navy-900"><?php echo eea_icon( 'calendar-days', 'size-4 text-gold' ); // phpcs:ignore ?><?php eea_e( $c['exam_date'] ? eea_date( $c['exam_date'], 'short' ) : $t['common']['tba'] ); ?></dd>
			</div>
			<div>
				<dt class="text-xs text-muted"><?php eea_e( $t['competitions']['fee'] ); ?></dt>
				<dd class="mt-0.5 font-semibold text-navy-900"><?php eea_e( null !== $c['fee_pkr'] ? eea_pkr( $c['fee_pkr'] ) : $t['common']['tba'] ); ?></dd>
			</div>
		</dl>
		<span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold text-navy-600"><?php eea_e( $t['common']['viewDetails'] ); ?><?php echo eea_icon( 'arrow-right', 'size-4 transition-transform group-hover:translate-x-1 rtl:rotate-180 rtl:group-hover:-translate-x-1' ); // phpcs:ignore ?></span>
	</article>
	<?php
}

/* ------------------------------------------------------------------ Forms */

function eea_field( string $form, string $name, string $label, array $attrs = array(), string $hint = '' ): void {
	$state = eea_form_state( $form );
	$error = eea_public_msg( $state['errors'][ $name ] ?? '' );
	$value = $attrs['value'] ?? ( $state['values'][ $name ] ?? '' );
	unset( $attrs['value'] );
	$id   = "f-$name";
	$html = '';
	foreach ( array_merge( array( 'type' => 'text' ), $attrs ) as $k => $v ) {
		if ( true === $v ) {
			$html .= ' ' . esc_attr( $k );
		} elseif ( false !== $v && null !== $v ) {
			$html .= ' ' . esc_attr( $k ) . '="' . esc_attr( (string) $v ) . '"';
		}
	}
	$described = $error ? "$id-err" : ( $hint ? "$id-hint" : '' );
	?>
	<div>
		<label for="<?php echo esc_attr( $id ); ?>" class="block text-sm font-semibold text-navy-900"><?php eea_e( $label ); ?></label>
		<input id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>"<?php echo $html; // phpcs:ignore ?>
			<?php if ( 'password' !== ( $attrs['type'] ?? '' ) ) : ?>value="<?php echo esc_attr( is_string( $value ) ? $value : '' ); ?>"<?php endif; ?>
			<?php if ( $error ) : ?>aria-invalid="true"<?php endif; ?>
			<?php if ( $described ) : ?>aria-describedby="<?php echo esc_attr( $described ); ?>"<?php endif; ?>
			class="<?php echo esc_attr( eea_cn( 'mt-1.5 h-12 w-full rounded-xl border bg-white px-4 text-[15px] text-ink outline-none transition-colors placeholder:text-muted/60 focus:border-navy-600 focus:ring-3 focus:ring-navy-600/15', $error ? 'border-red-500' : 'border-line' ) ); ?>">
		<?php if ( $hint && ! $error ) : ?><p id="<?php echo esc_attr( "$id-hint" ); ?>" class="mt-1.5 text-xs text-muted"><?php eea_e( $hint ); ?></p><?php endif; ?>
		<?php if ( $error ) : ?><p id="<?php echo esc_attr( "$id-err" ); ?>" class="mt-1.5 text-sm text-red-700"><?php eea_e( $error ); ?></p><?php endif; ?>
	</div>
	<?php
}

function eea_textarea( string $form, string $name, string $label, int $rows = 5, array $attrs = array() ): void {
	$state = eea_form_state( $form );
	$error = eea_public_msg( $state['errors'][ $name ] ?? '' );
	$id    = "f-$name";
	$extra = '';
	foreach ( $attrs as $k => $v ) {
		$extra .= true === $v ? ' ' . esc_attr( $k ) : ' ' . esc_attr( $k ) . '="' . esc_attr( (string) $v ) . '"';
	}
	?>
	<div>
		<label for="<?php echo esc_attr( $id ); ?>" class="block text-sm font-semibold text-navy-900"><?php eea_e( $label ); ?></label>
		<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="<?php echo (int) $rows; ?>"<?php echo $extra; // phpcs:ignore ?><?php echo $error ? ' aria-invalid="true"' : ''; ?>
			class="<?php echo esc_attr( eea_cn( 'mt-1.5 w-full rounded-xl border bg-white px-4 py-3 text-[15px] outline-none focus:border-navy-600 focus:ring-3 focus:ring-navy-600/15', $error ? 'border-red-500' : 'border-line' ) ); ?>"><?php echo esc_textarea( (string) ( $state['values'][ $name ] ?? '' ) ); ?></textarea>
		<?php if ( $error ) : ?><p class="mt-1.5 text-sm text-red-700"><?php eea_e( $error ); ?></p><?php endif; ?>
	</div>
	<?php
}

function eea_form_message( string $form ): void {
	$state = eea_form_state( $form );
	if ( $state['error'] ) {
		echo '<p role="alert" class="rounded-xl bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200">' . esc_html( eea_public_msg( $state['error'] ) ) . '</p>';
	}
}

function eea_submit( string $label, string $pending, string $variant = 'primary', string $extra = '' ): void {
	echo '<button type="submit" data-pending="' . esc_attr( $pending ) . '" class="' . esc_attr( eea_button_class( $variant, 'lg', eea_cn( 'w-full disabled:opacity-60', $extra ) ) ) . '">' . esc_html( $label ) . '</button>';
}

/** The "sent" panel that replaces a form after success. */
function eea_sent_panel( string $title, string $text ): void {
	?>
	<div class="rounded-[var(--radius-card)] bg-emerald-50 p-8 text-center ring-1 ring-emerald-200" role="status">
		<?php echo eea_icon( 'circle-check', 'mx-auto size-10 text-emerald-600' ); // phpcs:ignore ?>
		<h3 class="mt-3 text-xl font-bold"><?php eea_e( $title ); ?></h3>
		<p class="mt-2 text-muted"><?php eea_e( $text ); ?></p>
	</div>
	<?php
}

/** A set of radio buttons shown as pill-shaped chips. */
function eea_radio_chips( string $form, string $name, string $legend, array $keys, array $labels ): void {
	$state = eea_form_state( $form );
	$error = eea_public_msg( $state['errors'][ $name ] ?? '' );
	$value = $state['values'][ $name ] ?? '';
	?>
	<fieldset>
		<legend class="text-sm font-semibold text-navy-900"><?php eea_e( $legend ); ?></legend>
		<div class="mt-2 flex flex-wrap gap-2">
			<?php foreach ( $keys as $k ) : ?>
				<label class="cursor-pointer rounded-full px-4 py-2.5 text-sm ring-1 ring-line transition-colors has-[:checked]:bg-navy-600 has-[:checked]:text-white has-[:checked]:ring-navy-600 has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-gold">
					<input type="radio" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $k ); ?>" class="sr-only" required <?php checked( $value, $k ); ?>>
					<?php eea_e( $labels[ $k ] ?? $k ); ?>
				</label>
			<?php endforeach; ?>
		</div>
		<?php if ( $error ) : ?><p class="mt-1.5 text-sm text-red-700"><?php eea_e( $error ); ?></p><?php endif; ?>
	</fieldset>
	<?php
}

/** The terms-and-privacy consent checkbox used by the sign-up forms. */
function eea_consent( string $form, array $f ): void {
	$state = eea_form_state( $form );
	$error = eea_public_msg( $state['errors']['consent'] ?? '' );
	?>
	<div>
		<label class="flex gap-3 text-sm">
			<input type="checkbox" name="consent" <?php checked( $state['values']['consent'] ?? '', 'on' ); ?> class="mt-0.5 size-4 accent-navy-600">
			<span class="text-muted"><?php eea_e( $f['consentA'] ); ?> <a href="<?php echo esc_url( eea_href( '/terms' ) ); ?>" class="underline"><?php eea_e( $f['terms'] ); ?></a> <?php eea_e( $f['and'] ); ?> <a href="<?php echo esc_url( eea_href( '/privacy' ) ); ?>" class="underline"><?php eea_e( $f['privacy'] ); ?></a>.</span>
		</label>
		<?php if ( $error ) : ?><p class="mt-1.5 text-sm text-red-700"><?php eea_e( $error ); ?></p><?php endif; ?>
	</div>
	<?php
}

/** Policy page in the reader's language, with the "English version applies" and "draft" notes. */
function eea_legal_page( string $title, string $intro, array $sections ): void {
	$t = eea_t();
	get_header();
	eea_page_hero( $t['legal']['eyebrow'], $title, $intro );
	?>
	<section class="py-16">
		<div class="container-page max-w-3xl space-y-4">
			<?php if ( 'en' !== eea_locale() ) : ?><p class="rounded-2xl bg-surface p-4 text-sm text-muted"><?php eea_e( $t['legal']['englishOnly'] ); ?></p><?php endif; ?>
			<p class="rounded-2xl bg-amber-50 p-4 text-sm text-amber-900 ring-1 ring-amber-300/60"><?php eea_e( $t['legal']['draft'] ); ?></p>
			<div class="prose-eea mt-8">
				<?php foreach ( $sections as $s ) : ?>
					<div><h2><?php eea_e( $s['h'] ); ?></h2><?php foreach ( $s['p'] as $x ) : ?><p><?php eea_e( $x ); ?></p><?php endforeach; ?></div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
	get_footer();
}
