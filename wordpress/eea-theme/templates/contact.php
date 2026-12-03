<?php
/** Contact: the form, plus whichever contact details have been set in EEA → Settings. */
defined( 'ABSPATH' ) || exit;
$t = eea_t();
$p = $t['contact'];
$f = $p['form'];
$state = eea_form_state( 'contact' );
$email = eea_setting( 'contact_email' );
$phone = eea_setting( 'contact_phone' );
$wa    = eea_setting( 'whatsapp' );
$addr  = eea_setting( 'address' );
$channels = array_filter(
	array(
		$email ? array( 'mail', $p['email'], $email, 'mailto:' . $email ) : null,
		$phone ? array( 'phone', $p['phone'], $phone, 'tel:' . preg_replace( '/\s/', '', $phone ) ) : null,
		$wa ? array( 'message-circle', $p['whatsapp'], $wa, 'https://wa.me/' . preg_replace( '/\D/', '', $wa ) ) : null,
		$addr ? array( 'map-pin', $p['office'], $addr, '' ) : null,
	)
);
get_header();
eea_page_hero( $p['eyebrow'], $p['title'], $p['intro'] );
?>
<section class="py-16">
	<div class="container-page grid gap-10 lg:grid-cols-[1.4fr_1fr]">
		<div id="form" class="relative scroll-mt-24 rounded-[1.75rem] border border-line p-6 sm:p-10">
			<?php if ( $state['sent'] ) : eea_sent_panel( $f['sentTitle'], $f['sent'] ); else : ?>
				<h2 class="text-2xl font-bold"><?php eea_e( $p['formTitle'] ); ?></h2>
				<p class="mt-2 mb-8 text-muted"><?php eea_e( $p['formIntro'] ); ?></p>
				<form method="post" action="#form" class="space-y-5" novalidate>
					<?php eea_form_fields( 'contact' ); eea_form_message( 'contact' ); ?>
					<div class="grid gap-5 sm:grid-cols-2">
						<?php
						eea_field( 'contact', 'name', $f['name'], array( 'autocomplete' => 'name', 'required' => true, 'maxlength' => 120 ) );
						eea_field( 'contact', 'email', $f['email'], array( 'type' => 'email', 'autocomplete' => 'email', 'required' => true ) );
						eea_field( 'contact', 'phone', $f['phone'], array( 'type' => 'tel', 'autocomplete' => 'tel' ) );
						eea_radio_chips( 'contact', 'audience', $f['iAm'], array( 'parent', 'school', 'student', 'other' ), $f['audiences'] );
						?>
					</div>
					<?php eea_field( 'contact', 'subject', $f['subject'], array( 'required' => true, 'maxlength' => 160 ) ); ?>
					<?php eea_textarea( 'contact', 'message', $f['message'], 6, array( 'required' => true, 'maxlength' => 4000 ) ); ?>
					<p class="text-xs text-muted"><?php eea_e( $f['privacy'] ); ?> <a href="<?php echo esc_url( eea_href( '/privacy' ) ); ?>" class="underline"><?php eea_e( $f['privacyLink'] ); ?></a>.</p>
					<?php eea_submit( $f['send'], $f['sending'], 'gold', 'sm:w-auto' ); ?>
				</form>
			<?php endif; ?>
		</div>
		<div class="space-y-4">
			<?php if ( $channels ) : foreach ( $channels as $c ) : ?>
				<div class="rounded-[var(--radius-card)] border border-line p-6">
					<?php echo eea_icon( $c[0], 'size-7 text-gold' ); // phpcs:ignore ?>
					<p class="mt-4 text-sm text-muted"><?php eea_e( $c[1] ); ?></p>
					<?php if ( $c[3] ) : ?><a href="<?php echo esc_url( $c[3] ); ?>" dir="ltr" class="mt-1 block font-semibold break-words text-navy-900 hover:text-navy-600"><?php eea_e( $c[2] ); ?></a>
					<?php else : ?><p class="mt-1 font-semibold text-navy-900"><?php eea_e( $c[2] ); ?></p><?php endif; ?>
				</div>
			<?php endforeach; else : ?>
				<div class="rounded-[var(--radius-card)] bg-surface p-6 text-sm text-muted"><?php eea_e( $p['noChannels'] ); ?></div>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
get_footer();
