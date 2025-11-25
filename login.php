 <?php
 session_start();

$adminUser = 'admin';
$adminPass = 'password123';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username === $adminUser && $password === $adminPass) {
        $_SESSION['logged_in'] = true;
        header('Location: view_orders.php');
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>

<form method="POST">
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit">Login</button>
</form>
<?php if(isset($error)) echo "<p>$error</p>"; ?>