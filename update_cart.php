<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $index = $_POST['index'] ?? '';
    $change = $_POST['change'] ?? 0;
    
    if (!isset($_SESSION['cart']) || !isset($_SESSION['cart'][$index])) {
        echo json_encode(['success' => false, 'message' => 'Cart item not found']);
        exit;
    }
    
    $new_quantity = $_SESSION['cart'][$index]['quantity'] + $change;
    
    if ($new_quantity <= 0) {
        // Remove item if quantity becomes 0 or negative
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Reindex array
    } else {
        $_SESSION['cart'][$index]['quantity'] = $new_quantity;
    }
    
    // Calculate updated total items in cart
    $total_items = 0;
    if (isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $item) {
            $total_items += $item['quantity'];
        }
    }
    $_SESSION['cart_count'] = $total_items;
    
    echo json_encode([
        'success' => true, 
        'message' => 'Cart updated successfully',
        'cart_count' => $total_items
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
