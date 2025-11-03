<?php
require_once '../db/koneksi.php';
header('Content-Type: application/json');

try {
    $sql = db()->prepare("SELECT p.*, c.category_name, b.brand_name FROM products p JOIN categories c ON p.category_id = c.id JOIN brands b ON p.brand_id = b.id ORDER BY p.id ASC");
    $sql->execute();
    $products = $sql->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($products);
} catch (Exception $e) {
    // Kirim error json supaya tidak mengacaukan parser JS
    echo json_encode(['error' => $e->getMessage()]);
}
