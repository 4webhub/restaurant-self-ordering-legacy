<?php
// config.php
// Stripe secret key
define('STRIPE_SECRET_KEY', 'sk_test_xxxxxVbnq'); // replace with your key
define('CURRENCY', 'eur');

// Database settings
$host = 'localhost';       // your MySQL host
$db   = 'ordering_db';        // your database name
$user = 'root';         // your MySQL username
$pass = 'password';     // your MySQL password
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // throw exceptions
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // fetch associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                  // use native prepares
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    exit('Database connection failed: '.$e->getMessage());
}
?>
