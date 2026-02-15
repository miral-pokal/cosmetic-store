<?php
session_start();

// Destroy all session data
session_destroy();

// Redirect to login page with logout message
header('Location: login.html?logout=1');
exit();
?>












