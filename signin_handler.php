<?php
session_start();
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        header("Location: signin.html?error=empty_fields");
        exit();
    }
    
    try {
        // Check if user exists
        $stmt = $pdo->prepare("SELECT id, email, password, fullname FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['fullname'] = $user['fullname'];
            
            // Redirect to home page
            header("Location: index.php");
            exit();
        } else {
            // Invalid credentials
            header("Location: signin.html?error=invalid_credentials");
            exit();
        }
    } catch(PDOException $e) {
        header("Location: signin.html?error=database_error");
        exit();
    }
} else {
    // If not POST request, redirect to signin page
    header("Location: signin.html");
    exit();
}
?>
