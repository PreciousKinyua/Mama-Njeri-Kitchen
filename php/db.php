<?php
// Update these values to match your local XAMPP MySQL setup.
$host = 'localhost';
$dbname = 'mama_njeri_kitchen';
$username = 'root';
$password = ''; // XAMPP commonly uses an empty root password by default.

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $exception) {
    http_response_code(500);
    exit('Database connection failed. Check php/db.php and make sure MySQL is running.');
}
