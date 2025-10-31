<?php
/**
 * Admin page template
 *
 * @package Alynt_Customer_Purchase_History
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}
?>
<div class="wrap acph-admin-page">
    <h1><?php _e('Customer Purchase History', 'alynt-customer-purchase-history'); ?></h1>
    
    <div class="acph-instructions">
        <p><?php _e('To view a customer\'s purchase history, search for a customer (by name or email) and select them. Once selected, their purchase history will be displayed on the right.', 'alynt-customer-purchase-history'); ?></p>
    </div>
    
    <div class="acph-container">
        <div class="acph-customer-selection">
            <h2><?php _e('Search for Customer', 'alynt-customer-purchase-history'); ?></h2>
            
            <div class="acph-search-container">
                <input type="text" id="acph-customer-search" class="acph-customer-search" placeholder="<?php _e('Search customers...', 'alynt-customer-purchase-history'); ?>">
                <div id="acph-customer-results" class="acph-customer-results"></div>
            </div>
            
            <div class="acph-selected-customer">
                <h3><?php _e('Selected Customer:', 'alynt-customer-purchase-history'); ?></h3>
                <div id="acph-customer-info">
                    <p><?php _e('No customer selected', 'alynt-customer-purchase-history'); ?></p>
                </div>
            </div>
        </div>
        
        <div class="acph-purchase-history">
            <div class="acph-header">
                <h2><?php _e('Purchase History', 'alynt-customer-purchase-history'); ?></h2>
                <div class="acph-actions">
                    <button id="acph-print-button" class="button button-primary" disabled>
                        <?php _e('Print', 'alynt-customer-purchase-history'); ?>
                    </button>
                </div>
            </div>
            
            <div id="acph-loading" class="acph-loading" style="display: none;">
                <span class="spinner is-active"></span>
                <p><?php _e('Loading...', 'alynt-customer-purchase-history'); ?></p>
            </div>
            
            <div id="acph-no-purchases" class="acph-no-purchases" style="display: none;">
                <p><?php _e('No purchases found for this customer.', 'alynt-customer-purchase-history'); ?></p>
            </div>
            
            <div id="acph-purchases-container" class="acph-purchases-container" style="display: none;">
                <table id="acph-purchases-table" class="widefat acph-purchases-table">
                    <thead>
                        <tr>
                            <th><?php _e('Product', 'alynt-customer-purchase-history'); ?></th>
                            <th><?php _e('SKU', 'alynt-customer-purchase-history'); ?></th>
                            <th><?php _e('Total Quantity', 'alynt-customer-purchase-history'); ?></th>
                            <th><?php _e('Price', 'alynt-customer-purchase-history'); ?></th>
                            <th><?php _e('Order Details', 'alynt-customer-purchase-history'); ?></th>
                        </tr>
                    </thead>
                    <tbody id="acph-purchases-body"></tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Print Template -->
    <div id="acph-print-template" style="display: none;">
        <div class="acph-print-header">
            <h1><?php _e('Customer Purchase History', 'alynt-customer-purchase-history'); ?></h1>
            <div id="acph-print-customer-info" class="acph-print-customer-details"></div>
            <p class="acph-print-date"><?php _e('Generated on:', 'alynt-customer-purchase-history'); ?> <span id="acph-print-date"></span></p>
        </div>
        <table class="acph-print-table">
            <thead>
                <tr>
                    <th><?php _e('Product', 'alynt-customer-purchase-history'); ?></th>
                    <th><?php _e('SKU', 'alynt-customer-purchase-history'); ?></th>
                    <th><?php _e('Total Quantity', 'alynt-customer-purchase-history'); ?></th>
                    <th><?php _e('Price', 'alynt-customer-purchase-history'); ?></th>
                    <th><?php _e('Order Details', 'alynt-customer-purchase-history'); ?></th>
                </tr>
            </thead>
            <tbody id="acph-print-body"></tbody>
        </table>
        <div class="acph-print-footer">
            <p><?php _e('Thank you for your business!', 'alynt-customer-purchase-history'); ?></p>
        </div>
    </div>
</div>
