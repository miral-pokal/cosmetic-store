<?php
session_start();
require_once 'db_connect.php';

echo "<h2>Debug Information</h2>";
echo "<p>Session ID: " . session_id() . "</p>";
echo "<p>Session Data: " . print_r($_SESSION, true) . "</p>";

// Test database connection
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "<p>Database Connection: SUCCESS</p>";
    echo "<p>Users in database: " . $result['count'] . "</p>";
    
    // Show all users
    $stmt = $pdo->query("SELECT id, email, fullname FROM users");
    $users = $stmt->fetchAll();
    echo "<h3>Users in Database:</h3>";
    foreach($users as $user) {
        echo "<p>ID: " . $user['id'] . ", Email: " . $user['email'] . ", Name: " . $user['fullname'] . "</p>";
    }
    
} catch(PDOException $e) {
    echo "<p>Database Error: " . $e->getMessage() . "</p>";
}

// Test session functionality
if (isset($_POST['test_email'])) {
    $_SESSION['test_email'] = $_POST['test_email'];
    echo "<p>Test session set with email: " . $_POST['test_email'] . "</p>";
}

echo "<h3>Test Session</h3>";
echo "<form method='post'>";
echo "<input type='email' name='test_email' placeholder='Enter test email'>";
echo "<button type='submit'>Set Test Session</button>";
echo "</form>";

echo "<p><a href='index.php'>Go to Home Page</a></p>";
echo "<p><a href='signin.html'>Go to Sign In</a></p>";
?>











