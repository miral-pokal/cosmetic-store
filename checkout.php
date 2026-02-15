<?php
session_start();

// Check if cart exists and has items
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: index.html');
    exit();
}

$cart_items = $_SESSION['cart'] ?? [];
$total = 0;

// Safely calculate total with error checking - using correct cart keys
foreach ($cart_items as $item) {
    if (isset($item['product_price']) && isset($item['quantity'])) {
        $total += (float)$item['product_price'] * (int)$item['quantity'];
    }
}

$shipping = 50; // Fixed shipping cost
$tax = $total * 0.18; // 18% GST
$grand_total = $total + $shipping + $tax;

// Debug: Let's see what's in the cart
// echo "<pre>"; print_r($cart_items); echo "</pre>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - ELIXBEAUTY</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Checkout specific styles */
        .checkout-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
        }
        
        .checkout-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .section-title {
            font-size: 24px;
            font-weight: 600;
            color: #5b3d2e;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }
        
        .cart-items {
            margin-bottom: 30px;
        }
        
        .cart-item {
            display: grid;
            grid-template-columns: auto 1fr auto auto;
            gap: 20px;
            align-items: center;
            padding: 20px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .item-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #f0f0f0;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #9a5c3b;
        }
        
        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .item-details h4 {
            margin: 0 0 5px 0;
            color: #5b3d2e;
            font-size: 16px;
            font-weight: 600;
        }
        
        .item-details p {
            margin: 0;
            color: #666;
            font-size: 14px;
        }
        
        .item-quantity {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .quantity-btn {
            width: 30px;
            height: 30px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .quantity-btn:hover {
            background: #f0f0f0;
            border-color: #9a5c3b;
        }
        
        .item-price {
            font-weight: 600;
            color: #9a5c3b;
            font-size: 18px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #5b3d2e;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #9a5c3b;
            box-shadow: 0 0 0 3px rgba(154, 92, 59, 0.1);
        }
        
        .form-row .form-group:last-child {
            grid-column: 1 / -1;
        }
        
        .payment-options {
            display: grid;
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .payment-option {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .payment-option:hover {
            border-color: #9a5c3b;
        }
        
        .payment-option.selected {
            border-color: #9a5c3b;
            background: rgba(154, 92, 59, 0.05);
        }
        
        .payment-option input[type="radio"] {
            margin: 0;
        }
        
        .payment-option i {
            font-size: 20px;
            color: #9a5c3b;
        }
        
        .order-summary {
            position: sticky;
            top: 20px;
        }
        
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding: 10px 0;
        }
        
        .summary-item.total {
            border-top: 2px solid #f0f0f0;
            padding-top: 20px;
            margin-top: 20px;
            font-size: 18px;
            font-weight: 600;
        }
        
        .summary-item.grand-total {
            font-size: 22px;
            color: #9a5c3b;
            border-top: 2px solid #9a5c3b;
        }
        
        .place-order-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #9a5c3b, #b87a5a);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            font-family: 'Segoe UI', sans-serif;
        }
        
        .place-order-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(154, 92, 59, 0.3);
        }
        
        .back-to-cart {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #9a5c3b;
            text-decoration: none;
            font-weight: 500;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        
        .back-to-cart:hover {
            color: #7a4a2f;
        }
        
        .coupon-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .coupon-input {
            display: flex;
            gap: 10px;
        }
        
        .coupon-input input {
            flex: 1;
        }
        
        .apply-coupon-btn {
            padding: 12px 20px;
            background: #9a5c3b;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .apply-coupon-btn:hover {
            background: #7a4a2f;
        }
        
        .empty-cart {
            text-align: center;
            padding: 40px;
            color: #666;
        }
        
        .empty-cart i {
            font-size: 48px;
            color: #ddd;
            margin-bottom: 20px;
        }
        
        .debug-info {
            background: #f8f9fa;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            font-family: monospace;
            font-size: 12px;
        }
        
        @media (max-width: 768px) {
            .checkout-container {
                grid-template-columns: 1fr;
                gap: 20px;
                padding: 20px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .cart-item {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 15px;
            }
            
            .item-image {
                width: 100px;
                height: 100px;
                margin: 0 auto;
            }
        }
    </style>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <p>Free Shipping on Orders Above ₹999 | Use Code: FREESHIP</p>
    </div>

    <!-- Header -->
    <header class="main-header">
        <div class="logo-section">
            <img src="img/logo.png" alt="ELIXBEAUTY" class="logo">
            <span class="brand-name">ELIXBEAUTY</span>
        </div>
        
        <div class="search-section">
            <input type="text" placeholder="Search for products...">
            <button><i class="fas fa-search"></i></button>
        </div>
        
        <div class="actions">
            <button class="sign-in">Sign In</button>
            <a href="cart.php" class="cart">
                <i class="fas fa-shopping-bag" style="font-size: 24px; color: #9a5c3b;"></i>
                <?php if (count($cart_items) > 0): ?>
                    <span style="position: absolute; top: -8px; right: -8px; background: #9a5c3b; color: white; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 600;"><?php echo count($cart_items); ?></span>
                <?php endif; ?>
            </a>
        </div>
    </header>

    <!-- Navigation Menu -->
    <nav class="nav-menu">
        <a href="index.html">Home</a>
        <a href="makeup.html">Makeup</a>
        <a href="natural.html">Natural</a>
        <a href="hair.html">Hair</a>
        <a href="about.html">About</a>
        <a href="contact.html">Contact</a>
    </nav>

    <!-- Main Content -->
    <main>
        <div class="checkout-container">
            <!-- Left Column - Checkout Forms -->
            <div class="checkout-left">
                <a href="cart.php" class="back-to-cart">
                    <i class="fas fa-arrow-left"></i>
                    Back to Cart
                </a>
                
                <!-- Cart Items Section -->
                <div class="checkout-section">
                    <h2 class="section-title">Cart Items</h2>
                    <div class="cart-items">
                        <?php if (!empty($cart_items)): ?>
                            <?php foreach ($cart_items as $index => $item): ?>
                            <div class="cart-item">
                                <div class="item-image">
                                    <?php 
                                    $image_path = $item['product_image'] ?? '';
                                    if ($image_path && file_exists($image_path)): ?>
                                        <img src="<?php echo htmlspecialchars($image_path); ?>" 
                                             alt="<?php echo htmlspecialchars($item['product_name'] ?? 'Product'); ?>">
                                    <?php else: ?>
                                        <i class="fas fa-image"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="item-details">
                                    <h4><?php echo htmlspecialchars($item['product_name'] ?? 'Product Name'); ?></h4>
                                    <p>Product ID: <?php echo htmlspecialchars($item['product_id'] ?? 'N/A'); ?></p>
                                    <p style="color: #9a5c3b; font-weight: 500;">₹<?php echo number_format($item['product_price'] ?? 0, 2); ?> each</p>
                                </div>
                                <div class="item-quantity">
                                    <button class="quantity-btn" onclick="updateQuantity(<?php echo $index; ?>, -1)">-</button>
                                    <span style="font-weight: 600; min-width: 20px; text-align: center;"><?php echo $item['quantity'] ?? 1; ?></span>
                                    <button class="quantity-btn" onclick="updateQuantity(<?php echo $index; ?>, 1)">+</button>
                                </div>
                                <div class="item-price">
                                    ₹<?php echo number_format(($item['product_price'] ?? 0) * ($item['quantity'] ?? 1), 2); ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-cart">
                                <i class="fas fa-shopping-cart"></i>
                                <h3>Your cart is empty</h3>
                                <p>Add some products to continue shopping</p>
                                <a href="index.html" style="display: inline-block; margin-top: 20px; padding: 12px 24px; background: #9a5c3b; color: white; text-decoration: none; border-radius: 8px;">Continue Shopping</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Shipping Information -->
                <div class="checkout-section">
                    <h2 class="section-title">Shipping Information</h2>
                    <form id="shipping-form" action="process_order.php" method="POST">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first-name">First Name *</label>
                                <input type="text" id="first-name" name="first_name" required>
                            </div>
                            <div class="form-group">
                                <label for="last-name">Last Name *</label>
                                <input type="text" id="last-name" name="last_name" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number *</label>
                            <input type="tel" id="phone" name="phone" required>
                        </div>
                        <div class="form-group">
                            <label for="address">Street Address *</label>
                            <input type="text" id="address" name="address" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">City *</label>
                                <input type="text" id="city" name="city" required>
                            </div>
                            <div class="form-group">
                                <label for="state">State *</label>
                                <input type="text" id="state" name="state" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="pincode">Pincode *</label>
                                <input type="text" id="pincode" name="pincode" required>
                            </div>
                            <div class="form-group">
                                <label for="country">Country *</label>
                                <select id="country" name="country" required>
                                    <option value="">Select Country</option>
                                    <option value="India" selected>India</option>
                                    <option value="USA">USA</option>
                                    <option value="UK">UK</option>
                                    <option value="Canada">Canada</option>
                                    <option value="Australia">Australia</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="notes">Order Notes (Optional)</label>
                            <textarea id="notes" name="notes" rows="3" placeholder="Any special instructions for delivery..."></textarea>
                        </div>
                        
                        <!-- Hidden fields for order processing -->
                        <input type="hidden" name="payment_method" id="hidden_payment_method" value="cod">
                        <input type="hidden" name="total_amount" value="<?php echo $grand_total; ?>">
                    </form>
                </div>

                <!-- Payment Method -->
                <div class="checkout-section">
                    <h2 class="section-title">Payment Method</h2>
                    <div class="payment-options">
                        <div class="payment-option" onclick="selectPayment('cod')">
                            <input type="radio" name="payment_method" value="cod" id="cod" checked>
                            <i class="fas fa-money-bill-wave"></i>
                            <div>
                                <strong>Cash on Delivery</strong>
                                <p>Pay when you receive your order</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Order Summary -->
            <div class="checkout-right">
                <div class="checkout-section order-summary">
                    <h2 class="section-title">Order Summary</h2>
                    
                    <!-- Coupon Section -->
                    <div class="coupon-section">
                        <h4>Have a coupon?</h4>
                        <div class="coupon-input">
                            <input type="text" placeholder="Enter coupon code" id="coupon-code">
                            <button type="button" class="apply-coupon-btn" onclick="applyCoupon()">Apply</button>
                        </div>
                    </div>
                    
                    <!-- Summary Items -->
                    <div class="summary-item">
                        <span>Subtotal (<?php echo count($cart_items); ?> items)</span>
                        <span>₹<?php echo number_format($total, 2); ?></span>
                    </div>
                    <div class="summary-item">
                        <span>Shipping</span>
                        <span>₹<?php echo number_format($shipping, 2); ?></span>
                    </div>
                    <div class="summary-item">
                        <span>Tax (GST 18%)</span>
                        <span>₹<?php echo number_format($tax, 2); ?></span>
                    </div>
                    <div class="summary-item total">
                        <span>Total</span>
                        <span>₹<?php echo number_format($grand_total, 2); ?></span>
                    </div>
                    
                    <!-- Place Order Button -->
                    <button class="place-order-btn" onclick="placeOrder()">
                        <i class="fas fa-lock"></i>
                        Place Order - ₹<?php echo number_format($grand_total, 2); ?>
                    </button>
                    
                    <p style="text-align: center; margin-top: 15px; color: #666; font-size: 12px;">
                        <i class="fas fa-shield-alt"></i>
                        Your payment information is secure and encrypted
                    </p>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-container">
            <div class="subscribe-section">
                <h4>SUBSCRIBE TO OUR NEWSLETTER</h4>
                <p>Get the latest updates on new products and upcoming sales</p>
                <form class="subscribe-form">
                    <input type="email" placeholder="Your email address">
                    <button type="submit">SUBSCRIBE</button>
                </form>
            </div>
            
            <div class="links-section">
                <h4>QUICK LINKS</h4>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="makeup.html">Makeup</a></li>
                    <li><a href="natural.html">Natural</a></li>
                    <li><a href="hair.html">Hair</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="contact.html">Contact</a></li>
                </ul>
            </div>
            
            <div class="contact-section">
                <h4>CONTACT INFO</h4>
                <ul>
                    <li>Email: info@elixbeauty.com</li>
                    <li>Phone: +91 98765 43210</li>
                    <li>Address: Mumbai, Maharashtra, India</li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2024 ELIXBEAUTY. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Select payment method
        function selectPayment(method) {
            // Remove selected class from all options
            document.querySelectorAll('.payment-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            // Add selected class to clicked option
            event.currentTarget.classList.add('selected');
            
            // Check the radio button
            document.getElementById(method).checked = true;
            
            // Update hidden field
            document.getElementById('hidden_payment_method').value = method;
        }
        
        // Update cart item quantity
        function updateQuantity(index, change) {
            // This would typically make an AJAX call to update the cart
            // For now, we'll just show an alert
            alert('Quantity update functionality will be implemented with backend integration');
        }
        
        // Apply coupon
        function applyCoupon() {
            const couponCode = document.getElementById('coupon-code').value.trim();
            if (couponCode) {
                alert('Coupon functionality will be implemented with backend integration');
            } else {
                alert('Please enter a coupon code');
            }
        }
        
        // Place order
        function placeOrder() {
            // Validate form
            const form = document.getElementById('shipping-form');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            
            // Get payment method
            const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
            document.getElementById('hidden_payment_method').value = paymentMethod;
            
            // Show confirmation
            if (confirm('Are you sure you want to place this order?')) {
                // Submit the form
                form.submit();
            }
        }
        
        // Initialize payment selection
        document.addEventListener('DOMContentLoaded', function() {
            // Select COD by default
            document.querySelector('.payment-option').classList.add('selected');
        });
    </script>
</body>
</html>
