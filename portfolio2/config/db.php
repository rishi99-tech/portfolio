<?php
$host = "127.0.0.1";   // localhost ki jagah yeh use karo
$user = "root";
$pass = "";            // phpMyAdmin khul raha hai → password blank hi hoga
$db   = "portfolio_db";
$port = 3307;          // 👈 yahan apna actual port daalo

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
