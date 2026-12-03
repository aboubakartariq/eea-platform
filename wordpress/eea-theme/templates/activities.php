<?php
/** Published competitions of one kind. */
defined( 'ABSPATH' ) || exit;
$t     = eea_t();
$p     = $t['activities'];
$items = array_filter( eea_published_competitions(), fn( $c ) => 'activity' === $c['kind'] );
get_header();
eea_page_hero( $p['eyebrow'], $p['title'], $p['intro'] );
?>
<section class="bg-surface py-14 sm:py-16">
	<div class="container-page">
		<?php if ( $items ) : ?>
			<ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3"><?php foreach ( $items as $c ) : ?><li><?php eea_competition_card( $c ); ?></li><?php endforeach; ?></ul>
		<?php else : eea_notice( $p['emptyTitle'], $p['empty'] ); endif; ?>
	</div>
</section>
<?php
get_footer();
