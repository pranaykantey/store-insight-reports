<?php
/**
 * Plugin Name: Store Insight Reports
 * Plugin URI: https://example.com/store-insight-reports
 * Description: Actionable store insights and actionable reports for WooCommerce stores with Free and Pro feature tiers.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: store-insight-reports
 * Domain Path: /languages
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * WC requires at least: 5.0
 * WC tested up to: 8.5
 */

if (!defined('ABSPATH')) {
    exit;
}

if (!defined('SIR_PLUGIN_FILE')) {
    define('SIR_PLUGIN_FILE', __FILE__);
}

if (!defined('SIR_PLUGIN_PATH')) {
    define('SIR_PLUGIN_PATH', plugin_dir_path(SIR_PLUGIN_FILE));
}

if (!defined('SIR_PLUGIN_URL')) {
    define('SIR_PLUGIN_URL', plugin_dir_url(SIR_PLUGIN_FILE));
}

if (!defined('SIR_PLUGIN_VERSION')) {
    define('SIR_PLUGIN_VERSION', '1.0.0');
}

if (!defined('SIR_PLUGIN_TEXT_DOMAIN')) {
    define('SIR_PLUGIN_TEXT_DOMAIN', 'store-insight-reports');
}

require_once SIR_PLUGIN_PATH . 'includes/class-activator.php';
require_once SIR_PLUGIN_PATH . 'includes/class-deactivator.php';
require_once SIR_PLUGIN_PATH . 'includes/class-woocommerce-checker.php';
require_once SIR_PLUGIN_PATH . 'includes/class-admin.php';
require_once SIR_PLUGIN_PATH . 'includes/class-daily-email-report.php';
require_once SIR_PLUGIN_PATH . 'includes/class-csv-exporter.php';

register_activation_hook(SIR_PLUGIN_FILE, array('SIR_Activator', 'activate'));
register_deactivation_hook(SIR_PLUGIN_FILE, array('SIR_Deactivator', 'deactivate'));

SIR_WooCommerce_Checker::check();

add_action('plugins_loaded', function () {
    if (SIR_WooCommerce_Checker::is_available()) {
        SIR_Admin::instance();
    }
});
