<?php
/** News: ordinary WordPress posts, newest first. Posts are written in English in wp-admin. */
defined( 'ABSPATH' ) || exit;
$t     = eea_t();
$p     = $t['news'];
$paged = max( 1, (int) get_query_var( 'paged' ) );
$q     = new WP_Query( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 12, 'paged' => $paged ) );
get_header();
eea_page_hero( $p['eyebrow'], $p['title'], $p['intro'] );
?>
<section class="py-16">
	<div class="container-page">
		<?php if ( ! $q->have_posts() ) : eea_notice( $p['emptyTitle'], $p['empty'] ); else : ?>
			<ul class="grid gap-6 md:grid-cols-3">
				<?php while ( $q->have_posts() ) : $q->the_post(); ?>
					<li><a href="<?php echo esc_url( eea_href( '/news/' . get_post_field( 'post_name' ) ) ); ?>" class="block h-full rounded-[var(--radius-card)] border border-line p-6 hover:border-navy-200">
						<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'medium_large', array( 'class' => 'mb-4 aspect-[16/9] w-full rounded-xl object-cover', 'alt' => '' ) ); } ?>
						<p class="text-xs text-muted"><?php eea_e( eea_date( get_the_date( 'Y-m-d' ) ) ); ?></p>
						<h2 class="mt-2 text-lg font-semibold" lang="en"><?php eea_e( get_the_title() ); ?></h2>
						<p class="mt-2 text-muted" lang="en"><?php eea_e( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
					</a></li>
				<?php endwhile; wp_reset_postdata(); ?>
			</ul>
			<?php if ( $q->max_num_pages > 1 ) : ?>
				<nav class="mt-10 flex justify-between text-sm font-semibold text-navy-600" aria-label="Pagination">
					<span><?php if ( $paged > 1 ) : ?><a href="<?php echo esc_url( eea_href( $paged > 2 ? '/news/page/' . ( $paged - 1 ) : '/news' ) ); ?>">←</a><?php endif; ?></span>
					<span><?php if ( $paged < $q->max_num_pages ) : ?><a href="<?php echo esc_url( eea_href( '/news/page/' . ( $paged + 1 ) ) ); ?>">→</a><?php endif; ?></span>
				</nav>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
