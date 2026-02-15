<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $index = $_POST['index'] ?? '';
    
    if (!isset($_SESSION['cart']) || !isset($_SESSION['cart'][$index])) {
        echo json_encode(['success' => false, 'message' => 'Cart item not found']);
        exit;
    }
    
    // Remove the item
    unset($_SESSION['cart'][$index]);
    
    // Reindex the array to maintain sequential indices
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    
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
        'message' => 'Item removed from cart successfully',
        'cart_count' => $total_items
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>
