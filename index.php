<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>ElixBeauty</title>
  <link rel="stylesheet" href="styles.css">
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <style>
    .user-section {
      display: flex;
      align-items: center;
      gap: 15px;
    }
    .user-name {
      color: white;
      font-size: 14px;
      background: rgba(255,255,255,0.1);
      padding: 8px 12px;
      border-radius: 20px;
      border: 1px solid rgba(255,255,255,0.2);
    }
    .logout-btn {
      background: #e74c3c;
      color: white;
      padding: 8px 16px;
      border: none;
      border-radius: 20px;
      text-decoration: none;
      font-size: 12px;
      font-weight: bold;
      transition: background 0.3s;
    }
    .logout-btn:hover {
      background: #c0392b;
    }
  </style>
</head>

<body>

  
  <div class="top-bar">
    <p>BEAUTY BONANZA GET YOUR AMAZING DEALS</p>
  </div>

  
  <header class="main-header">
    <div class="logo-section">
      <img src="img/logo.png" alt="ElixBeauty Logo" class="logo">
      <span class="brand-name">ELIXBEAUTY</span>
    </div>

    <div class="search-section">
      <input type="text" placeholder="Search...">
      <button><i class="fa-solid fa-magnifying-glass" style="color: white;"></i></button>
    </div>

    <div class="user-section">
      <?php if (isset($_SESSION['user_id'])): ?>  

        <span class="user-na  me"><?php echo htmlspecialchars($_SESSION['fullname']); ?></span> 
        <a href="logout.php" class="logout-btn">LOGOUT</a>
      <?php else: ?>
        <form action="signin.html">
          <button type="submit" class="sign-in">SIGN IN</button>
        </form>
      <?php endif; ?>
    </div>

  </header>

 
  <nav class="nav-menu">  
    <a href="#">HOME</a>
    <a href="hair.html">HAIR</a>
    <a href="face.html">FACE</a>
    <a href="aboutus.html">ABOUT US</a>
    <a href="blog.html">BLOGS</a>
    <a href="contact.html">CONTACT</a>
  </nav>

  
  <main>
    <h1>HOME</h1>
    <section class="hero">
    <div class="overlay">
      <form action="makeup.php">
      <button class="makeup-btn">MAKEUP</button>
</form>
 
    </div>

  </section>
  <section class="hero2">
    <div class="overlay2">
      <form action="natural.html">
      <button class="natural-btn">NATURAL</button>
</form>
    </div>
  </section>

  </section>
  <section class="hero3">
    <div class="overlay3">
      <button class="beauty-btn">BEAUTY</button>
    </div>
  </section>

   </section>
  <section class="hero4">
    <div class="overlay4">
      <button class="bathbody-btn">BATH&BODY</button>
    </div>
  </section>
  
  
  </main>

 <!-- footer -->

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
        <li><a href="#">home</a></li>
        <li><a href="#">makeup</a></li>
        <li><a href="#">beauty club</a></li>
        <li><a href="#">natural</a></li>
        <li><a href="#">About</a></li>
        <li><a href="#">services</a></li>
        <li><a href="#">mission</a></li>
        <li><a href="#">hair</a></li>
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


</body>
</html>
