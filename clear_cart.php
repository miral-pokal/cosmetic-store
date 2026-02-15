<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Clear cart from session
    if (isset($_SESSION['cart'])) {
        unset($_SESSION['cart']);
    }
    
    // Clear cart count from session
    if (isset($_SESSION['cart_count'])) {
        unset($_SESSION['cart_count']);
    }
    
    echo json_encode(['success' => true, 'message' => 'Cart cleared successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>










