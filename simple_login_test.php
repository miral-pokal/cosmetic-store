<?php
session_start();
require_once 'db_connect.php';

echo "<h1>Simple Login Test</h1>";

// Test 1: Check if database exists and has users
try {
    $stmt = $pdo->query("SELECT * FROM users LIMIT 1");
    $user = $stmt->fetch();
    if ($user) {
        echo "<p style='color: green;'>✓ Database connection successful</p>";
        echo "<p>Found user: " . $user['email'] . "</p>";
    } else {
        echo "<p style='color: red;'>✗ No users found in database</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Database error: " . $e->getMessage() . "</p>";
}

// Test 2: Try to login with test credentials
if (isset($_POST['test_login'])) {
    $email = 'test@example.com';
    $password = 'test123';
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user) {
            echo "<p>User found: " . $user['email'] . "</p>";
            
            if (password_verify($password, $user['password'])) {
                echo "<p style='color: green;'>✓ Password verified successfully</p>";
                
                // Set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                
                echo "<p>Session set - User ID: " . $_SESSION['user_id'] . ", Email: " . $_SESSION['email'] . "</p>";
                echo "<p><a href='index.php'>Go to Home Page to see if email displays</a></p>";
            } else {
                echo "<p style='color: red;'>✗ Password verification failed</p>";
            }
        } else {
            echo "<p style='color: red;'>✗ User not found</p>";
        }
    } catch (Exception $e) {
        echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
    }
}

// Test 3: Show current session
echo "<h3>Current Session:</h3>";
echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Session Data: " . print_r($_SESSION, true) . "</p>";

?>

<form method="post">
    <button type="submit" name="test_login">Test Login with test@example.com</button>
</form>

<hr>
<p><a href="index.php">Go to Home Page</a></p>
<p><a href="signin.html">Go to Sign In Form</a></p>











