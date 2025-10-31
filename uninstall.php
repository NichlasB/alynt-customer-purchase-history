<?php
/**
 * Uninstall Alynt Customer Purchase History
 *
 * @package Alynt_Customer_Purchase_History
 */

// If uninstall not called from WordPress, exit
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// This plugin doesn't create any custom database tables,
// but we'll clean up any options or transients that might have been created

// Delete plugin options if any were created
// Currently, the plugin doesn't appear to create any options, but this is here for future-proofing
$options = array(
    // Add any option names here if they're added to the plugin in the future
    // 'acph_option_name',
);

foreach ($options as $option) {
    delete_option($option);
    delete_site_option($option); // For multisite
}

// Clear any transients
$transients = array(
    // Add any transient names here if they're added to the plugin in the future
    // 'acph_transient_name',
);

foreach ($transients as $transient) {
    delete_transient($transient);
    delete_site_transient($transient); // For multisite
}

// If you add any custom user meta, post meta, or other data in the future,
// make sure to clean that up here as well.

// For example:
// global $wpdb;
// $wpdb->query("DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE 'acph_%'");
// $wpdb->query("DELETE FROM {$wpdb->usermeta} WHERE meta_key LIKE 'acph_%'");
