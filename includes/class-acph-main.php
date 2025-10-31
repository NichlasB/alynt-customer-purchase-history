<?php
/**
 * Main plugin class
 *
 * @package Alynt_Customer_Purchase_History
 */

if (!defined('WPINC')) {
    die;
}

/**
 * Main plugin class
 */
class ACPH_Main {

    /**
     * Initialize the plugin
     */
    public function init() {
        // Add admin menu
        add_action('admin_menu', array($this, 'add_admin_menu'));
        
        // Register assets
        add_action('admin_enqueue_scripts', array($this, 'register_assets'));
        
        // Add AJAX handlers
        add_action('wp_ajax_acph_get_customers', array($this, 'ajax_get_customers'));
        add_action('wp_ajax_acph_get_customer_purchases', array($this, 'ajax_get_customer_purchases'));
    }

    /**
     * Add admin menu
     */
    public function add_admin_menu() {
        add_submenu_page(
            'woocommerce',
            __('Customer Purchase History', 'alynt-customer-purchase-history'),
            __('Customer Purchase History', 'alynt-customer-purchase-history'),
            'manage_woocommerce',
            'acph-customer-purchase-history',
            array($this, 'render_admin_page')
        );
    }

    /**
     * Register and enqueue assets
     */
    public function register_assets($hook) {
        // Only load on our admin page
        if ('woocommerce_page_acph-customer-purchase-history' !== $hook) {
            return;
        }

        // CSS
        wp_enqueue_style(
            'acph-admin-styles',
            ACPH_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            ACPH_VERSION
        );

        // JavaScript
        wp_enqueue_script(
            'acph-admin-script',
            ACPH_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery'),
            ACPH_VERSION,
            true
        );

        // Localize script with ajax url and nonce
        wp_localize_script(
            'acph-admin-script',
            'acph_data',
            array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('acph_nonce'),
                'strings' => array(
                    'loading' => __('Loading...', 'alynt-customer-purchase-history'),
                    'error' => __('Error fetching data', 'alynt-customer-purchase-history'),
                    'no_products' => __('No products found for this customer', 'alynt-customer-purchase-history'),
                    'print' => __('Print', 'alynt-customer-purchase-history'),
                )
            )
        );
    }

    /**
     * Render admin page
     */
    public function render_admin_page() {
        include_once ACPH_PLUGIN_DIR . 'templates/admin-page.php';
    }

    /**
     * AJAX handler for getting customers
     */
    public function ajax_get_customers() {
        // Check nonce
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acph_nonce')) {
            wp_send_json_error('Invalid nonce');
        }

        // Check permissions
        if (!current_user_can('manage_woocommerce')) {
            wp_send_json_error('Permission denied');
        }

        $search_term = isset($_POST['search']) ? sanitize_text_field($_POST['search']) : '';
        $customers = $this->get_customers($search_term);

        wp_send_json_success($customers);
    }

    /**
     * Get customers with search filter
     */
    private function get_customers($search_term = '') {
        $args = array(
            'role' => 'customer',
            'number' => 50,
            'orderby' => 'display_name',
            'order' => 'ASC',
        );

        if (!empty($search_term)) {
            $args['search'] = '*' . $search_term . '*';
            $args['search_columns'] = array('user_login', 'user_email', 'display_name');
        }

        $user_query = new WP_User_Query($args);
        $customers = array();

        foreach ($user_query->get_results() as $user) {
            $customers[] = array(
                'id' => $user->ID,
                'name' => $user->display_name,
                'email' => $user->user_email,
            );
        }

        return $customers;
    }

    /**
     * AJAX handler for getting customer purchases
     */
    public function ajax_get_customer_purchases() {
        // Check nonce
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'acph_nonce')) {
            wp_send_json_error('Invalid nonce');
        }

        // Check permissions
        if (!current_user_can('manage_woocommerce')) {
            wp_send_json_error('Permission denied');
        }

        // Get customer ID
        $customer_id = isset($_POST['customer_id']) ? intval($_POST['customer_id']) : 0;
        if (empty($customer_id)) {
            wp_send_json_error('Invalid customer ID');
        }

        // Get purchases
        $purchases = $this->get_customer_purchases($customer_id);
        wp_send_json_success($purchases);
    }

    /**
     * Get all products purchased by a customer
     */
    public function get_customer_purchases($customer_id) {
        // Get customer orders (completed + processing)
        $customer_orders = wc_get_orders(array(
            'limit' => -1,
            'customer_id' => $customer_id,
            'status' => wc_get_is_paid_statuses(),
            'return' => 'ids',
        ));

        if (empty($customer_orders)) {
            return array();
        }

        $purchases = array();
        
        // Loop through orders and get product details
        foreach ($customer_orders as $order_id) {
            $order = wc_get_order($order_id);
            $order_date = $order->get_date_created()->date('Y-m-d H:i:s');
            $order_number = $order->get_order_number();
            
            foreach ($order->get_items() as $item) {
                $product_id = $item->get_product_id();
                $product = wc_get_product($product_id);
                
                if (!$product) {
                    continue;
                }
                
                $product_key = $product_id;
                
                // If this is the first time we've seen this product
                if (!isset($purchases[$product_key])) {
                    $purchases[$product_key] = array(
                        'product_id' => $product_id,
                        'name' => $product->get_name(),
                        'sku' => $product->get_sku(),
                        'price' => $product->get_price(),
                        'total_quantity' => 0,
                        'orders' => array(),
                    );
                }
                
                // Add order details
                $purchases[$product_key]['orders'][] = array(
                    'order_id' => $order_id,
                    'order_number' => $order_number,
                    'date' => $order_date,
                    'quantity' => $item->get_quantity(),
                    'total' => $item->get_total(),
                );
                
                // Update total quantity
                $purchases[$product_key]['total_quantity'] += $item->get_quantity();
            }
        }
        
        // Convert to indexed array
        return array_values($purchases);
    }
}
