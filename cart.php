<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart - ElixBeauty</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        .cart-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        
        .cart-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 30px;
            color: #333;
        }
        
        .cart-items {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .cart-header {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 20px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px 10px 0 0;
            font-weight: bold;
            color: #333;
        }
        
        .cart-item {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr auto;
            gap: 20px;
            padding: 20px;
            border-bottom: 1px solid #eee;
            align-items: center;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .product-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .product-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .product-details h3 {
            margin: 0 0 5px 0;
            color: #333;
        }
        
        .product-details p {
            margin: 0;
            color: #666;
        }
        
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .quantity-btn {
            background: #a55f37;
            color: white;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .quantity-btn:hover {
            background: #c3825c;
        }
        
        .quantity-display {
            font-size: 18px;
            font-weight: bold;
            min-width: 40px;
            text-align: center;
        }
        
        .remove-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 12px;
        }
        
        .remove-btn:hover {
            background: #c0392b;
        }
        
        .cart-summary {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 30px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .summary-row.total {
            font-size: 24px;
            font-weight: bold;
            border-top: 2px solid #eee;
            padding-top: 15px;
            margin-top: 15px;
        }
        
        .checkout-btn {
            background: #000;
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 25px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            margin-top: 20px;
            transition: background 0.3s;
        }
        
        .checkout-btn:hover {
            background: #333;
        }
        
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        
        .empty-cart i {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        .continue-shopping {
            background: #a55f37;
            color: white;
            text-decoration: none;
            padding: 12px 30px;
            border-radius: 25px;
            display: inline-block;
            margin-top: 20px;
            transition: background 0.3s;
        }
        
        .continue-shopping:hover {
            background: #c3825c;
        }
        
        .payment-options {
            margin-top: 20px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .payment-option {
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: border-color 0.3s;
        }
        
        .payment-option:hover {
            border-color: #a55f37;
        }
        
        .payment-option.selected {
            border-color: #a55f37;
            background: #f0f8ff;
        }
        
        .cart-icon {
            position: relative;
            color: white;
            text-decoration: none;
            margin-left: 15px;
        }
        
        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #e74c3c;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <!-- Top banner -->
    <div class="top-banner">
        <p>SHOP OUR NEWEST COLLECTION ON ELIXBEAUTY</p>
    </div>

    <!-- Navigation Bar -->
    <header>
        <nav class="navbar">
            <ul class="nav-links">
                <li><a href="index.php">HOME</a></li>
                <li><a href="makeup.html">MAKEUP</a></li>
                <li><a href="#">BEAUTY CLUB</a></li>
                <li><a href="#">NATURAL</a></li>
                <li><a href="aboutus.html">ABOUT</a></li>
            </ul>

            <h1 class="logo">ELIXBEAUTY</h1>

            <ul class="nav-links right">
                <li><a href="#">SERVICES</a></li>
                <li><a href="#">MISSION</a></li>
                <li><a href="#">HAIR</a></li>
                        <li class="icons">
          <a href="#"><i class="fab fa-etsy"></i></a>
          <a href="#"><i class="fab fa-pinterest"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="cart.php" class="cart-icon" title="Shopping Cart">
            <i class="fas fa-shopping-cart"></i>
            <span class="cart-count" id="cartCount"><?php echo isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0; ?></span>
          </a>
        </li>
            </ul>
        </nav>
    </header>

    <div class="cart-container">
        <h1 class="cart-title">CART</h1>
        
        <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
            <div class="cart-items">
                <div class="cart-header">
                    <div>PRODUCT</div>
                    <div>QUANTITY</div>
                    <div>PRICE</div>
                    <div>TOTAL</div>
                    <div></div>
                </div>
                
                <?php 
                $subtotal = 0;
                foreach ($_SESSION['cart'] as $index => $item): 
                    $item_total = $item['product_price'] * $item['quantity'];
                    $subtotal += $item_total;
                ?>
                    <div class="cart-item" data-index="<?php echo $index; ?>">
                        <div class="product-info">
                            <img src="<?php echo htmlspecialchars($item['product_image']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="product-image">
                            <div class="product-details">
                                <h3><?php echo htmlspecialchars($item['product_name']); ?></h3>
                                <p>Product ID: <?php echo htmlspecialchars($item['product_id']); ?></p>
                            </div>
                        </div>
                        
                        <div class="quantity-controls">
                            <button class="quantity-btn" onclick="updateQuantity(<?php echo $index; ?>, -1)">-</button>
                            <span class="quantity-display"><?php echo $item['quantity']; ?></span>
                            <button class="quantity-btn" onclick="updateQuantity(<?php echo $index; ?>, 1)">+</button>
                        </div>
                        
                        <div>₹<?php echo number_format($item['product_price'], 2); ?></div>
                        
                        <div>₹<?php echo number_format($item_total, 2); ?></div>
                        
                        <button class="remove-btn" onclick="removeItem(<?php echo $index; ?>)">Remove</button>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="cart-summary">
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span>₹<?php echo number_format($subtotal, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Tax:</span>
                    <span>₹<?php echo number_format($subtotal * 0.18, 2); ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total:</span>
                    <span>₹<?php echo number_format($subtotal * 1.18, 2); ?></span>
                </div>
                
                <div class="payment-options">
                    <h3>Payment Options</h3>
                    <div class="payment-option" onclick="selectPayment(this, 'cod')">
                        <strong>Cash on Delivery</strong>
                        <p>Pay when you receive your order</p>
                    </div>
                    
                    </div>
                </div>
                
                <button class="checkout-btn" onclick="proceedToCheckout()">CHECKOUT</button>
            </div>
        <?php else: ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h2>Your cart is empty</h2>
                <p>Looks like you haven't added any products to your cart yet.</p>
                <a href="makeup.html" class="continue-shopping">Continue Shopping</a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function updateQuantity(index, change) {
            fetch('update_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `index=${index}&change=${change}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update cart count in localStorage
                    const currentCount = parseInt(localStorage.getItem('cartCount') || '0');
                    const newCount = Math.max(0, currentCount + change);
                    localStorage.setItem('cartCount', newCount);
                    
                    // Update cart count display
                    document.getElementById('cartCount').textContent = newCount;
                    
                    location.reload();
                } else {
                    alert('Error updating quantity');
                }
            });
        }
        
        function removeItem(index) {
            if (confirm('Are you sure you want to remove this item?')) {
                fetch('remove_from_cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `index=${index}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Get the quantity of the item being removed
                        const cartItems = document.querySelectorAll('.cart-item');
                        const itemToRemove = cartItems[index];
                        const quantityDisplay = itemToRemove.querySelector('.quantity-display');
                        const quantityToRemove = parseInt(quantityDisplay.textContent);
                        
                        // Update cart count in localStorage
                        const currentCount = parseInt(localStorage.getItem('cartCount') || '0');
                        const newCount = Math.max(0, currentCount - quantityToRemove);
                        localStorage.setItem('cartCount', newCount);
                        
                        // Update cart count display
                        document.getElementById('cartCount').textContent = newCount;
                        
                        location.reload();
                    } else {
                        alert('Error removing item');
                    }
                });
            }
        }
        
        function selectPayment(element, method) {
            // Remove selected class from all payment options
            document.querySelectorAll('.payment-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            // Add selected class to clicked option
            element.classList.add('selected');
            
            // Store selected payment method
            localStorage.setItem('selectedPayment', method);
        }
        
        function proceedToCheckout() {
            const selectedPayment = localStorage.getItem('selectedPayment');
            if (!selectedPayment) {
                alert('Please select a payment method');
                return;
            }
            
            // Redirect to checkout page
            window.location.href = 'checkout.php?payment=' + selectedPayment;
        }
        
        // Sync cart count with localStorage on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Get actual cart count from PHP session
            const actualCartCount = <?php echo isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0; ?>;
            
            // Update localStorage with actual count
            localStorage.setItem('cartCount', actualCartCount);
            
            // Update display
            document.getElementById('cartCount').textContent = actualCartCount;
        });
    </script>
</body>
</html>
