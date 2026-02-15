<?php
session_start();

// Clear order confirmation from session
if (isset($_SESSION['order_confirmation'])) {
    unset($_SESSION['order_confirmation']);
}

echo json_encode(['success' => true]);
?>










