<?php
session_start();

// Database configuration (you'll need to update these values)
$host = 'localhost';
$dbname = 'cosmetic_db';
$username = 'root';
$password = '';

try {
    // Create database connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // If database connection fails, use default admin credentials
    $pdo = null;
}

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Validate input
    if (empty($username) || empty($password)) {
        header('Location: login.html?error=Please fill in all fields');
        exit();
    }
    
    // Check credentials
    if ($pdo) {
        // Try database authentication first
        try {
            $stmt = $pdo->prepare("SELECT id, username, password_hash FROM admin_users WHERE username = ? AND is_active = 1");
            $stmt->execute([$username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($password, $user['password_hash'])) {
                // Database authentication successful
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $user['id'];
                $_SESSION['admin_username'] = $user['username'];
                header('Location: dashboard.php');
                exit();
            }
        } catch (Exception $e) {
            // Database error, fall back to default credentials
        }
    }
    
    // Default admin credentials (you should change these)
    $default_admin = [
        'username' => 'admin',
        'password' => 'admin123'
    ];
    
    if ($username === $default_admin['username'] && $password === $default_admin['password']) {
        // Default authentication successful
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = 1;
        $_SESSION['admin_username'] = $username;
        header('Location: dashboard.php');
        exit();
    } else {
        // Authentication failed
        header('Location: login.html?error=Invalid username or password');
        exit();
    }
} else {
    // If not POST request, redirect to login
    header('Location: login.html');
    exit();
}
?>












