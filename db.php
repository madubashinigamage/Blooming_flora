<?php
// db.php
$host       = "localhost";
$dbname     = "bloom_boutique";
$username   = "madudb";
$password   = "Madubashini@123";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("❌ Connection Failed: " . $e->getMessage());
}
?>