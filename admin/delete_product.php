<?php
session_start();
require_once __DIR__ . '/../db_connect.php';

// 1. Admin Login Check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.html");
    exit();
}

// Check product_id
if (!isset($_GET['product_id']) || empty($_GET['product_id'])) {
    header("Location: products.php?error=Invalid+ID");
    exit();
}

// Convert to integer to ensure correct data type for deletion
$productId = (int)$_GET['product_id']; 

// If the ID is 0 after conversion (e.g., non-numeric data was passed), stop.
if ($productId === 0) {
    header("Location: products.php?error=Invalid+ID");
    exit();
}


try {
    // Optional: Temporarily disable foreign key checks if deletion is failing due to linked records (USE WITH CAUTION)
    // $pdo->exec('SET FOREIGN_KEY_CHECKS = 0'); 
    
    // 2. Use 'product_id' in the SQL DELETE query
    $stmt = $pdo->prepare("DELETE FROM products WHERE product_id = :product_id");
    $stmt->execute([':product_id' => $productId]);

    // Optional: Re-enable foreign key checks
    // $pdo->exec('SET FOREIGN_KEY_CHECKS = 1'); 

    // 3. Redirect after successful deletion
    header("Location: products.php?success=delete");
    exit();
} catch (Exception $e) {
    // Log the error for debugging, display a generic message to the user
    // error_log("Product Delete Error: " . $e->getMessage()); 
    header("Location: products.php?error=db_error");
    exit();
}
?>