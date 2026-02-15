

<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "elixbeauty";   // your database name

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
