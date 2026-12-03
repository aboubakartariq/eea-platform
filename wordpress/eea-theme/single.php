<?php
/** One news post. */
defined( 'ABSPATH' ) || exit;
$t = eea_t();
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<article class="py-14 sm:py-20">
		<div class="container-page max-w-3xl">
			<nav aria-label="Breadcrumb" class="text-sm text-muted"><a href="<?php echo esc_url( eea_href( '/news' ) ); ?>" class="hover:text-navy-700"><?php eea_e( $t['nav']['news'] ?? $t['news']['title'] ); ?></a></nav>
			<p class="mt-6 text-sm text-muted"><?php eea_e( eea_date( get_the_date( 'Y-m-d' ) ) ); ?></p>
			<h1 class="mt-2 text-4xl font-bold sm:text-5xl" lang="en"><?php eea_e( get_the_title() ); ?></h1>
			<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'class' => 'mt-8 w-full rounded-[var(--radius-card)]' ) ); } ?>
			<div class="prose-eea mt-8" lang="en"><?php the_content(); ?></div>
		</div>
	</article>
	<?php
endwhile;
get_footer();
