<?php
require_once '../../db/koneksi.php';

header('Content-Type: application/json');

try {
    $sql = db()->prepare("SELECT
            b.id AS brand_id,
            b.brand_name,
            COUNT(p.id) AS product_count
            FROM
            penjualanHpAbroor.brands b
            LEFT JOIN
            penjualanHpAbroor.products p ON p.brand_id = b.id
            GROUP BY
            b.id, b.brand_name
            ORDER BY
            product_count DESC;
    ");
    $sql->execute();
    $brandCounts = $sql->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($brandCounts);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
