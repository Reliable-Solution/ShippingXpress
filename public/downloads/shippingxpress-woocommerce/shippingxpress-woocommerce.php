<?php
/**
 * Plugin Name: ShippingXpress for WooCommerce
 * Plugin URI: https://shippingxpress.in
 * Description: Official ShippingXpress plugin for WooCommerce. Automate order fulfillment, courier allocation, label printing, and live tracking.
 * Version: 1.0.0
 * Author: ShippingXpress
 * Author URI: https://shippingxpress.in
 * Text Domain: shippingxpress
 * Domain Path: /languages
 * Requires at least: 5.6
 * Requires PHP: 7.4
 * WC requires at least: 5.0
 * WC tested up to: 9.0
 */

if (!defined('ABSPATH')) {
    exit;
}

// Check if WooCommerce is installed and active
if (!in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {
    return;
}

define('SHIPPINGXPRESS_VERSION', '1.0.0');
define('SHIPPINGXPRESS_PLUGIN_FILE', __FILE__);
define('SHIPPINGXPRESS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SHIPPINGXPRESS_PLUGIN_URL', plugin_dir_url(__FILE__));
define('SHIPPINGXPRESS_DEFAULT_PLATFORM_URL', 'https://shippingxpress.in');

// Include plugin classes
require_once SHIPPINGXPRESS_PLUGIN_DIR . 'includes/class-shippingxpress-settings.php';
require_once SHIPPINGXPRESS_PLUGIN_DIR . 'includes/class-shippingxpress-api.php';
require_once SHIPPINGXPRESS_PLUGIN_DIR . 'includes/class-shippingxpress-orders.php';

function shippingxpress_woocommerce_init() {
    new ShippingXpress_Settings();
    new ShippingXpress_Orders();
}
add_action('plugins_loaded', 'shippingxpress_woocommerce_init');

// Add Action links on Plugins list page
add_filter('plugin_action_links_' . plugin_basename(__FILE__), function($links) {
    $settings_link = '<a href="' . admin_url('admin.php?page=shippingxpress-settings') . '">' . __('Settings', 'shippingxpress') . '</a>';
    array_unshift($links, $settings_link);
    return $links;
});
