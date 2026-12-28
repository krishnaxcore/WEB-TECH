<?php
// ShopEase database connection (XAMPP default settings)
$host = 'localhost';
$dbname = 'shopease_db';
$username = 'root';
$password = ''; // Set this if your MySQL root account has a password.

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Database connection failed. Check config/db.php and import database.sql.');
}
