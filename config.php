<?php
// Database configuration for XAMPP - Farmer Register (NEW)
$host = 'localhost';
$dbname = 'farmer_register';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
    $pdo->exec("USE `$dbname`");
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Auto-create correct table matching farmer_register.sql
    $pdo->exec("CREATE TABLE IF NOT EXISTS `farmers` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `first_name` VARCHAR(100) NOT NULL,
        `last_name` VARCHAR(100) NOT NULL,
        `address` TEXT NOT NULL,
        `birth_date` DATE NOT NULL,
        `contact` VARCHAR(20) NOT NULL UNIQUE,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage() . ' (XAMPP MySQL running?)');
}
?>

