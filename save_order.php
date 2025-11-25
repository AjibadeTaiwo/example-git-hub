 <?php
 // Get POST data
$order = [
    'name' => $_POST['name'] ?? '',
    'phone' => $_POST['phone'] ?? '',
    'address' => $_POST['address'] ?? '',
    'payment' => $_POST['payment'] ?? '',
    'cart' => $_POST['cart'] ?? [], // should be an array of items
    'total' => $_POST['total'] ?? 0,
    'timestamp' => date('Y-m-d H:i:s')
];

// Load existing orders
$ordersFile = 'orders.json';
$orders = file_exists($ordersFile) ? json_decode(file_get_contents($ordersFile), true) : [];

// Add new order
$orders[] = $order;

// Save back to JSON
file_put_contents($ordersFile, json_encode($orders, JSON_PRETTY_PRINT));

// Optionally redirect or return JSON
echo json_encode(['status' => 'success', 'message' => 'Order saved!']);
?>