<?php
/**
 * order-status-api.php
 * 
 * Self-contained PHP handler exposing a WooCommerce-style REST API endpoint
 * that returns an order's status as JSON.
 * 
 * Supports:
 * - Query parameter ID: ?id=101
 * - RESTful PATH_INFO: /order-status-api.php/101
 */

header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

// Extract Order ID from PATH_INFO or GET parameter
$order_id = 0;

if (isset($_SERVER['PATH_INFO']) && preg_match('#^/(\d+)#', $_SERVER['PATH_INFO'], $matches)) {
    $order_id = (int)$matches[1];
} elseif (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $order_id = (int)$_GET['id'];
}

// Validate Order ID
if ($order_id <= 0) {
    http_response_code(400);
    echo json_encode([
        'code' => 'rest_invalid_param',
        'message' => 'Invalid parameter(s): id',
        'data' => [
            'status' => 400,
            'params' => [
                'id' => 'Order ID must be a positive integer.'
            ]
        ]
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    exit;
}

// Mock database of order statuses
$mock_orders = [
    101 => ['status' => 'processing', 'total' => '49.99', 'currency' => 'USD'],
    102 => ['status' => 'completed',  'total' => '120.00', 'currency' => 'USD'],
    103 => ['status' => 'on-hold',    'total' => '15.50',  'currency' => 'USD'],
    104 => ['status' => 'cancelled',  'total' => '89.00',  'currency' => 'USD'],
    105 => ['status' => 'refunded',   'total' => '30.00',  'currency' => 'USD'],
    106 => ['status' => 'failed',     'total' => '199.99', 'currency' => 'USD'],
];

$order_data = isset($mock_orders[$order_id]) ? $mock_orders[$order_id] : [
    'status' => 'pending',
    'total' => '0.00',
    'currency' => 'USD'
];

// Construct WooCommerce-compatible order status payload
$response = [
    'id' => $order_id,
    'status' => $order_data['status'],
    'currency' => $order_data['currency'],
    'version' => '8.5.0',
    'prices_include_tax' => false,
    'date_created' => gmdate('Y-m-d\TH:i:s\Z'),
    'date_modified' => gmdate('Y-m-d\TH:i:s\Z'),
    'discount_total' => '0.00',
    'discount_tax' => '0.00',
    'shipping_total' => '5.00',
    'shipping_tax' => '0.00',
    'cart_tax' => '0.00',
    'total' => $order_data['total'],
    'total_tax' => '0.00',
    'customer_id' => 1,
    'billing' => [
        'first_name' => 'Demo',
        'last_name' => 'User',
        'email' => 'demo@example.com'
    ],
    'line_items' => [
        [
            'id' => 1,
            'name' => 'Sample Product',
            'product_id' => 42,
            'quantity' => 1,
            'total' => $order_data['total']
        ]
    ]
];

echo json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
