<?php
/**
 * Plugin Name:       Italian Flat Tax for WooCommerce
 * Plugin URI:        https://www.davidemancuso.studio/plugin-wp/regime-forfettario-woocommerce/
 * Description:       Automatically adds a fee of €2.00 (revenue stamp) for orders over €77.47.
 * Version:           1.0.6
 * Requires at least: 6.7
 * Tested up to:      7.2
 * Requires PHP:      7.4
 * Requires Plugins:  woocommerce
 * Author:            Davide Mancuso
 * Author URI:        https://www.davidemancuso.studio
 * License:           GPLv3
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       italian-flat-tax-for-woocommerce
 * Domain Path:       /languages
 */

use ITFTW\Activator;
use ITFTW\Deactivator;

// If this file is called directly, abort.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Currently plugin version.
 * Start at version 1.0.1 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'ITFTW_VERSION', '1.0.6' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-italian-flat-tax-for-woocommerce-activator.php
 */
function itftw_activate() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-italian-flat-tax-for-woocommerce-activator.php';
	Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-italian-flat-tax-for-woocommerce-deactivator.php
 */
function itftw_deactivate() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-italian-flat-tax-for-woocommerce-deactivator.php';
	Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'itftw_activate' );
register_deactivation_hook( __FILE__, 'itftw_deactivate' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-italian-flat-tax-for-woocommerce.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function itftw_stamp_tax_for_high_orders( $cart ) {
    // Avoid executing in the backend or if the cart is empty
    if ( is_admin() || ! defined( 'WC_ABSPATH' ) || $cart->is_empty() ) {
        return;
    }

    $threshold = 77.47; // Euro threshold
    $stamp_tax = 2.00; // Amount of fee

    // Check if the total exceeds the threshold
    if ( $cart->get_subtotal() >= $threshold ) {
        $cart->add_fee( __( 'Tax stamp', 'italian-flat-tax-for-woocommerce' ), $stamp_tax );
    }
}

add_action( 'woocommerce_cart_calculate_fees', 'itftw_stamp_tax_for_high_orders' );