/**
 * Admin JavaScript for Alynt Customer Purchase History
 */
(function($) {
    'use strict';

    // Store the currently selected customer
    let selectedCustomer = null;
    let customerPurchases = [];

    // Initialize when document is ready
    $(document).ready(function() {
        initCustomerSearch();
        initPrintButton();
    });

    /**
     * Initialize customer search functionality
     */
    function initCustomerSearch() {
        const $searchInput = $('#acph-customer-search');
        const $resultsContainer = $('#acph-customer-results');
        let searchTimeout;

        // Handle search input
        $searchInput.on('input', function() {
            const searchTerm = $(this).val().trim();
            
            // Clear previous timeout
            clearTimeout(searchTimeout);
            
            // Hide results if search term is empty
            if (searchTerm === '') {
                $resultsContainer.hide().empty();
                return;
            }
            
            // Set timeout to prevent too many requests
            searchTimeout = setTimeout(function() {
                searchCustomers(searchTerm);
            }, 300);
        });

        // Hide results when clicking outside
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.acph-search-container').length) {
                $resultsContainer.hide();
            }
        });
    }

    /**
     * Search for customers via AJAX
     */
    function searchCustomers(searchTerm) {
        const $resultsContainer = $('#acph-customer-results');
        
        $.ajax({
            url: acph_data.ajax_url,
            type: 'POST',
            data: {
                action: 'acph_get_customers',
                nonce: acph_data.nonce,
                search: searchTerm
            },
            beforeSend: function() {
                $resultsContainer.html('<div class="acph-loading-results">' + acph_data.strings.loading + '</div>').show();
            },
            success: function(response) {
                if (response.success && response.data) {
                    renderCustomerResults(response.data);
                } else {
                    $resultsContainer.html('<div class="acph-no-results">No customers found</div>');
                }
            },
            error: function() {
                $resultsContainer.html('<div class="acph-error">' + acph_data.strings.error + '</div>');
            }
        });
    }

    /**
     * Render customer search results
     */
    function renderCustomerResults(customers) {
        const $resultsContainer = $('#acph-customer-results');
        
        if (customers.length === 0) {
            $resultsContainer.html('<div class="acph-no-results">No customers found</div>');
            return;
        }
        
        let html = '';
        
        customers.forEach(function(customer) {
            html += '<div class="acph-customer-item" data-id="' + customer.id + '" data-name="' + customer.name + '" data-email="' + customer.email + '">';
            html += '<div class="acph-customer-name">' + customer.name + '</div>';
            html += '<div class="acph-customer-email">' + customer.email + '</div>';
            html += '</div>';
        });
        
        $resultsContainer.html(html).show();
        
        // Bind click event to customer items
        $('.acph-customer-item').on('click', function() {
            const customerId = $(this).data('id');
            const customerName = $(this).data('name');
            const customerEmail = $(this).data('email');
            
            selectCustomer({
                id: customerId,
                name: customerName,
                email: customerEmail
            });
            
            // Hide results
            $resultsContainer.hide();
            
            // Clear search input
            $('#acph-customer-search').val('');
        });
    }

    /**
     * Select a customer and load their purchase history
     */
    function selectCustomer(customer) {
        selectedCustomer = customer;
        
        // Update customer info display
        const $customerInfo = $('#acph-customer-info');
        let html = '<p><strong>' + customer.name + '</strong><br>';
        html += '<span class="acph-customer-email">' + customer.email + '</span></p>';
        $customerInfo.html(html);
        
        // Load purchase history
        loadCustomerPurchases(customer.id);
    }

    /**
     * Load customer purchase history via AJAX
     */
    function loadCustomerPurchases(customerId) {
        // Show loading
        $('#acph-loading').show();
        $('#acph-purchases-container').hide();
        $('#acph-no-purchases').hide();
        $('#acph-print-button').prop('disabled', true);
        
        $.ajax({
            url: acph_data.ajax_url,
            type: 'POST',
            data: {
                action: 'acph_get_customer_purchases',
                nonce: acph_data.nonce,
                customer_id: customerId
            },
            success: function(response) {
                $('#acph-loading').hide();
                
                if (response.success && response.data) {
                    customerPurchases = response.data;
                    
                    if (customerPurchases.length > 0) {
                        renderPurchaseHistory(customerPurchases);
                        $('#acph-purchases-container').show();
                        $('#acph-print-button').prop('disabled', false);
                    } else {
                        $('#acph-no-purchases').show();
                    }
                } else {
                    $('#acph-no-purchases').show();
                }
            },
            error: function() {
                $('#acph-loading').hide();
                $('#acph-no-purchases').show();
            }
        });
    }

    /**
     * Render purchase history table
     */
    function renderPurchaseHistory(purchases) {
        const $tableBody = $('#acph-purchases-body');
        let html = '';
        
        purchases.forEach(function(product) {
            html += '<tr>';
            html += '<td>' + product.name + '</td>';
            html += '<td>' + (product.sku || 'N/A') + '</td>';
            html += '<td>' + product.total_quantity + '</td>';
            html += '<td>' + formatPrice(product.price) + '</td>';
            html += '<td>';
            
            if (product.orders && product.orders.length > 0) {
                html += '<ul class="acph-order-details">';
                
                product.orders.forEach(function(order) {
                    html += '<li>';
                    html += '<div class="acph-order-number">Order #' + order.order_number + '</div>';
                    html += '<div class="acph-order-date">' + formatDate(order.date) + '</div>';
                    html += '<div class="acph-order-quantity">Quantity: ' + order.quantity + '</div>';
                    html += '<div class="acph-order-total">Total: ' + formatPrice(order.total) + '</div>';
                    html += '</li>';
                });
                
                html += '</ul>';
            } else {
                html += 'No order details available';
            }
            
            html += '</td>';
            html += '</tr>';
        });
        
        $tableBody.html(html);
    }

    /**
     * Initialize print button
     */
    function initPrintButton() {
        $('#acph-print-button').on('click', function() {
            if (!selectedCustomer || customerPurchases.length === 0) {
                return;
            }
            
            preparePrintView();
            window.print();
        });
    }

    /**
     * Prepare print view
     */
    function preparePrintView() {
        if (!selectedCustomer) {
            return;
        }
        
        // Set customer info in print template
        const $printCustomerInfo = $('#acph-print-customer-info');
        let html = '<p><strong>Customer: ' + selectedCustomer.name + '</strong><br>';
        html += '<span class="acph-customer-email">Email: ' + selectedCustomer.email + '</span></p>';
        $printCustomerInfo.html(html);
        
        // Set current date
        $('#acph-print-date').text(formatDate(new Date().toISOString()));
        
        // Copy purchase data to print template
        const $printBody = $('#acph-print-body');
        $printBody.html($('#acph-purchases-body').html());
        
        // Show print template and hide regular content
        $('#acph-print-template').show();
        
        // Ensure the table takes full width and any notifications are hidden
        $('body').addClass('acph-printing');
        
        // Add event listener to remove the class after printing
        window.addEventListener('afterprint', function() {
            $('body').removeClass('acph-printing');
            $('#acph-print-template').hide();
        }, {once: true});
        
        // Log for debugging
        console.log('Print view prepared for customer:', selectedCustomer.name);
    }

    /**
     * Format price with currency symbol
     */
    function formatPrice(price) {
        if (!price) {
            return 'N/A';
        }
        
        // This is a simple formatter, you might want to use WooCommerce's currency formatting
        return '$' + parseFloat(price).toFixed(2);
    }

    /**
     * Format date string
     */
    function formatDate(dateString) {
        if (!dateString) {
            return '';
        }
        
        const date = new Date(dateString);
        
        // Get timezone name using Intl.DateTimeFormat
        const timeZoneName = Intl.DateTimeFormat().resolvedOptions().timeZone;
        
        // Get timezone abbreviation if available
        let timeZoneAbbr = '';
        try {
            // Try to get the short timezone name (like EST, GMT, etc.)
            timeZoneAbbr = new Intl.DateTimeFormat('en', { 
                timeZoneName: 'short',
                timeZone: timeZoneName
            }).formatToParts(date).find(part => part.type === 'timeZoneName')?.value || '';
        } catch (e) {
            // Fallback to numeric offset if the above fails
            const offset = date.getTimezoneOffset();
            const offsetHours = Math.abs(Math.floor(offset / 60));
            const offsetMinutes = Math.abs(offset % 60);
            const offsetSign = offset <= 0 ? '+' : '-';
            
            timeZoneAbbr = offsetMinutes > 0 
                ? `UTC ${offsetSign}${offsetHours}:${offsetMinutes.toString().padStart(2, '0')}` 
                : `UTC ${offsetSign}${offsetHours}`;
        }
        
        return date.toLocaleDateString() + ' ' + date.toLocaleTimeString() + ' ' + timeZoneAbbr;
    }

})(jQuery);
