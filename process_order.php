<?php
session_start();
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cart.php');
    exit;
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

try {
    // Get form data
    $firstName = $_POST['first_name'] ?? '';
    $lastName = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $address = $_POST['address'] ?? '';
    $city = $_POST['city'] ?? '';
    $state = $_POST['state'] ?? '';
    $zipCode = $_POST['pincode'] ?? '';
    $country = $_POST['country'] ?? '';
    $notes = $_POST['notes'] ?? '';
    $payment_method = $_POST['payment_method'] ?? 'cod';
    $total_amount = $_POST['total_amount'] ?? 0;
    
    // Validate required fields
    if (empty($firstName) || empty($lastName) || empty($email) || empty($phone) || 
        empty($address) || empty($city) || empty($state) || empty($zipCode) || empty($country)) {
        throw new Exception('All required fields must be filled');
    }
    
    // Calculate totals
    $subtotal = 0;
    foreach ($_SESSION['cart'] as $item) {
        $subtotal += $item['product_price'] * $item['quantity'];
    }
    $tax = $subtotal * 0.18;
    $total = $subtotal + $tax;
    
    // Generate order ID
    $order_id = 'ORD' . date('Ymd') . rand(1000, 9999);
    
    // Insert order into database
    $stmt = $pdo->prepare("
        INSERT INTO orders (
            order_id, first_name, last_name, email, phone, address, city, 
            state, zip_code, country, notes, payment_method, subtotal, 
            tax, total_amount, order_date, status
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), 'pending'
        )
    ");
    
    $stmt->execute([
        $order_id, $firstName, $lastName, $email, $phone, $address, $city,
        $state, $zipCode, $country, $notes, $payment_method, $subtotal,
        $tax, $total
    ]);
    
    $order_db_id = $pdo->lastInsertId();
    
    // Insert order items
    $stmt = $pdo->prepare("
        INSERT INTO order_items (
            order_id, product_id, product_name, product_price, quantity, total_price
        ) VALUES (?, ?, ?, ?, ?, ?)
    ");
    
    foreach ($_SESSION['cart'] as $item) {
        $item_total = $item['product_price'] * $item['quantity'];
        $stmt->execute([
            $order_db_id, $item['product_id'], $item['product_name'],
            $item['product_price'], $item['quantity'], $item_total
        ]);
    }
    
    // Clear cart after successful order
    unset($_SESSION['cart']);
    
    // Store order details in session for confirmation page
    $_SESSION['order_confirmation'] = [
        'order_id' => $order_id,
        'customer_name' => $firstName . ' ' . $lastName,
        'total_amount' => $total,
        'payment_method' => $payment_method
    ];
    
    // Redirect to confirmation page
    header('Location: order_confirmation.php');
    exit;
    
} catch (Exception $e) {
    // Store error in session
    $_SESSION['order_error'] = $e->getMessage();
    header('Location: checkout.php?error=1');
    exit;
}
?>









