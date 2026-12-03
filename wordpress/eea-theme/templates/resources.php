<?php
/** Learning resources: syllabus links per competition; sample papers to follow. */
defined( 'ABSPATH' ) || exit;
$t = eea_t();
$p = $t['resources'];
get_header();
eea_page_hero( $p['eyebrow'], $p['title'], $p['intro'] );
?>
<section class="py-16">
	<div class="container-page space-y-10">
		<div class="overflow-hidden rounded-[var(--radius-card)] border border-line">
			<table class="w-full text-start text-sm">
				<thead class="bg-surface text-xs text-muted"><tr>
					<th scope="col" class="p-4 text-start font-semibold"><?php eea_e( $p['competition'] ); ?></th>
					<th scope="col" class="hidden p-4 text-start font-semibold sm:table-cell"><?php eea_e( $p['grades'] ); ?></th>
					<th scope="col" class="p-4 text-start font-semibold"><?php eea_e( $p['syllabus'] ); ?></th>
					<th scope="col" class="hidden p-4 text-start font-semibold md:table-cell"><?php eea_e( $p['samples'] ); ?></th>
				</tr></thead>
				<tbody class="divide-y divide-line">
					<?php foreach ( eea_published_competitions() as $c ) : ?>
						<tr>
							<td class="p-4"><div class="flex items-center gap-3"><?php echo eea_competition_icon( $c, 'size-10 rounded-xl' ); // phpcs:ignore ?><span class="font-semibold text-navy-900"><?php eea_e( eea_competition_text( $c )['name'] ); ?></span></div></td>
							<td class="hidden p-4 text-muted sm:table-cell"><?php eea_e( eea_grades_label( $c['grade_from'], $c['grade_to'] ) ); ?></td>
							<td class="p-4"><a href="<?php echo esc_url( eea_href( '/competitions/' . $c['slug'] ) . '#syllabus' ); ?>" class="font-semibold text-navy-600 hover:underline"><?php eea_e( $p['view'] ); ?></a></td>
							<td class="hidden p-4 text-muted md:table-cell"><?php eea_e( $p['samplesSoon'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
		<?php eea_notice( $p['noteTitle'], $p['note'] ); ?>
	</div>
</section>
<?php
get_footer();
