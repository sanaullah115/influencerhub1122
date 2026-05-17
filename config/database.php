<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "influencerhub";

$conn = mysqli_connect($host, $user, $pass, $db);

// ❌ Connection check
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>