<?php
session_start();
// Use the current directory constant correctly
require_once __DIR__ . '/../db_connect.php';

// 1. Admin Login Check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.html');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: products.php');
    exit();
}

// Get form data
$productId = trim($_POST['product_id'] ?? ''); // This field determines if we are editing
$name = trim($_POST['productName'] ?? '');
$category = trim($_POST['productCategory'] ?? '');
$price = (float)($_POST['productPrice'] ?? 0);
$stock = (int)($_POST['productStock'] ?? 0);
$description = trim($_POST['productDescription'] ?? '');

// Check if we are in Edit mode
$isEditing = !empty($productId);

// Basic Validation
if ($name === '' || $category === '' || $price <= 0) {
    header('Location: products.php?error=invalid');
    exit();
}

// 2. Handle product_id generation (Only for NEW products)
if (!$isEditing) {
    // Generate product_id like CATXXX timestamp-based
    $shortCat = strtoupper(substr(preg_replace('/[^a-zA-Z]/', '', $category), 0, 3));
    $productId = $shortCat . date('YmdHis');
}

$imagePath = null;
// Find existing image path if editing and no new file is uploaded
if ($isEditing && empty($_FILES['productImage']['name'])) {
    // Fetch current image path from database if needed (complex, for simplicity we assume the old path is kept unless a new file is uploaded)
    // For a simple fix, we'll ignore this part and only update if a new file is provided.
    // NOTE: You should ideally fetch the current image path here if you need it.
}

// 3. Image Upload Logic
if (!empty($_FILES['productImage']['name'])) {
    // Corrected constant use to __DIR__
    $uploadDir = __DIR__ . '/../img/products/'; // It's better to use a dedicated folder like 'products'
    $relativeImagePath = 'img/products/'; // Path relative to web root

    if (!is_dir($uploadDir)) {
        @mkdir($uploadDir, 0777, true);
    }

    $ext = pathinfo($_FILES['productImage']['name'], PATHINFO_EXTENSION);
    $safeBase = preg_replace('/[^a-zA-Z0-9_-]/', '_', strtolower($name));
    $filename = $safeBase . '_' . time() . '.' . $ext;
    $target = $uploadDir . $filename;

    if (move_uploaded_file($_FILES['productImage']['tmp_name'], $target)) {
        $imagePath = $relativeImagePath . $filename; // path relative to web root
    }
}

try {
    if ($isEditing) {
        // 4. Update existing product (Edit mode)
        $sql = 'UPDATE products SET 
                    product_name = :name, 
                    product_price = :price, 
                    category = :category, 
                    description = :description, 
                    stock_quantity = :stock';
        
        $params = [
            ':name' => $name,
            ':price' => $price,
            ':category' => strtolower($category),
            ':description' => $description,
            ':stock' => $stock,
            ':product_id' => $productId, // Key for WHERE clause
        ];

        // Only update image path if a new image was uploaded
        if ($imagePath !== null) {
            $sql .= ', product_image = :image';
            $params[':image'] = $imagePath;
        }

        $sql .= ' WHERE product_id = :product_id';

    } else {
        // 5. Insert new product (Add mode)
        $sql = 'INSERT INTO products (product_id, product_name, product_price, product_image, category, description, stock_quantity) 
                VALUES (:product_id, :name, :price, :image, :category, :description, :stock)';
        
        $params = [
            ':product_id' => $productId,
            ':name' => $name,
            ':price' => $price,
            ':image' => $imagePath,
            ':category' => strtolower($category),
            ':description' => $description,
            ':stock' => $stock,
        ];
    }
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    // Redirect with success message
    header('Location: products.php?success=save');
    exit();
} catch (Exception $e) {
    // Handle SQL/DB errors
    // error_log("Product Save Error: " . $e->getMessage()); // Useful for debugging
    header('Location: products.php?error=db');
    exit();
}
?>