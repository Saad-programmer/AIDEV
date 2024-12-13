<?php
$host = 'localhost'; // Your database host
$db = 'calen'; // Your database name
$user = 'root'; // Your database username
$pass = ''; // Your database password

try {
    // Set up a PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    
    // Set PDO error mode to exception for better error handling
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Handle any errors during connection
    die("Connection failed: " . $e->getMessage());
}
?>
