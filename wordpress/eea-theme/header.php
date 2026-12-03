<?php
/** Site header: logo, five-item menu, language menu, register button, mobile menu. */
defined( 'ABSPATH' ) || exit;
$t = eea_t();
$nav = array(
	array(
		'label'    => $t['nav']['competitions'],
		'href'     => eea_href( '/competitions' ),
		'children' => array(
			array( $t['nav']['allCompetitions'], eea_href( '/competitions' ), $t['nav']['allCompetitionsHint'] ),
			array( $t['nav']['olympiads'], eea_href( '/olympiads' ), $t['nav']['olympiadsHint'] ),
			array( $t['nav']['extracurricular'], eea_href( '/activities' ), $t['nav']['extracurricularHint'] ),
			array( $t['nav']['resources'], eea_href( '/resources' ), $t['resources']['title'] ),
		),
	),
	array( 'label' => $t['nav']['schools'], 'href' => eea_href( '/schools' ) ),
	array( 'label' => $t['nav']['students'], 'href' => eea_href( '/students' ) ),
	array( 'label' => $t['nav']['results'], 'href' => eea_href( '/results' ) ),
	array(
		'label'    => $t['nav']['about'],
		'href'     => eea_href( '/about' ),
		'children' => array(
			array( $t['footer']['aboutUs'], eea_href( '/about' ), $t['about']['valuesTitle'] ),
			array( $t['nav']['news'], eea_href( '/news' ), $t['news']['title'] ),
			array( $t['nav']['partners'], eea_href( '/partners' ), $t['nav']['partnersHint'] ),
			array( $t['nav']['contact'], eea_href( '/contact' ), $t['contact']['title'] ),
		),
	),
);
$current = eea_locale_info();
$path    = eea_current_path();
$langs   = function ( bool $full ) use ( $current, $path, $t ) {
	?>
	<div class="relative" data-lang-menu>
		<button type="button" aria-expanded="false" aria-haspopup="true" aria-label="<?php echo esc_attr( $t['common']['language'] . ': ' . $current['name'] ); ?>"
			class="flex h-11 items-center gap-2 rounded-full px-3 text-sm font-medium whitespace-nowrap text-navy-800 hover:bg-navy-50">
			<?php echo eea_icon( 'globe', 'size-5' ); // phpcs:ignore ?>
			<span class="<?php echo $full ? '' : 'hidden xl:inline'; ?>"><?php eea_e( $current['name'] ); ?></span>
			<?php if ( ! $full ) : ?><span class="font-semibold uppercase xl:hidden"><?php eea_e( $current['code'] ); ?></span><?php endif; ?>
		</button>
		<ul hidden class="<?php echo esc_attr( eea_cn( 'absolute top-full z-50 mt-2 w-52 rounded-2xl border border-line bg-white p-2 shadow-xl shadow-navy-900/10', $full ? 'start-0' : 'end-0' ) ); ?>">
			<?php foreach ( eea_locales() as $l ) : $is = $l['code'] === $current['code']; ?>
				<li>
					<a href="<?php echo esc_url( eea_href( $path, $l['code'] ) ); ?>" hreflang="<?php echo esc_attr( $l['code'] ); ?>" lang="<?php echo esc_attr( $l['code'] ); ?>" data-lang="<?php echo esc_attr( $l['code'] ); ?>"
						<?php echo $is ? 'aria-current="true"' : ''; ?> class="flex items-center justify-between rounded-xl px-4 py-2.5 text-sm hover:bg-surface">
						<span class="<?php echo $is ? 'font-semibold text-navy-900' : 'text-ink'; ?>"><?php eea_e( $l['name'] ); ?></span>
						<?php if ( $is ) { echo eea_icon( 'check', 'size-4 text-brand-blue' ); } // phpcs:ignore ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
};
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'flex min-h-dvh flex-col' ); ?>>
<?php wp_body_open(); ?>
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:start-3 focus:z-50 focus:rounded-full focus:bg-navy-600 focus:px-4 focus:py-2 focus:text-white"><?php eea_e( $t['common']['skip'] ); ?></a>
<?php if ( '1' === eea_setting( 'preview_notice' ) ) : ?>
	<div class="bg-amber-50 text-center text-xs font-medium text-amber-900"><p class="container-page py-2"><?php eea_e( $t['common']['preview'] ); ?></p></div>
<?php endif; ?>
<header class="sticky top-0 z-40 border-b border-transparent bg-white/90 backdrop-blur-md transition-shadow data-[scrolled]:border-line data-[scrolled]:shadow-[0_6px_24px_-12px_rgba(20,22,74,0.18)]" data-header>
	<div class="container-page flex h-18 items-center justify-between gap-6">
		<a href="<?php echo esc_url( eea_href( '/' ) ); ?>" class="flex items-center gap-3" aria-label="<?php echo esc_attr( 'Educational Extracurricular Activities, ' . $t['common']['home'] ); ?>">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/brand/eea-seal.svg' ); ?>" alt="" width="46" height="46">
			<span class="hidden leading-tight sm:block">
				<span class="block font-display text-[15px] font-bold tracking-wide text-navy-800">EEA</span>
				<span class="block text-[11px] font-medium whitespace-nowrap text-muted" lang="en">Educational Extracurricular Activities</span>
			</span>
		</a>
		<nav aria-label="Main" class="hidden lg:block">
			<ul class="flex items-center gap-1">
				<?php foreach ( $nav as $item ) : ?>
					<?php if ( ! empty( $item['children'] ) ) : ?>
						<li class="group relative">
							<a href="<?php echo esc_url( $item['href'] ); ?>" class="flex items-center gap-1 rounded-full px-3 py-2 text-sm font-medium whitespace-nowrap text-ink hover:bg-navy-50 hover:text-navy-700"><?php eea_e( $item['label'] ); ?><?php echo eea_icon( 'chevron-down', 'size-4 transition-transform group-hover:rotate-180 group-focus-within:rotate-180' ); // phpcs:ignore ?></a>
							<div class="invisible absolute top-full start-0 pt-2 opacity-0 transition-all duration-150 group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">
								<ul class="w-72 rounded-2xl border border-line bg-white p-2 shadow-xl shadow-navy-900/10">
									<?php foreach ( $item['children'] as $c ) : ?>
										<li><a href="<?php echo esc_url( $c[1] ); ?>" class="block rounded-xl px-4 py-3 hover:bg-surface"><span class="block text-sm font-semibold text-navy-900"><?php eea_e( $c[0] ); ?></span><span class="block text-xs text-muted"><?php eea_e( $c[2] ); ?></span></a></li>
									<?php endforeach; ?>
								</ul>
							</div>
						</li>
					<?php else : ?>
						<li><a href="<?php echo esc_url( $item['href'] ); ?>" class="rounded-full px-3 py-2 text-sm font-medium whitespace-nowrap text-ink hover:bg-navy-50 hover:text-navy-700"><?php eea_e( $item['label'] ); ?></a></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		</nav>
		<div class="flex items-center gap-1">
			<div class="hidden sm:block"><?php $langs( false ); ?></div>
			<a href="<?php echo esc_url( eea_href( '/register' ) ); ?>" class="<?php echo esc_attr( eea_button_class( 'gold', 'md', 'hidden sm:inline-flex' ) ); ?>"><?php eea_e( $t['common']['registerNow'] ); ?></a>
			<button type="button" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="<?php echo esc_attr( $t['common']['openMenu'] ); ?>" data-label-open="<?php echo esc_attr( $t['common']['openMenu'] ); ?>" data-label-close="<?php echo esc_attr( $t['common']['closeMenu'] ); ?>"
				class="grid size-11 place-items-center rounded-full text-navy-800 hover:bg-navy-50 lg:hidden">
				<span data-icon-open><?php echo eea_icon( 'menu', 'size-6' ); // phpcs:ignore ?></span><span data-icon-close hidden><?php echo eea_icon( 'x', 'size-6' ); // phpcs:ignore ?></span>
			</button>
		</div>
	</div>
	<div id="mobile-menu" hidden class="fixed inset-x-0 top-18 bottom-0 z-40 overflow-y-auto bg-white px-5 pb-10 lg:hidden">
		<nav aria-label="Mobile">
			<ul class="divide-y divide-line">
				<?php foreach ( $nav as $item ) :
					$items = ! empty( $item['children'] ) ? $item['children'] : array( array( $item['label'], $item['href'] ) );
					foreach ( $items as $c ) : ?>
						<li><a href="<?php echo esc_url( $c[1] ); ?>" class="block py-4 text-lg font-semibold text-navy-900"><?php eea_e( $c[0] ); ?></a></li>
					<?php endforeach; endforeach; ?>
			</ul>
			<a href="<?php echo esc_url( eea_href( '/register' ) ); ?>" class="<?php echo esc_attr( eea_button_class( 'gold', 'lg', 'mt-6 w-full' ) ); ?>"><?php eea_e( $t['common']['registerNow'] ); ?></a>
			<div class="mt-6"><?php $langs( true ); ?></div>
		</nav>
	</div>
</header>
<main id="main" class="flex-1">
