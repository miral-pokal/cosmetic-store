<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Cart - ElixBeauty</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .test-section { margin: 20px 0; padding: 20px; border: 1px solid #ddd; border-radius: 8px; }
        .cart-info { background: #f0f0f0; padding: 15px; border-radius: 5px; margin: 10px 0; }
        button { padding: 10px 20px; margin: 5px; background: #a55f37; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #c3825c; }
        .product { border: 1px solid #ccc; padding: 15px; margin: 10px 0; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Cart Testing Page</h1>
    
    <div class="test-section">
        <h2>Current Cart Status</h2>
        <div class="cart-info">
            <strong>Cart Items:</strong> <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?><br>
            <strong>Total Quantity:</strong> <?php echo isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0; ?><br>
            <strong>Session Cart Count:</strong> <?php echo isset($_SESSION['cart_count']) ? $_SESSION['cart_count'] : 0; ?>
        </div>
        
        <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
            <h3>Cart Contents:</h3>
            <?php foreach ($_SESSION['cart'] as $index => $item): ?>
                <div class="product">
                    <strong><?php echo htmlspecialchars($item['product_name']); ?></strong><br>
                    Price: ₹<?php echo $item['product_price']; ?><br>
                    Quantity: <?php echo $item['quantity']; ?><br>
                    Total: ₹<?php echo $item['product_price'] * $item['quantity']; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Cart is empty</p>
        <?php endif; ?>
    </div>
    
    <div class="test-section">
        <h2>Test Actions</h2>
        <button onclick="addTestProduct()">Add Test Product</button>
        <button onclick="clearCart()">Clear Cart</button>
        <button onclick="location.reload()">Refresh Page</button>
        <a href="cart.php"><button type="button">Go to Cart Page</button></a>
        <a href="makeup.html"><button type="button">Go to Makeup Page</button></a>
    </div>
    
    <div class="test-section">
        <h2>Local Storage Cart Count</h2>
        <p>Current localStorage cart count: <span id="localStorageCount">0</span></p>
        <button onclick="updateLocalStorageCount()">Update Display</button>
        <button onclick="resetLocalStorage()">Reset localStorage</button>
    </div>

    <script>
        function addTestProduct() {
            const formData = new FormData();
            formData.append('product_id', 'TEST001');
            formData.append('product_name', 'Test Product');
            formData.append('product_price', 100);
            formData.append('product_image', 'img/logo.png');
            formData.append('quantity', 1);

            fetch('add_to_cart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Test product added! Cart count: ' + data.cart_count);
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error adding test product');
            });
        }
        
        function clearCart() {
            if (confirm('Are you sure you want to clear the cart?')) {
                // Clear session cart
                fetch('clear_cart.php', { method: 'POST' })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Clear localStorage
                        localStorage.setItem('cartCount', '0');
                        alert('Cart cleared successfully!');
                        location.reload();
                    } else {
                        alert('Error clearing cart');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error clearing cart');
                });
            }
        }
        
        function updateLocalStorageCount() {
            const count = localStorage.getItem('cartCount') || '0';
            document.getElementById('localStorageCount').textContent = count;
        }
        
        function resetLocalStorage() {
            localStorage.removeItem('cartCount');
            updateLocalStorageCount();
            alert('localStorage cart count reset!');
        }
        
        // Update display on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateLocalStorageCount();
        });
    </script>
</body>
</html>










