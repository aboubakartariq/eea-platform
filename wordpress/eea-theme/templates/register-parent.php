<?php
/** Parent account, for entering a child on their own (online exams). */
defined( 'ABSPATH' ) || exit;
$t    = eea_t();
$p    = $t['parentSignup'];
$f    = $p['form'];
$form = 'register-parent';
get_header();
eea_page_hero( $p['eyebrow'], $p['title'], $p['intro'] );
?>
<section class="py-14">
	<div class="container-page grid gap-10 lg:grid-cols-[1.4fr_1fr]">
		<div id="form" class="relative scroll-mt-24 rounded-[1.75rem] border border-line p-6 sm:p-10">
			<form method="post" action="#form" class="space-y-5" novalidate>
				<?php eea_form_fields( $form ); eea_form_message( $form ); ?>
				<div class="grid gap-5 sm:grid-cols-2">
					<div class="sm:col-span-2"><?php eea_field( $form, 'name', $f['name'], array( 'required' => true, 'autocomplete' => 'name', 'maxlength' => 120 ) ); ?></div>
					<?php
					eea_field( $form, 'email', $f['email'], array( 'type' => 'email', 'required' => true, 'autocomplete' => 'email' ) );
					eea_field( $form, 'phone', $f['mobile'], array( 'type' => 'tel', 'required' => true, 'autocomplete' => 'tel' ), $f['mobileHint'] );
					eea_field( $form, 'password', $f['password'], array( 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password' ), $f['passwordHint'] );
					eea_field( $form, 'confirm', $f['confirm'], array( 'type' => 'password', 'required' => true, 'autocomplete' => 'new-password' ) );
					?>
				</div>
				<?php eea_consent( $form, $f ); ?>
				<?php eea_submit( $f['submit'], $f['submitting'], 'gold', 'sm:w-auto' ); ?>
			</form>
		</div>
		<aside class="space-y-4 text-sm">
			<div class="rounded-[var(--radius-card)] bg-surface p-6">
				<h2 class="text-base font-semibold"><?php eea_e( $p['afterTitle'] ); ?></h2>
				<ul class="mt-3 list-disc space-y-2 ps-5 text-muted"><?php foreach ( $p['after'] as $n ) : ?><li><?php eea_e( $n ); ?></li><?php endforeach; ?></ul>
			</div>
			<p class="px-2 text-muted"><?php eea_e( $p['already'] ); ?> <a href="<?php echo esc_url( wp_login_url() ); ?>" class="font-semibold text-navy-600 underline underline-offset-4"><?php eea_e( $t['common']['signIn'] ); ?></a></p>
			<p class="px-2 text-xs text-muted"><?php eea_e( $t['common']['feesInPkr'] . ' ' . $t['common']['portalsEnglish'] ); ?></p>
		</aside>
	</div>
</section>
<?php
get_footer();
