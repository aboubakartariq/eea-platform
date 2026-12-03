<?php
/** School sign-up: school details plus the coordinator's account. EEA checks and approves it. */
defined( 'ABSPATH' ) || exit;
$t     = eea_t();
$p     = $t['schoolSignup'];
$f     = $p['form'];
$form  = 'register-school';
$state = eea_form_state( $form );
get_header();
eea_page_hero( $p['eyebrow'], $p['title'], $p['intro'] );
?>
<section class="py-14">
	<div class="container-page grid gap-10 lg:grid-cols-[1.6fr_1fr]">
		<div id="form" class="relative scroll-mt-24 rounded-[1.75rem] border border-line p-6 sm:p-10">
			<?php if ( $state['sent'] ) : ?>
				<div class="py-6 text-center" role="status">
					<?php echo eea_icon( 'circle-check', 'mx-auto size-12 text-emerald-600' ); // phpcs:ignore ?>
					<h2 class="mt-4 text-2xl font-bold"><?php eea_e( $f['doneTitle'] ); ?></h2>
					<p class="mx-auto mt-2 max-w-md text-muted"><?php eea_e( $f['done'] ); ?></p>
					<a href="<?php echo esc_url( eea_href( '/' ) ); ?>" class="mt-6 inline-block font-semibold text-navy-600 underline underline-offset-4"><?php eea_e( $f['backHome'] ); ?></a>
				</div>
			<?php else : ?>
				<form method="post" action="#form" class="space-y-8" novalidate>
					<?php eea_form_fields( $form ); eea_form_message( $form ); ?>
					<fieldset class="space-y-5">
						<legend class="text-lg font-bold text-navy-900"><?php eea_e( $f['school'] ); ?></legend>
						<div class="grid gap-5 sm:grid-cols-2">
							<div class="sm:col-span-2"><?php eea_field( $form, 'schoolName', $f['schoolName'], array( 'required' => true, 'maxlength' => 200 ) ); ?></div>
							<?php
							eea_field( $form, 'principalName', $f['principal'], array( 'required' => true, 'maxlength' => 120 ) );
							eea_field( $form, 'officialEmail', $f['officialEmail'], array( 'type' => 'email', 'required' => true ) );
							eea_field( $form, 'schoolPhone', $f['schoolPhone'], array( 'type' => 'tel', 'required' => true ) );
							eea_field( $form, 'city', $f['city'], array( 'required' => true, 'autocomplete' => 'address-level2', 'maxlength' => 80 ) );
							?>
							<div class="sm:col-span-2"><?php eea_field( $form, 'address', $f['address'], array( 'required' => true, 'autocomplete' => 'street-address', 'maxlength' => 400 ) ); ?></div>
						</div>
					</fieldset>
					<fieldset class="space-y-5">
						<legend class="text-lg font-bold text-navy-900"><?php eea_e( $f['coordinator'] ); ?></legend>
						<p class="text-sm text-muted"><?php eea_e( $f['coordinatorHint'] ); ?></p>
						<div class="grid gap-5 sm:grid-cols-2">
							<?php
							eea_field( $form, 'coordinatorName', $f['fullName'], array( 'required' => true, 'autocomplete' => 'name', 'maxlength' => 120 ) );
							eea_field( $form, 'coordinatorPhone', $f['mobile'], array( 'type' => 'tel', 'required' => true, 'autocomplete' => 'tel' ) );
							?>
							<div class="sm:col-span-2"><?php eea_field( $form, 'coordinatorEmail', $f['emailSignIn'], array( 'type' => 'email', 'required' => true, 'autocomplete' => 'email' ) ); ?></div>
							<?php
							eea_field( $form, 'password', $f['password'], array( 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password' ), $f['passwordHint'] );
							eea_field( $form, 'confirm', $f['confirm'], array( 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password' ) );
							?>
						</div>
					</fieldset>
					<?php eea_consent( $form, $f ); ?>
					<?php eea_submit( $f['submit'], $f['submitting'], 'gold', 'sm:w-auto' ); ?>
				</form>
			<?php endif; ?>
		</div>
		<aside class="space-y-4 text-sm">
			<div class="rounded-[var(--radius-card)] bg-surface p-6">
				<h2 class="text-base font-semibold"><?php eea_e( $p['nextTitle'] ); ?></h2>
				<ol class="mt-3 list-decimal space-y-2 ps-5 text-muted"><?php foreach ( $p['next'] as $n ) : ?><li><?php eea_e( $n ); ?></li><?php endforeach; ?></ol>
			</div>
			<p class="px-2 text-muted"><?php eea_e( $p['already'] ); ?> <a href="<?php echo esc_url( wp_login_url() ); ?>" class="font-semibold text-navy-600 underline underline-offset-4"><?php eea_e( $t['common']['signIn'] ); ?></a></p>
			<p class="px-2 text-xs text-muted"><?php eea_e( $t['common']['portalsEnglish'] ); ?></p>
		</aside>
	</div>
</section>
<?php
get_footer();
