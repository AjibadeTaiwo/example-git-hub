<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

$ordersFile = 'orders.json';
$orders = file_exists($ordersFile) ? json_decode(file_get_contents($ordersFile), true) : [];

echo "<h1>All Orders</h1>";

foreach ($orders as $index => $order) {
    echo "<h2>Order #" . ($index + 1) . "</h2>";
    echo "Name: " . htmlspecialchars($order['name']) . "<br>";
    echo "Phone: " . htmlspecialchars($order['phone']) . "<br>";
    echo "Address: " . htmlspecialchars($order['address']) . "<br>";
    echo "Payment: " . htmlspecialchars($order['payment']) . "<br>";
    echo "Cart: <ul>";
    foreach ($order['cart'] as $item) {
        echo "<li>" . htmlspecialchars($item['name']) . " x" . $item['qty'] . "</li>";
    }
    echo "</ul>";
    echo "Total: " . htmlspecialchars($order['total']) . "<br>";
    echo "Timestamp: " . htmlspecialchars($order['timestamp']) . "<hr>";
}
?>
<a href="logout.php">Logout</a>