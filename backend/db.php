<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "cardekho";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database Connection Failed");
}

// ======================
// Base URL
// ======================
define('BASE_URL', 'http://localhost/unbundl-cardekho/');
?>
