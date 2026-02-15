<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>ELIXBEAUTY - Makeup</title>
  <style>
    .add-btn {
  background: #a55f37;
  color: white;
  border: none;
  padding: 10px;
  width: 100%;
  font-size: 14px;
  border-radius: 4px;
  cursor: pointer;
}

.add-btn:hover {
  background: #c3825c;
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

.add-to-cart-success {
  position: fixed;
  top: 20px;
  right: 20px;
  background: #27ae60;
  color: white;
  padding: 15px 20px;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  z-index: 1000;
  transform: translateX(400px);
  transition: transform 0.3s ease;
}

.add-to-cart-success.show {
  transform: translateX(0);
}
  </style>
  <link rel="stylesheet" href="styles.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        <li><a href="makeup.php">MAKEUP</a></li>
        <li><a href="blog.html">BEAUTY CLUB</a></li>
        <li><a href="natural.html">NATURAL</a></li>
        <li><a href="aboutus.html">ABOUT</a></li>
      </ul>

      <h1 class="logo">ELIXBEAUTY</h1>

      <ul class="nav-links right">
        
        <li class="icons">
          <a href="#"><i class="fab fa-etsy"></i></a>
          <a href="#"><i class="fab fa-pinterest"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="cart.php" class="cart-icon" title="Shopping Cart">
            <i class="fas fa-shopping-cart"></i>
            <span class="cart-count" id="cartCount">0</span>
          </a>
        </li>
      </ul>
    </nav>
  </header>

  <!-- Product Section -->
  <section class="product-section">
    <h2 class="section-title">MAKEUP</h2>

    <div class="products">
      <!-- Product 1 -->
      <div class="product-card">
        <img src="img/foundation.jpeg" alt="Foundation">
        <h3>FOUNDATION</h3>
        <p class="price">₹175</p>
        <button class="add-btn" onclick="addToCart('FOUND001', 'FOUNDATION', 175, 'img/foundation.jpeg')">ADD TO BAG </button>
      </div>

      <!-- Product 2 -->
      <div class="product-card">
        <img src="img/concealer.jpeg" alt="Concealer">
        <h3>CONSILER</h3>
        <p class="price">₹394</p>
        <button class="add-btn" onclick="addToCart('CONC001', 'CONSILER', 394, 'img/concealer.jpeg')">ADD TO BAG </button>
      </div>

      <!-- Product 3 -->
      <div class="product-card">
        <img src="img/primer.jpeg" alt="Primer">
        <h3>PRIMER</h3>
        <p class="price">₹605</p>
        <button class="add-btn" onclick="addToCart('PRIM001', 'PRIMER', 605, 'img/primer.jpeg')">ADD TO BAG </button>
      </div>

      <!-- Product 4 -->
      <div class="product-card">
        <img src="img/compact.jpeg" alt="Compact">
        <h3>COMPACT</h3>
        <p class="price">₹421</p>
        <button class="add-btn" onclick="addToCart('COMP001', 'COMPACT', 421, 'img/compact.jpeg')">ADD TO BAG </button>
      </div>
    </div>
  </section>

  <!-- footer  -->
   
  <footer class="footer">
  <div class="footer-container">
    <div class="subscribe-section">
      <h4>SUBSCRIBE</h4>
      <p>Be the first to know about new collections & exclusive offers.</p>
      <div class="subscribe-form">
        <input type="email" placeholder="Type your email…" />
        <button>SUBSCRIBE</button>
      </div>
    </div>

    <div class="links-section">
      <h4>OUR PAGES</h4>
      <ul>
        <li><a href="index.php">HOME</a></li>
        <li><a href="makeup.php">MAKEUP</a></li>
        <li><a href="blog.html">BEAUTY CLUB</a></li>
        <li><a href="natural.html">NATURAL</a></li>
        <li><a href="aboutus.html">ABOUT</a></li>
        
      </ul>
    </div>

    <div class="contact-section">
      <h4>CONTACT</h4>
      <ul>
        <li><a href="#">Instagram</a></li>
        <li><a href="#">Pinterest</a></li>
      </ul>
    </div>
  </div>

  <div class="footer-bottom">
    <p>Designed with M&M</p>
  </div>
  </footer>

  <!-- Success Notification -->
  <div class="add-to-cart-success" id="successNotification">
    <i class="fas fa-check-circle"></i> Product added to cart successfully!
  </div>

  <script>
    // Function to add product to cart
    function addToCart(productId, productName, productPrice, productImage) {
      const formData = new FormData();
      formData.append('product_id', productId);
      formData.append('product_name', productName);
      formData.append('product_price', productPrice);
      formData.append('product_image', productImage);
      formData.append('quantity', 1);

      fetch('add_to_cart.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Update cart count
          document.getElementById('cartCount').textContent = data.cart_count;
          
          // Show success notification
          showSuccessNotification();
          
          // Update cart count in localStorage for persistence
          localStorage.setItem('cartCount', data.cart_count);
        } else {
          alert('Error: ' + data.message);
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Error adding product to cart');
      });
    }

    // Function to show success notification
    function showSuccessNotification() {
      const notification = document.getElementById('successNotification');
      notification.classList.add('show');
      
      // Hide notification after 3 seconds
      setTimeout(() => {
        notification.classList.remove('show');
      }, 3000);
    }

    // Load cart count on page load
    document.addEventListener('DOMContentLoaded', function() {
      // Check if there's a cart count in localStorage
      const savedCartCount = localStorage.getItem('cartCount');
      
      // If no saved count or count is 0, check if we need to reset it
      if (!savedCartCount || savedCartCount === '0') {
        // Reset cart count to 0 if no saved count
        localStorage.setItem('cartCount', '0');
        document.getElementById('cartCount').textContent = '0';
      } else {
        // Use saved count
        document.getElementById('cartCount').textContent = savedCartCount;
      }
    });
  </script>

</body>
</html>
