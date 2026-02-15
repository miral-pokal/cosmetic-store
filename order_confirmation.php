<?php
session_start();

if (!isset($_SESSION['order_confirmation'])) {
    header('Location: index.php');
    exit;
}

$order = $_SESSION['order_confirmation'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - ElixBeauty</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <style>
        .confirmation-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            text-align: center;
        }
        
        .success-icon {
            font-size: 5rem;
            color: #27ae60;
            margin-bottom: 20px;
        }
        
        .confirmation-title {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 20px;
        }
        
        .confirmation-message {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 40px;
            line-height: 1.6;
        }
        
        .order-details {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 30px;
            margin-bottom: 30px;
            text-align: left;
        }
        
        .order-details h3 {
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #a55f37;
            text-align: center;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        
        .detail-row:last-child {
            border-bottom: none;
            font-weight: bold;
            font-size: 18px;
            color: #333;
        }
        
        .action-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 15px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            display: inline-block;
        }
        
        .btn-primary {
            background: #a55f37;
            color: white;
        }
        
        .btn-primary:hover {
            background: #c3825c;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #333;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #555;
            transform: translateY(-2px);
        }
        
        .whatsapp-btn {
            background: #25d366;
            color: white;
        }
        
        .whatsapp-btn:hover {
            background: #128c7e;
            transform: translateY(-2px);
        }
        
        .delivery-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 20px 0;
            text-align: left;
        }
        
        .delivery-info h4 {
            color: #333;
            margin-bottom: 15px;
        }
        
        .delivery-info ul {
            list-style: none;
            padding: 0;
        }
        
        .delivery-info li {
            margin-bottom: 10px;
            padding-left: 20px;
            position: relative;
        }
        
        .delivery-info li:before {
            content: "✓";
            color: #27ae60;
            font-weight: bold;
            position: absolute;
            left: 0;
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
                </li>
            </ul>
        </nav>
    </header>

    <div class="confirmation-container">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        
        <h1 class="confirmation-title">Order Confirmed!</h1>
        
        <p class="confirmation-message">
            Thank you for your order, <strong><?php echo htmlspecialchars($order['customer_name']); ?></strong>!<br>
            We've received your order and will begin processing it right away.
        </p>
        
        <div class="order-details">
            <h3>Order Details</h3>
            
            <div class="detail-row">
                <span>Order ID:</span>
                <span><?php echo htmlspecialchars($order['order_id']); ?></span>
            </div>
            
            <div class="detail-row">
                <span>Customer Name:</span>
                <span><?php echo htmlspecialchars($order['customer_name']); ?></span>
            </div>
            
            <div class="detail-row">
                <span>Payment Method:</span>
                <span>
                    <?php 
                    switch($order['payment_method']) {
                        case 'cod':
                            echo 'Cash on Delivery';
                            break;
                        case 'upi':
                            echo 'UPI Payment';
                            break;
                        case 'card':
                            echo 'Credit/Debit Card';
                            break;
                        default:
                            echo 'Cash on Delivery';
                    }
                    ?>
                </span>
            </div>
            
            <div class="detail-row">
                <span>Total Amount:</span>
                <span>₹<?php echo number_format($order['total_amount'], 2); ?></span>
            </div>
            
            <div class="detail-row">
                <span>Order Date:</span>
                <span><?php echo date('F j, Y, g:i a'); ?></span>
            </div>
        </div>
        
        <div class="delivery-info">
            <h4>What happens next?</h4>
            <ul>
                <li>We'll send you an email confirmation with order details</li>
                <li>Our team will process and pack your order within 24 hours</li>
                <li>You'll receive tracking information once shipped</li>
                <li>Expected delivery: 3-5 business days</li>
            </ul>
        </div>
        
        <div class="action-buttons">
            <a href="index.php" class="btn btn-primary">Continue Shopping</a>
            <a href="makeup.html" class="btn btn-secondary">Shop More</a>
            <a href="https://wa.me/919876543210?text=Hi, I have a question about my order <?php echo $order['order_id']; ?>" 
               class="btn whatsapp-btn" target="_blank">
                <i class="fab fa-whatsapp"></i> Contact Support
            </a>
        </div>
    </div>

    <script>
        // Clear order confirmation from session after displaying
        setTimeout(() => {
            fetch('clear_order_session.php', { method: 'POST' });
        }, 5000);
    </script>
</body>
</html>










