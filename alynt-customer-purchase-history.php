<?php
/**
 * Plugin Name: Alynt Customer Purchase History
 * Plugin URI: https://github.com/NichlasB/alynt-customer-purchase-history
 * Description: A WooCommerce extension that allows administrators to view and print all products purchased by a specific customer.
 * Version: 1.0.0
 * Author: Alynt
 * Author URI: https://alynt.com
 * Text Domain: alynt-customer-purchase-history
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.2
 * WC requires at least: 4.0
 * WC tested up to: 8.0
 *
 * @package Alynt_Customer_Purchase_History
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

// Define plugin constants
define('ACPH_VERSION', '1.0.0');
define('ACPH_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('ACPH_PLUGIN_URL', plugin_dir_url(__FILE__));
define('ACPH_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Check if WooCommerce is active
function acph_check_woocommerce_active() {
    if (!in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {
        add_action('admin_notices', 'acph_woocommerce_missing_notice');
        return false;
    }
    return true;
}

// Admin notice for missing WooCommerce
function acph_woocommerce_missing_notice() {
    ?>
    <div class="error">
        <p><?php _e('Alynt Customer Purchase History requires WooCommerce to be installed and activated.', 'alynt-customer-purchase-history'); ?></p>
    </div>
    <?php
}

// Only load the plugin if WooCommerce is active
if (acph_check_woocommerce_active()) {
    // Include the main plugin class
    require_once ACPH_PLUGIN_DIR . 'includes/class-acph-main.php';
    
    // Initialize the plugin
    function acph_init() {
        $plugin = new ACPH_Main();
        $plugin->init();
    }
    add_action('plugins_loaded', 'acph_init');
}
