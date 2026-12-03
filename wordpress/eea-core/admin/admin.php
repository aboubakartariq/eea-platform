<?php
/**
 * Staff screens in wp-admin: dashboard, competitions, schools, enquiries, audit log, settings.
 * Every change goes through admin-post.php with a nonce and a capability check, and is written to the audit log.
 */
defined( 'ABSPATH' ) || exit;

const EEA_ADMIN_SLUG = 'eea';

add_action(
	'admin_menu',
	function () {
		$pending = (int) $GLOBALS['wpdb']->get_var( 'SELECT COUNT(*) FROM ' . eea_table( 'schools' ) . " WHERE status = 'pending'" );
		$badge   = $pending ? ' <span class="awaiting-mod">' . $pending . '</span>' : '';
		add_menu_page( 'EEA', 'EEA' . $badge, 'eea_dashboard_view', EEA_ADMIN_SLUG, 'eea_admin_dashboard', 'dashicons-awards', 3 );
		add_submenu_page( EEA_ADMIN_SLUG, eea_tr( 'Dashboard' ), eea_tr( 'Dashboard' ), 'eea_dashboard_view', EEA_ADMIN_SLUG, 'eea_admin_dashboard' );
		add_submenu_page( EEA_ADMIN_SLUG, eea_tr( 'Competitions' ), eea_tr( 'Competitions' ), 'eea_competitions_view', 'eea-competitions', 'eea_admin_competitions' );
		add_submenu_page( EEA_ADMIN_SLUG, eea_tr( 'Schools' ), eea_tr( 'Schools' ) . $badge, 'eea_schools_view', 'eea-schools', 'eea_admin_schools' );
		add_submenu_page( EEA_ADMIN_SLUG, eea_tr( 'Enquiries' ), eea_tr( 'Enquiries' ), 'eea_enquiries_view', 'eea-enquiries', 'eea_admin_enquiries' );
		add_submenu_page( EEA_ADMIN_SLUG, eea_tr( 'Audit log' ), eea_tr( 'Audit log' ), 'eea_audit_view', 'eea-audit', 'eea_admin_audit' );
		add_submenu_page( EEA_ADMIN_SLUG, eea_tr( 'Settings' ), eea_tr( 'Settings' ), 'manage_options', 'eea-settings', 'eea_admin_settings' );
	}
);

/* ------------------------------------------------------------------ Shared bits */

function eea_admin_url( string $page, array $args = array() ): string {
	return add_query_arg( array_merge( array( 'page' => $page ), $args ), admin_url( 'admin.php' ) );
}

/** Redirect back with a one-time notice. */
function eea_admin_back( string $page, array $args, string $notice, string $type = 'success' ): void {
	set_transient( 'eea_notice_' . get_current_user_id(), array( $type, $notice ), 60 );
	wp_safe_redirect( eea_admin_url( $page, $args ) );
	exit;
}

add_action(
	'admin_notices',
	function () {
		$key = 'eea_notice_' . get_current_user_id();
		$n   = get_transient( $key );
		if ( $n ) {
			delete_transient( $key );
			printf( '<div class="notice notice-%s is-dismissible"><p>%s</p></div>', esc_attr( $n[0] ), esc_html( eea_msg( $n[1] ) ) );
		}
	}
);

/** Guard for admin-post handlers. */
function eea_admin_guard( string $cap, string $nonce ): void {
	if ( ! current_user_can( $cap ) ) {
		wp_die( esc_html( eea_tr( "You're not allowed to do that." ) ), 403 );
	}
	check_admin_referer( $nonce );
}

function eea_status_pill( string $status ): string {
	$colors = array(
		'published' => '#00a32a', 'approved' => '#00a32a', 'handled' => '#646970',
		'pending'   => '#dba617', 'new' => '#dba617', 'draft' => '#646970',
		'rejected'  => '#d63638', 'suspended' => '#d63638', 'archived' => '#646970',
	);
	$c = $colors[ $status ] ?? '#646970';
	return '<span style="display:inline-block;padding:2px 8px;border-radius:10px;font-size:12px;font-weight:600;color:#fff;background:' . esc_attr( $c ) . '">' . esc_html( eea_tr( ucfirst( $status ) ) ) . '</span>';
}

function eea_admin_pager( int $total, int $per, int $paged, string $page, array $args = array() ): void {
	$pages = (int) ceil( $total / $per );
	if ( $pages < 2 ) {
		return;
	}
	echo '<div class="tablenav"><div class="tablenav-pages">';
	echo wp_kses_post( paginate_links( array( 'base' => eea_admin_url( $page, $args ) . '%_%', 'format' => '&paged=%#%', 'current' => $paged, 'total' => $pages ) ) );
	echo '</div></div>';
}

/* ------------------------------------------------------------------ Dashboard */

function eea_admin_dashboard(): void {
	global $wpdb;
	$count = fn( string $table, string $where ) => (int) $wpdb->get_var( 'SELECT COUNT(*) FROM ' . eea_table( $table ) . " WHERE $where" );
	$cards = array(
		array( eea_tr( 'Schools waiting for approval' ), $count( 'schools', "status = 'pending'" ), eea_admin_url( 'eea-schools', array( 'status' => 'pending' ) ), 'eea_schools_view' ),
		array( eea_tr( 'Approved schools' ), $count( 'schools', "status = 'approved'" ), eea_admin_url( 'eea-schools', array( 'status' => 'approved' ) ), 'eea_schools_view' ),
		array( eea_tr( 'New enquiries' ), $count( 'enquiries', "status = 'new'" ), eea_admin_url( 'eea-enquiries' ), 'eea_enquiries_view' ),
		array( eea_tr( 'Published competitions' ), $count( 'competitions', "status = 'published'" ), eea_admin_url( 'eea-competitions' ), 'eea_competitions_view' ),
	);
	?>
	<div class="wrap">
		<h1><?php echo esc_html( eea_tr( 'Dashboard' ) ); ?></h1>
		<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px;margin-top:16px">
			<?php foreach ( $cards as $c ) : if ( ! current_user_can( $c[3] ) ) { continue; } ?>
				<a href="<?php echo esc_url( $c[2] ); ?>" class="card" style="margin:0;text-decoration:none;padding:16px 20px">
					<div style="font-size:32px;font-weight:700;color:#1d2327"><?php echo (int) $c[1]; ?></div>
					<div style="color:#50575e;margin-top:4px"><?php echo esc_html( $c[0] ); ?></div>
				</a>
			<?php endforeach; ?>
		</div>
		<p style="margin-top:24px;color:#50575e"><?php echo esc_html( eea_tr( 'Exams, registrations, payments, results and certificates arrive in the next stages of the WordPress version.' ) ); ?></p>
	</div>
	<?php
}

/* ------------------------------------------------------------------ Competitions */

function eea_admin_competitions(): void {
	global $wpdb;
	$id = sanitize_text_field( wp_unslash( $_GET['edit'] ?? '' ) );
	if ( $id ) {
		eea_admin_competition_form( 'new' === $id ? null : eea_get_competition( $id ) );
		return;
	}
	$rows = $wpdb->get_results( 'SELECT * FROM ' . eea_table( 'competitions' ) . ' ORDER BY sort_order, name', ARRAY_A );
	$can  = current_user_can( 'eea_competitions_edit' );
	?>
	<div class="wrap">
		<h1 class="wp-heading-inline"><?php echo esc_html( eea_tr( 'Competitions' ) ); ?></h1>
		<?php if ( $can ) : ?><a href="<?php echo esc_url( eea_admin_url( 'eea-competitions', array( 'edit' => 'new' ) ) ); ?>" class="page-title-action"><?php echo esc_html( eea_tr( 'Add competition' ) ); ?></a><?php endif; ?>
		<hr class="wp-header-end">
		<table class="widefat striped" style="margin-top:12px">
			<thead><tr><th><?php echo esc_html( eea_tr( 'Name' ) ); ?></th><th><?php echo esc_html( eea_tr( 'Code' ) ); ?></th><th><?php echo esc_html( eea_tr( 'Grades' ) ); ?></th><th><?php echo esc_html( eea_tr( 'Exam date' ) ); ?></th><th><?php echo esc_html( eea_tr( 'Fee (PKR)' ) ); ?></th><th><?php echo esc_html( eea_tr( 'Status' ) ); ?></th></tr></thead>
			<tbody>
				<?php foreach ( $rows as $r ) : $c = eea_competition_from_row( $r ); ?>
					<tr>
						<td><strong><a href="<?php echo esc_url( eea_admin_url( 'eea-competitions', array( 'edit' => $c['id'] ) ) ); ?>"><?php echo esc_html( $c['name'] ); ?></a></strong>
							<?php if ( 'published' === $c['status'] ) : ?><div class="row-actions"><a href="<?php echo esc_url( eea_href( '/competitions/' . $c['slug'], 'en' ) ); ?>" target="_blank"><?php echo esc_html( eea_tr( 'View' ) ); ?></a></div><?php endif; ?></td>
						<td><code><?php echo esc_html( $c['code'] ); ?></code></td>
						<td><?php echo esc_html( null === $c['grade_from'] ? '—' : ( $c['grade_from'] ?: 'KG' ) . '–' . $c['grade_to'] ); ?></td>
						<td><?php echo esc_html( $c['exam_date'] ?: '—' ); ?></td>
						<td><?php echo esc_html( null === $c['fee_pkr'] ? '—' : number_format( $c['fee_pkr'] ) ); ?></td>
						<td><?php echo eea_status_pill( $c['status'] ); // phpcs:ignore ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}

function eea_admin_competition_form( ?array $c ): void {
	if ( $c === null && isset( $_GET['edit'] ) && 'new' !== $_GET['edit'] ) {
		echo '<div class="wrap"><p>' . esc_html( eea_tr( 'Competition not found.' ) ) . '</p></div>';
		return;
	}
	$can     = current_user_can( 'eea_competitions_edit' );
	$publish = current_user_can( 'eea_competitions_publish' );
	$v       = get_transient( 'eea_form_' . get_current_user_id() ) ?: array();
	delete_transient( 'eea_form_' . get_current_user_id() );
	$val = function ( string $k, $default = '' ) use ( $c, $v ) {
		if ( array_key_exists( $k, $v ) ) {
			return $v[ $k ];
		}
		if ( 'content' === $k ) {
			return $c ? wp_json_encode( $c['content'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) : '{}';
		}
		if ( 'modes' === $k ) {
			return $c ? $c['modes'] : array( 'online', 'paper' );
		}
		return $c[ $k ] ?? $default;
	};
	$input = function ( string $name, string $label, string $type = 'text', array $extra = array() ) use ( $val, $can ) {
		$attrs = '';
		foreach ( $extra as $k => $x ) {
			$attrs .= ' ' . esc_attr( $k ) . '="' . esc_attr( (string) $x ) . '"';
		}
		printf(
			'<tr><th scope="row"><label for="c-%1$s">%2$s</label></th><td><input id="c-%1$s" name="%1$s" type="%3$s" value="%4$s" class="regular-text"%5$s%6$s></td></tr>',
			esc_attr( $name ), esc_html( $label ), esc_attr( $type ), esc_attr( (string) $val( $name ) ), $attrs, $can ? '' : ' disabled' // phpcs:ignore
		);
	};
	$select = function ( string $name, string $label, array $options ) use ( $val, $can ) {
		echo '<tr><th scope="row"><label for="c-' . esc_attr( $name ) . '">' . esc_html( $label ) . '</label></th><td><select id="c-' . esc_attr( $name ) . '" name="' . esc_attr( $name ) . '"' . ( $can ? '' : ' disabled' ) . '>';
		foreach ( $options as $k => $l ) {
			echo '<option value="' . esc_attr( (string) $k ) . '"' . selected( (string) $val( $name ), (string) $k, false ) . '>' . esc_html( $l ) . '</option>';
		}
		echo '</select></td></tr>';
	};
	$grades = array( '' => '—', 0 => 'KG' ) + array_combine( range( 1, 12 ), array_map( fn( $g ) => "Grade $g", range( 1, 12 ) ) );
	?>
	<div class="wrap">
		<h1><?php echo esc_html( $c ? $c['name'] : eea_tr( 'Add competition' ) ); ?></h1>
		<p><a href="<?php echo esc_url( eea_admin_url( 'eea-competitions' ) ); ?>">← <?php echo esc_html( eea_tr( 'Competitions' ) ); ?></a></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="eea_save_competition">
			<input type="hidden" name="id" value="<?php echo esc_attr( $c['id'] ?? '' ); ?>">
			<?php wp_nonce_field( 'eea_save_competition' ); ?>
			<table class="form-table" role="presentation"><tbody>
				<?php
				$input( 'name', eea_tr( 'Name' ), 'text', array( 'required' => 'required', 'maxlength' => 120 ) );
				$input( 'slug', eea_tr( 'Web address (slug)' ), 'text', array( 'required' => 'required', 'pattern' => '[a-z0-9-]{3,80}' ) );
				$input( 'code', eea_tr( 'Code (used in roll numbers)' ), 'text', array( 'required' => 'required', 'pattern' => '[A-Z]{2,8}' ) );
				$select( 'kind', eea_tr( 'Type' ), array( 'olympiad' => 'Olympiad', 'activity' => 'Extracurricular activity' ) );
				$input( 'summary', eea_tr( 'Summary' ), 'text', array( 'maxlength' => 240, 'class' => 'large-text' ) );
				$select( 'accent', eea_tr( 'Colour' ), array( 'blue' => 'Blue', 'gold' => 'Gold', 'magenta' => 'Magenta', 'navy' => 'Navy' ) );
				$select( 'icon', eea_tr( 'Icon' ), array_combine( array_keys( EEA_COMPETITION_ICONS_ADMIN ), array_keys( EEA_COMPETITION_ICONS_ADMIN ) ) );
				$select( 'grade_from', eea_tr( 'From grade' ), $grades );
				$select( 'grade_to', eea_tr( 'To grade' ), $grades );
				?>
				<tr><th scope="row"><?php echo esc_html( eea_tr( 'Mode' ) ); ?></th><td>
					<?php foreach ( array( 'online' => 'Online', 'paper' => 'On paper at school' ) as $k => $l ) : ?>
						<label style="margin-inline-end:16px"><input type="checkbox" name="modes[]" value="<?php echo esc_attr( $k ); ?>" <?php checked( in_array( $k, (array) $val( 'modes' ), true ) ); ?> <?php disabled( ! $can ); ?>> <?php echo esc_html( eea_tr( $l ) ); ?></label>
					<?php endforeach; ?>
				</td></tr>
				<?php
				$input( 'levels', eea_tr( 'Levels' ), 'number', array( 'min' => 1, 'max' => 3 ) );
				$input( 'duration_minutes', eea_tr( 'Duration (minutes)' ), 'number', array( 'min' => 10, 'max' => 300 ) );
				$input( 'fee_pkr', eea_tr( 'Fee (PKR)' ), 'number', array( 'min' => 0, 'max' => 1000000 ) );
				$input( 'registration_closes', eea_tr( 'Registration closes' ), 'date' );
				$input( 'exam_date', eea_tr( 'Exam date' ), 'date' );
				$input( 'sort_order', eea_tr( 'Order on the website' ), 'number', array( 'min' => 0, 'max' => 999 ) );
				?>
				<tr><th scope="row"><label for="c-content"><?php echo esc_html( eea_tr( 'Page content (JSON)' ) ); ?></label></th><td>
					<textarea id="c-content" name="content" rows="16" class="large-text code" <?php disabled( ! $can ); ?>><?php echo esc_textarea( (string) $val( 'content' ) ); ?></textarea>
					<p class="description"><?php echo esc_html( eea_tr( 'Overview, objectives, eligibility, format, syllabus, rules, awards and FAQs. Leave a part out and the page says it is coming soon.' ) ); ?></p>
				</td></tr>
				<tr><th scope="row"><?php echo esc_html( eea_tr( 'Status' ) ); ?></th><td>
					<?php if ( $publish ) : ?>
						<select name="status"><?php foreach ( array( 'draft', 'published', 'archived' ) as $s ) : ?><option value="<?php echo esc_attr( $s ); ?>" <?php selected( $val( 'status', 'draft' ), $s ); ?>><?php echo esc_html( eea_tr( ucfirst( $s ) ) ); ?></option><?php endforeach; ?></select>
					<?php else : echo eea_status_pill( (string) $val( 'status', 'draft' ) ); // phpcs:ignore ?>
						<p class="description"><?php echo esc_html( eea_tr( 'Only a competition manager can publish.' ) ); ?></p>
					<?php endif; ?>
				</td></tr>
			</tbody></table>
			<?php if ( $can ) { submit_button( eea_tr( 'Save' ) ); } ?>
		</form>
	</div>
	<?php
}

const EEA_COMPETITION_ICONS_ADMIN = array( 'sigma' => 1, 'flask' => 1, 'book' => 1, 'spell' => 1, 'palette' => 1, 'globe' => 1, 'brain' => 1 );

add_action(
	'admin_post_eea_save_competition',
	function () {
		global $wpdb;
		eea_admin_guard( 'eea_competitions_edit', 'eea_save_competition' );
		$id     = sanitize_text_field( wp_unslash( $_POST['id'] ?? '' ) );
		$before = $id ? eea_get_competition( $id ) : null;
		if ( $id && ! $before ) {
			wp_die( esc_html( eea_tr( 'Competition not found.' ) ), 404 );
		}
		$raw  = wp_unslash( $_POST );
		$keep = array_intersect_key( $raw, array_flip( array( 'name', 'slug', 'code', 'kind', 'summary', 'accent', 'icon', 'grade_from', 'grade_to', 'modes', 'levels', 'duration_minutes', 'fee_pkr', 'registration_closes', 'exam_date', 'sort_order', 'content', 'status' ) ) );
		$back = fn( string $msg ) => set_transient( 'eea_form_' . get_current_user_id(), $keep, 300 ) && eea_admin_back( 'eea-competitions', array( 'edit' => $id ?: 'new' ), $msg, 'error' );

		$f = new EEA_Form( $_POST );
		$f->text( 'name', 3, 120, 'Enter a name.' )
			->regex( 'slug', '/^[a-z0-9-]{3,80}$/', 'Use 3–80 lowercase letters, digits and hyphens.' )
			->regex( 'code', '/^[A-Z]{2,8}$/', 'Use 2–8 capital letters.' )
			->in( 'kind', array( 'olympiad', 'activity' ), 'Choose a type.' )
			->optional_max( 'summary', 240 )
			->in( 'accent', array( 'blue', 'gold', 'magenta', 'navy' ), 'Choose a colour.' )
			->in( 'icon', array_keys( EEA_COMPETITION_ICONS_ADMIN ), 'Choose an icon.' );
		if ( ! $f->ok() ) {
			$back( implode( ' ', array_map( 'eea_msg', $f->errors ) ) );
		}
		$int = function ( string $k, int $min, int $max ) use ( $f ): ?int {
			$x = $f->get( $k );
			if ( '' === $x ) {
				return null;
			}
			return ( ctype_digit( $x ) && (int) $x >= $min && (int) $x <= $max ) ? (int) $x : -1;
		};
		$date = function ( string $k ) use ( $f ) {
			$x = $f->get( $k );
			if ( '' === $x ) {
				return null;
			}
			$d = DateTime::createFromFormat( '!Y-m-d', $x );
			return $d && $d->format( 'Y-m-d' ) === $x ? $x : false;
		};
		$from   = $int( 'grade_from', 0, 12 );
		$to     = $int( 'grade_to', 0, 12 );
		$levels = $int( 'levels', 1, 3 ) ?? 1;
		$dur    = $int( 'duration_minutes', 10, 300 );
		$fee    = $int( 'fee_pkr', 0, 1000000 );
		$order  = $int( 'sort_order', 0, 999 ) ?? 0;
		$closes = $date( 'registration_closes' );
		$exam   = $date( 'exam_date' );
		$modes  = array_values( array_intersect( array( 'online', 'paper' ), (array) ( $raw['modes'] ?? array() ) ) );
		if ( in_array( -1, array( $from, $to, $levels, $dur, $fee, $order ), true ) ) {
			$back( 'A number is outside the allowed range.' );
		}
		if ( ( null === $from ) !== ( null === $to ) || ( null !== $from && $from > $to ) ) {
			$back( 'Set both grades, with "from" no higher than "to".' );
		}
		if ( false === $closes || false === $exam ) {
			$back( 'Enter dates as YYYY-MM-DD.' );
		}
		if ( $closes && $exam && $closes > $exam ) {
			$back( 'Registration must close before the exam date.' );
		}
		if ( ! $modes ) {
			$back( 'Choose at least one mode.' );
		}
		$content = json_decode( (string) ( $raw['content'] ?? '{}' ), true );
		if ( ! is_array( $content ) ) {
			$back( 'Page content is not valid JSON.' );
		}
		$status = $before['status'] ?? 'draft';
		if ( current_user_can( 'eea_competitions_publish' ) ) {
			$status = in_array( $raw['status'] ?? '', array( 'draft', 'published', 'archived' ), true ) ? $raw['status'] : $status;
		}
		$t = eea_table( 'competitions' );
		foreach ( array( 'slug', 'code' ) as $u ) {
			$taken = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $t WHERE $u = %s AND id <> %s", $f->get( $u ), $id ) ); // phpcs:ignore
			if ( $taken ) {
				$back( 'slug' === $u ? 'Another competition already uses that web address.' : 'Another competition already uses that code.' );
			}
		}
		$data = array(
			'name' => $f->get( 'name' ), 'slug' => $f->get( 'slug' ), 'code' => $f->get( 'code' ), 'kind' => $f->get( 'kind' ),
			'summary' => $f->get( 'summary' ), 'accent' => $f->get( 'accent' ), 'icon' => $f->get( 'icon' ),
			'grade_from' => $from, 'grade_to' => $to, 'modes' => implode( ',', $modes ), 'levels' => $levels,
			'duration_minutes' => $dur, 'fee_pkr' => $fee, 'registration_closes' => $closes, 'exam_date' => $exam,
			'sort_order' => $order, 'content' => wp_json_encode( $content, JSON_UNESCAPED_UNICODE ), 'status' => $status, 'updated_at' => eea_now(),
		);
		if ( $id ) {
			$wpdb->update( $t, $data, array( 'id' => $id ) );
		} else {
			$id = eea_uuid();
			$wpdb->insert( $t, $data + array( 'id' => $id, 'created_at' => eea_now() ) );
		}
		$after = eea_get_competition( $id );
		eea_audit( $before ? 'competition.updated' : 'competition.created', 'competition', $id, $before, $after );
		if ( ( $before['status'] ?? 'draft' ) !== $status ) {
			eea_audit( "competition.$status", 'competition', $id );
		}
		eea_competitions_changed();
		eea_admin_back( 'eea-competitions', array( 'edit' => $id ), 'Saved.' );
	}
);

/* ------------------------------------------------------------------ Schools */

function eea_admin_schools(): void {
	global $wpdb;
	$t  = eea_table( 'schools' );
	$id = sanitize_text_field( wp_unslash( $_GET['view'] ?? '' ) );
	if ( $id ) {
		eea_admin_school( $id );
		return;
	}
	$status   = sanitize_key( $_GET['status'] ?? 'pending' );
	$statuses = array( 'pending', 'approved', 'rejected', 'suspended', 'all' );
	$status   = in_array( $status, $statuses, true ) ? $status : 'pending';
	$q        = sanitize_text_field( wp_unslash( $_GET['s'] ?? '' ) );
	$paged    = max( 1, (int) ( $_GET['paged'] ?? 1 ) );
	$where    = array( '1=1' );
	$args     = array();
	if ( 'all' !== $status ) {
		$where[] = 'status = %s';
		$args[]  = $status;
	}
	if ( '' !== $q ) {
		$like    = '%' . $wpdb->esc_like( $q ) . '%';
		$where[] = '(name LIKE %s OR city LIKE %s OR code LIKE %s OR official_email LIKE %s)';
		array_push( $args, $like, $like, $like, $like );
	}
	$sql   = "FROM $t WHERE " . implode( ' AND ', $where );
	$total = (int) $wpdb->get_var( $args ? $wpdb->prepare( "SELECT COUNT(*) $sql", $args ) : "SELECT COUNT(*) $sql" ); // phpcs:ignore
	$rows  = $wpdb->get_results( $wpdb->prepare( "SELECT * $sql ORDER BY created_at DESC LIMIT %d OFFSET %d", array_merge( $args, array( 25, ( $paged - 1 ) * 25 ) ) ), ARRAY_A ); // phpcs:ignore
	?>
	<div class="wrap">
		<h1><?php echo esc_html( eea_tr( 'Schools' ) ); ?></h1>
		<ul class="subsubsub">
			<?php foreach ( $statuses as $i => $s ) : ?>
				<li><a href="<?php echo esc_url( eea_admin_url( 'eea-schools', array( 'status' => $s ) ) ); ?>" class="<?php echo $s === $status ? 'current' : ''; ?>"><?php echo esc_html( eea_tr( ucfirst( $s ) ) ); ?></a><?php echo $i < count( $statuses ) - 1 ? ' |' : ''; ?></li>
			<?php endforeach; ?>
		</ul>
		<form method="get" style="float:right"><input type="hidden" name="page" value="eea-schools"><input type="hidden" name="status" value="<?php echo esc_attr( $status ); ?>"><input type="search" name="s" value="<?php echo esc_attr( $q ); ?>"> <button class="button"><?php echo esc_html( eea_tr( 'Search' ) ); ?></button></form>
		<table class="widefat striped" style="clear:both;margin-top:12px">
			<thead><tr><th><?php echo esc_html( eea_tr( 'School' ) ); ?></th><th><?php echo esc_html( eea_tr( 'City' ) ); ?></th><th><?php echo esc_html( eea_tr( 'School ID' ) ); ?></th><th><?php echo esc_html( eea_tr( 'Registered' ) ); ?></th><th><?php echo esc_html( eea_tr( 'Status' ) ); ?></th></tr></thead>
			<tbody>
				<?php if ( ! $rows ) : ?><tr><td colspan="5"><?php echo esc_html( eea_tr( 'No schools here.' ) ); ?></td></tr><?php endif; ?>
				<?php foreach ( $rows as $r ) : ?>
					<tr>
						<td><strong><a href="<?php echo esc_url( eea_admin_url( 'eea-schools', array( 'view' => $r['id'] ) ) ); ?>"><?php echo esc_html( $r['name'] ); ?></a></strong></td>
						<td><?php echo esc_html( $r['city'] ); ?></td>
						<td><code><?php echo esc_html( $r['code'] ?: '—' ); ?></code></td>
						<td><?php echo esc_html( substr( $r['created_at'], 0, 16 ) ); ?></td>
						<td><?php echo eea_status_pill( $r['status'] ); // phpcs:ignore ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php eea_admin_pager( $total, 25, $paged, 'eea-schools', array( 'status' => $status, 's' => $q ) ); ?>
	</div>
	<?php
}

function eea_admin_school( string $id ): void {
	$s = eea_get_school( $id );
	if ( ! $s ) {
		echo '<div class="wrap"><p>' . esc_html( eea_tr( 'School not found.' ) ) . '</p></div>';
		return;
	}
	$actions = array(
		'pending'   => array( 'approve' => 'Approve', 'reject' => 'Reject' ),
		'approved'  => array( 'suspend' => 'Suspend' ),
		'suspended' => array( 'reinstate' => 'Reinstate' ),
		'rejected'  => array(),
	)[ $s['status'] ] ?? array();
	$rows = array(
		'Principal'      => $s['principal_name'],
		'Official email' => $s['official_email'],
		'Phone'          => $s['phone'],
		'Address'        => $s['address'],
		'City'           => $s['city'],
		'School ID'      => $s['code'] ?: '—',
		'Registered'     => $s['created_at'],
	);
	?>
	<div class="wrap">
		<h1><?php echo esc_html( $s['name'] ); ?> <?php echo eea_status_pill( $s['status'] ); // phpcs:ignore ?></h1>
		<p><a href="<?php echo esc_url( eea_admin_url( 'eea-schools' ) ); ?>">← <?php echo esc_html( eea_tr( 'Schools' ) ); ?></a></p>
		<table class="form-table" role="presentation"><tbody>
			<?php foreach ( $rows as $k => $v ) : ?><tr><th scope="row"><?php echo esc_html( eea_tr( $k ) ); ?></th><td><?php echo esc_html( (string) $v ); ?></td></tr><?php endforeach; ?>
			<tr><th scope="row"><?php echo esc_html( eea_tr( 'Coordinator' ) ); ?></th><td>
				<?php foreach ( eea_school_user_ids( $id ) as $uid ) : $u = get_userdata( $uid ); if ( ! $u ) { continue; } ?>
					<div><?php echo esc_html( $u->display_name . ' · ' . $u->user_email . ' · ' . get_user_meta( $uid, 'eea_phone', true ) ); ?> (<?php echo esc_html( eea_tr( ucfirst( (string) get_user_meta( $uid, 'eea_status', true ) ) ) ); ?>)</div>
				<?php endforeach; ?>
			</td></tr>
		</tbody></table>
		<?php if ( $actions && current_user_can( 'eea_schools_approve' ) ) : ?>
			<h2><?php echo esc_html( eea_tr( 'Decision' ) ); ?></h2>
			<p class="description"><?php echo esc_html( eea_tr( 'Check the school is real (phone the number above) before approving. Approval gives the school its ID and lets the coordinator sign in.' ) ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:flex;gap:8px;margin-top:12px">
				<input type="hidden" name="action" value="eea_review_school"><input type="hidden" name="id" value="<?php echo esc_attr( $id ); ?>">
				<?php wp_nonce_field( 'eea_review_school_' . $id ); ?>
				<?php foreach ( $actions as $k => $l ) : ?>
					<button name="decision" value="<?php echo esc_attr( $k ); ?>" class="button <?php echo in_array( $k, array( 'approve', 'reinstate' ), true ) ? 'button-primary' : ''; ?>" <?php echo in_array( $k, array( 'reject', 'suspend' ), true ) ? 'onclick="return confirm(this.dataset.q)" data-q="' . esc_attr( eea_tr( 'Are you sure? The coordinator will be signed out and blocked.' ) ) . '"' : ''; ?>><?php echo esc_html( eea_tr( $l ) ); ?></button>
				<?php endforeach; ?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}

add_action(
	'admin_post_eea_review_school',
	function () {
		$id = sanitize_text_field( wp_unslash( $_POST['id'] ?? '' ) );
		eea_admin_guard( 'eea_schools_approve', 'eea_review_school_' . $id );
		$r = eea_review_school( $id, sanitize_key( $_POST['decision'] ?? '' ) );
		eea_admin_back( 'eea-schools', array( 'view' => $id ), $r['ok'] ?? $r['error'], isset( $r['ok'] ) ? 'success' : 'error' );
	}
);

/* ------------------------------------------------------------------ Enquiries */

function eea_admin_enquiries(): void {
	global $wpdb;
	$t      = eea_table( 'enquiries' );
	$status = 'handled' === ( $_GET['status'] ?? '' ) ? 'handled' : 'new';
	$paged  = max( 1, (int) ( $_GET['paged'] ?? 1 ) );
	$total  = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $t WHERE status = %s", $status ) ); // phpcs:ignore
	$rows   = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $t WHERE status = %s ORDER BY created_at DESC LIMIT 20 OFFSET %d", $status, ( $paged - 1 ) * 20 ), ARRAY_A ); // phpcs:ignore
	$who    = array( 'parent' => 'Parent', 'school' => 'School', 'student' => 'Student', 'other' => 'Other', 'partner' => 'International partner' );
	?>
	<div class="wrap">
		<h1><?php echo esc_html( eea_tr( 'Enquiries' ) ); ?></h1>
		<ul class="subsubsub">
			<li><a href="<?php echo esc_url( eea_admin_url( 'eea-enquiries' ) ); ?>" class="<?php echo 'new' === $status ? 'current' : ''; ?>"><?php echo esc_html( eea_tr( 'New' ) ); ?></a> |</li>
			<li><a href="<?php echo esc_url( eea_admin_url( 'eea-enquiries', array( 'status' => 'handled' ) ) ); ?>" class="<?php echo 'handled' === $status ? 'current' : ''; ?>"><?php echo esc_html( eea_tr( 'Handled' ) ); ?></a></li>
		</ul>
		<div style="clear:both"></div>
		<?php if ( ! $rows ) : ?><p><?php echo esc_html( eea_tr( 'Nothing here.' ) ); ?></p><?php endif; ?>
		<?php foreach ( $rows as $r ) : ?>
			<div class="card" style="max-width:none;margin:12px 0">
				<h2 style="margin:0 0 4px"><?php echo esc_html( $r['subject'] ); ?></h2>
				<p style="margin:0;color:#50575e">
					<strong><?php echo esc_html( eea_tr( $who[ $r['audience'] ] ?? $r['audience'] ) ); ?></strong> ·
					<?php echo esc_html( $r['name'] ); ?> · <a href="mailto:<?php echo esc_attr( $r['email'] ); ?>"><?php echo esc_html( $r['email'] ); ?></a>
					<?php echo $r['phone'] ? ' · ' . esc_html( $r['phone'] ) : ''; ?> · <?php echo esc_html( substr( $r['created_at'], 0, 16 ) ); ?>
				</p>
				<div style="white-space:pre-wrap;margin-top:10px"><?php echo esc_html( $r['message'] ); ?></div>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:10px">
					<input type="hidden" name="action" value="eea_enquiry_status"><input type="hidden" name="id" value="<?php echo esc_attr( $r['id'] ); ?>">
					<input type="hidden" name="to" value="<?php echo 'new' === $status ? 'handled' : 'new'; ?>">
					<?php wp_nonce_field( 'eea_enquiry_' . $r['id'] ); ?>
					<button class="button"><?php echo esc_html( eea_tr( 'new' === $status ? 'Mark as handled' : 'Move back to new' ) ); ?></button>
				</form>
			</div>
		<?php endforeach; ?>
		<?php eea_admin_pager( $total, 20, $paged, 'eea-enquiries', array( 'status' => $status ) ); ?>
	</div>
	<?php
}

add_action(
	'admin_post_eea_enquiry_status',
	function () {
		global $wpdb;
		$id = sanitize_text_field( wp_unslash( $_POST['id'] ?? '' ) );
		eea_admin_guard( 'eea_enquiries_view', 'eea_enquiry_' . $id );
		$to = 'handled' === ( $_POST['to'] ?? '' ) ? 'handled' : 'new';
		$wpdb->update( eea_table( 'enquiries' ), array( 'status' => $to, 'updated_at' => eea_now() ), array( 'id' => $id ) );
		eea_audit( "enquiry.$to", 'enquiry', $id );
		eea_admin_back( 'eea-enquiries', 'handled' === $to ? array() : array( 'status' => 'handled' ), 'Saved.' );
	}
);

/* ------------------------------------------------------------------ Audit log */

function eea_admin_audit(): void {
	global $wpdb;
	$t      = eea_table( 'audit_log' );
	$paged  = max( 1, (int) ( $_GET['paged'] ?? 1 ) );
	$action = sanitize_text_field( wp_unslash( $_GET['action_filter'] ?? '' ) );
	$where  = $action ? $wpdb->prepare( 'WHERE action LIKE %s', $wpdb->esc_like( $action ) . '%' ) : '';
	$total  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $t $where" ); // phpcs:ignore
	$rows   = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $t $where ORDER BY id DESC LIMIT 50 OFFSET %d", ( $paged - 1 ) * 50 ), ARRAY_A ); // phpcs:ignore
	?>
	<div class="wrap">
		<h1><?php echo esc_html( eea_tr( 'Audit log' ) ); ?></h1>
		<form method="get"><input type="hidden" name="page" value="eea-audit"><input name="action_filter" placeholder="school." value="<?php echo esc_attr( $action ); ?>"> <button class="button"><?php echo esc_html( eea_tr( 'Filter' ) ); ?></button></form>
		<table class="widefat striped" style="margin-top:12px">
			<thead><tr><th><?php echo esc_html( eea_tr( 'When' ) ); ?></th><th><?php echo esc_html( eea_tr( 'Who' ) ); ?></th><th><?php echo esc_html( eea_tr( 'Action' ) ); ?></th><th><?php echo esc_html( eea_tr( 'Record' ) ); ?></th><th>IP</th></tr></thead>
			<tbody>
				<?php foreach ( $rows as $r ) : $u = $r['actor_user_id'] ? get_userdata( (int) $r['actor_user_id'] ) : null; ?>
					<tr>
						<td><?php echo esc_html( $r['created_at'] ); ?></td>
						<td><?php echo esc_html( $u ? $u->user_email : '—' ); ?></td>
						<td><code><?php echo esc_html( $r['action'] ); ?></code>
							<?php if ( $r['before_data'] || $r['after_data'] ) : ?>
								<details><summary><?php echo esc_html( eea_tr( 'Changes' ) ); ?></summary><pre style="white-space:pre-wrap;max-width:600px;font-size:11px"><?php echo esc_html( "before: {$r['before_data']}\nafter: {$r['after_data']}" ); ?></pre></details>
							<?php endif; ?></td>
						<td><?php echo esc_html( trim( $r['entity_type'] . ' ' . $r['entity_id'] ) ?: '—' ); ?></td>
						<td><?php echo esc_html( (string) $r['ip'] ); ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
		<?php eea_admin_pager( $total, 50, $paged, 'eea-audit', array( 'action_filter' => $action ) ); ?>
	</div>
	<?php
}

/* ------------------------------------------------------------------ Settings */

const EEA_SETTING_FIELDS = array(
	'legal_name'    => array( 'Legal name', 'text' ),
	'contact_email' => array( 'Contact email', 'email' ),
	'contact_phone' => array( 'Contact phone', 'tel' ),
	'whatsapp'      => array( 'WhatsApp number', 'tel' ),
	'address'       => array( 'Office address', 'text' ),
	'facebook'      => array( 'Facebook page', 'url' ),
	'instagram'     => array( 'Instagram', 'url' ),
	'youtube'       => array( 'YouTube', 'url' ),
	'linkedin'      => array( 'LinkedIn', 'url' ),
);

function eea_admin_settings(): void {
	?>
	<div class="wrap">
		<h1><?php echo esc_html( eea_tr( 'Settings' ) ); ?></h1>
		<p class="description"><?php echo esc_html( eea_tr( 'Contact details appear on the website only once they are filled in. Leave a field empty to hide it.' ) ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="eea_save_settings"><?php wp_nonce_field( 'eea_save_settings' ); ?>
			<table class="form-table" role="presentation"><tbody>
				<?php foreach ( EEA_SETTING_FIELDS as $k => $f ) : ?>
					<tr><th scope="row"><label for="s-<?php echo esc_attr( $k ); ?>"><?php echo esc_html( eea_tr( $f[0] ) ); ?></label></th>
						<td><input id="s-<?php echo esc_attr( $k ); ?>" name="<?php echo esc_attr( $k ); ?>" type="<?php echo esc_attr( $f[1] ); ?>" value="<?php echo esc_attr( eea_setting( $k ) ); ?>" class="regular-text"></td></tr>
				<?php endforeach; ?>
				<tr><th scope="row"><?php echo esc_html( eea_tr( 'Preview mode' ) ); ?></th>
					<td><label><input type="checkbox" name="preview_notice" value="1" <?php checked( eea_setting( 'preview_notice' ), '1' ); ?>> <?php echo esc_html( eea_tr( 'Show the "preview website" bar and ask search engines not to index the site. Turn off at launch.' ) ); ?></label></td></tr>
			</tbody></table>
			<?php submit_button( eea_tr( 'Save' ) ); ?>
		</form>
	</div>
	<?php
}

add_action(
	'admin_post_eea_save_settings',
	function () {
		eea_admin_guard( 'manage_options', 'eea_save_settings' );
		$before = get_option( 'eea_settings', array() );
		$after  = array();
		foreach ( EEA_SETTING_FIELDS as $k => $f ) {
			$v = trim( (string) wp_unslash( $_POST[ $k ] ?? '' ) );
			if ( 'email' === $f[1] ) {
				$v = is_email( $v ) ? $v : '';
			} elseif ( 'url' === $f[1] ) {
				$v = esc_url_raw( $v, array( 'https', 'http' ) );
			} elseif ( 'tel' === $f[1] ) {
				$v = preg_match( '/^[+0-9 ()-]{0,32}$/', $v ) ? $v : '';
			} else {
				$v = mb_substr( sanitize_text_field( $v ), 0, 300 );
			}
			$after[ $k ] = $v;
		}
		$after['preview_notice'] = empty( $_POST['preview_notice'] ) ? '0' : '1';
		update_option( 'eea_settings', $after );
		eea_audit( 'settings.updated', 'settings', null, $before, $after );
		eea_admin_back( 'eea-settings', array(), 'Saved.' );
	}
);
