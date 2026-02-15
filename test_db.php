<?php
require_once 'db_connect.php';

echo "<h2>Database Test</h2>";

try {
    // Check if table exists
    $stmt = $pdo->query("SHOW TABLES LIKE 'users'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color: green;'>✓ Users table exists</p>";
        
        // Check table structure
        $stmt = $pdo->query("DESCRIBE users");
        $columns = $stmt->fetchAll();
        
        echo "<h3>Table Fields:</h3>";
        $hasFullname = false;
        foreach($columns as $column) {
            echo "<p>" . $column['Field'] . " - " . $column['Type'] . "</p>";
            if ($column['Field'] == 'fullname') {
                $hasFullname = true;
            }
        }
        
        if ($hasFullname) {
            echo "<p style='color: green;'>✓ Fullname field exists</p>";
        } else {
            echo "<p style='color: red;'>✗ Fullname field missing!</p>";
        }
        
        // Check users data
        $stmt = $pdo->query("SELECT * FROM users");
        $users = $stmt->fetchAll();
        
        echo "<h3>Users Data:</h3>";
        if (count($users) > 0) {
            foreach($users as $user) {
                echo "<p><strong>User:</strong> ID=" . $user['id'] . 
                     ", Name=" . (isset($user['fullname']) ? $user['fullname'] : 'NULL') . 
                     ", Email=" . $user['email'] . "</p>";
            }
        } else {
            echo "<p>No users found</p>";
        }
        
    } else {
        echo "<p style='color: red;'>✗ Users table does not exist!</p>";
    }
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><a href='index.php'>Go to Home Page</a></p>";
?>











