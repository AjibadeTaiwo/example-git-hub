<?php
// Example: receive order ID or order details
$orderId = $_POST['order_id'] ?? null;

if (!$orderId) {
    echo json_encode(['status' => 'error', 'message' => 'No order ID provided']);
    exit;
}

// Load orders
$ordersFile = 'orders.json';
$orders = file_exists($ordersFile) ? json_decode(file_get_contents($ordersFile), true) : [];

// Simulate marking the order as paid
if (isset($orders[$orderId])) {
    $orders[$orderId]['payment_status'] = 'paid';
    file_put_contents($ordersFile, json_encode($orders, JSON_PRETTY_PRINT));
    echo json_encode(['status' => 'success', 'message' => 'Payment successful']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Order not found']);
}
?>