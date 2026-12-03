<?php
/** Site footer. Contact details appear only once staff have entered them in EEA › Settings. */
defined( 'ABSPATH' ) || exit;
$t      = eea_t();
$f      = $t['footer'];
$email  = eea_setting( 'contact_email' );
$phone  = eea_setting( 'contact_phone' );
$wa     = eea_setting( 'whatsapp' );
$addr   = eea_setting( 'address' );
$groups = array(
	array( $f['competitions'], array( array( $t['nav']['allCompetitions'], '/competitions' ), array( $t['nav']['olympiads'], '/olympiads' ), array( $t['nav']['extracurricular'], '/activities' ), array( $t['nav']['results'], '/results' ), array( $f['verify'], '/verify' ) ) ),
	array( $f['participate'], array( array( $f['forSchools'], '/schools' ), array( $f['forStudents'], '/students' ), array( $f['resources'], '/resources' ), array( $f['register'], '/register' ) ) ),
	array( $f['company'], array( array( $f['aboutUs'], '/about' ), array( $f['partners'], '/partners' ), array( $f['news'], '/news' ), array( $f['contact'], '/contact' ) ) ),
	array( $f['policies'], array( array( $f['privacy'], '/privacy' ), array( $f['terms'], '/terms' ), array( $f['refunds'], '/refunds' ) ) ),
);
?>
</main>
<footer class="bg-navy-900 text-navy-100">
	<div class="container-page grid gap-12 py-16 lg:grid-cols-[1.2fr_2fr]">
		<div>
			<div class="flex items-center gap-4">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/brand/eea-seal-white.svg' ); ?>" alt="" width="64" height="64">
				<p class="font-display text-lg leading-snug font-semibold text-white" lang="en">Educational Extracurricular<br>Activities</p>
			</div>
			<p class="mt-5 max-w-sm text-sm leading-relaxed text-navy-200"><?php eea_e( $f['about'] ); ?></p>
			<?php if ( $email || $phone || $wa || $addr ) : ?>
				<ul class="mt-6 space-y-2 text-sm">
					<?php if ( $email ) : ?><li class="flex items-center gap-2"><?php echo eea_icon( 'mail', 'size-4 text-gold' ); // phpcs:ignore ?><a href="mailto:<?php echo esc_attr( $email ); ?>" class="hover:text-white"><?php eea_e( $email ); ?></a></li><?php endif; ?>
					<?php if ( $phone ) : ?><li class="flex items-center gap-2"><?php echo eea_icon( 'phone', 'size-4 text-gold' ); // phpcs:ignore ?><a href="tel:<?php echo esc_attr( preg_replace( '/\s/', '', $phone ) ); ?>" dir="ltr" class="hover:text-white"><?php eea_e( $phone ); ?></a></li><?php endif; ?>
					<?php if ( $wa ) : ?><li class="flex items-center gap-2"><?php echo eea_icon( 'message-circle', 'size-4 text-gold' ); // phpcs:ignore ?><a href="<?php echo esc_url( 'https://wa.me/' . preg_replace( '/\D/', '', $wa ) ); ?>" class="hover:text-white">WhatsApp</a></li><?php endif; ?>
					<?php if ( $addr ) : ?><li class="flex items-start gap-2"><?php echo eea_icon( 'map-pin', 'mt-0.5 size-4 text-gold' ); // phpcs:ignore ?><span><?php eea_e( $addr ); ?></span></li><?php endif; ?>
				</ul>
			<?php endif; ?>
		</div>
		<div class="grid grid-cols-2 gap-8 sm:grid-cols-4">
			<?php foreach ( $groups as $g ) : ?>
				<div>
					<h2 class="font-display text-sm font-semibold tracking-wide text-white"><?php eea_e( $g[0] ); ?></h2>
					<ul class="mt-4 space-y-2.5 text-sm">
						<?php foreach ( $g[1] as $l ) : ?><li><a href="<?php echo esc_url( eea_href( $l[1] ) ); ?>" class="text-navy-200 hover:text-white"><?php eea_e( $l[0] ); ?></a></li><?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<div class="border-t border-white/10">
		<div class="container-page flex flex-col gap-2 py-6 text-xs text-navy-200 sm:flex-row sm:items-center sm:justify-between">
			<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php eea_e( eea_setting( 'legal_name' ) ); ?> <?php eea_e( $f['rights'] ); ?></p>
			<a href="<?php echo esc_url( eea_href( '/verify' ) ); ?>" class="hover:text-white"><?php eea_e( $f['verify'] ); ?></a>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
