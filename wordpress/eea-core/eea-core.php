<?php
/**
 * Plugin Name:       EEA Core
 * Description:       Competitions, schools, enquiries, languages and staff roles for Educational Extracurricular Activities. Works with the EEA theme.
 * Version:           0.1.0
 * Requires at least: 6.4
 * Requires PHP:      8.1
 * Author:            Educational Extracurricular Activities Pvt. Ltd.
 * Text Domain:       eea
 * License:           Proprietary
 */

defined( 'ABSPATH' ) || exit;

define( 'EEA_VERSION', '0.1.0' );
define( 'EEA_DB_VERSION', '1' );
define( 'EEA_DIR', __DIR__ . '/' );
define( 'EEA_URL', plugin_dir_url( __FILE__ ) );

require_once EEA_DIR . 'includes/helpers.php';
require_once EEA_DIR . 'includes/i18n.php';
require_once EEA_DIR . 'includes/install.php';
require_once EEA_DIR . 'includes/validate.php';
require_once EEA_DIR . 'includes/roles.php';
require_once EEA_DIR . 'includes/audit.php';
require_once EEA_DIR . 'includes/competitions.php';
require_once EEA_DIR . 'includes/schools.php';
require_once EEA_DIR . 'includes/routes.php';
require_once EEA_DIR . 'includes/forms.php';
require_once EEA_DIR . 'includes/seo.php';
if ( is_admin() ) {
	require_once EEA_DIR . 'admin/admin.php';
}

register_activation_hook( __FILE__, 'eea_activate' );
register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );

function eea_activate(): void {
	eea_install_tables();
	eea_install_roles();
	eea_seed_competitions();
	eea_register_routes();
	// News posts live under /news/ so the address matches the rest of the site.
	if ( get_option( 'permalink_structure' ) === '' ) {
		update_option( 'permalink_structure', '/news/%postname%' );
	}
	flush_rewrite_rules();
}

add_action( 'plugins_loaded', function () {
	if ( get_option( 'eea_db_version' ) !== EEA_DB_VERSION ) {
		eea_install_tables();
		eea_install_roles();
	}
} );
