<?php
require 'config.php';
header('Content-Type: application/json');

$stmt = $pdo->query("
    SELECT p.id, p.name, p.description, p.price, p.img, c.name AS category, c.breakfast_cutoff
    FROM products p
    JOIN categories c ON p.category_id = c.id
    ORDER BY c.id, p.id
");

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($products);

