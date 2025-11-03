<?php
if (!isset($_SESSION)) {
    session_start();
}

require_once $_SESSION["dir_root"] . "/db/koneksi.php";
date_default_timezone_set("Asia/Jakarta");
header('Content-Type: application/json');

$action = $_POST['action'] ?? '';
$action = htmlspecialchars(trim($action), ENT_QUOTES, 'UTF-8');

$sanitizeData = [];
foreach ($_POST as $key => $value) {
    if ($key === 'action')
        continue;
    $sanitizeData[$key] = is_array($value)
        ? array_map('sanitizeInput', $value)
        : sanitizeInput($value);
}

switch ($action) {
    case 'create_products':
        $result = create($sanitizeData);
        break;
    case 'update_products':
        $result = update($sanitizeData);
        break;
    case 'delete_products':
        $result = delete($sanitizeData);
        break;
    default:
        $result = ['status' => 0, 'messages' => 'Aksi tidak valid'];
        break;
}

echo json_encode($result);
exit;


// ======== Helpers =========

function sanitizeInput($value)
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function uploadPhoto($inputName = 'product_photo')
{
    if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$inputName];
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) {
        return ['error' => 'Jenis file tidak didukung.'];
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $fileName = uniqid('product_') . '.' . $ext;
    $uploadDir = $_SESSION['dir_root'] . "/uploads/products/";
    $uploadPath = $uploadDir . $fileName;

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return ['fileName' => "uploads/products/$fileName"];
    }

    return ['error' => 'Gagal upload file.'];
}


// ======== Create Product =========

function create($data)
{
    try {
        $db = db();

        // Validasi sederhana
        if (empty($data['product_name']) || empty($data['product_code']) || empty($data['price']) || empty($data['stock']) || empty($data['category_id']) || empty($data['brand_id'])) {
            return ['status' => 0, 'messages' => 'Semua field wajib diisi.'];
        }

        $upload = uploadPhoto();
        if (isset($upload['error'])) {
            return ['status' => 0, 'messages' => $upload['error']];
        }

        $stmt = $db->prepare("INSERT INTO products (product_name, product_code, product_price, product_qty, category_id, brand_id, product_photo) 
                              VALUES (:name, :code, :price, :qty, :category, :brand, :photo)");
        $stmt->execute([
            'name' => $data['product_name'],
            'code' => $data['product_code'],
            'price' => $data['price'],
            'qty' => $data['stock'],
            'category' => $data['category_id'],
            'brand' => $data['brand_id'],
            'photo' => $upload['fileName'] ?? null,
        ]);

        return ['status' => 1, 'messages' => 'Produk berhasil ditambahkan.'];
    } catch (PDOException $e) {
        return ['status' => 0, 'messages' => 'Error: ' . $e->getMessage()];
    }
}

// ======== Update Product =========

function update($data)
{
    try {
        $db = db();

        if (empty($data['productId']) || empty($data['product_name']) || empty($data['product_code']) || empty($data['price']) || empty($data['stock']) || empty($data['category_id']) || empty($data['brand_id'])) {
            return ['status' => 0, 'messages' => 'Semua field wajib diisi.'];
        }

        // Get old product to remove photo if needed
        $stmt = $db->prepare("SELECT product_photo FROM products WHERE id = :id");
        $stmt->execute(['id' => $data['productId']]);
        $old = $stmt->fetch(PDO::FETCH_ASSOC);

        $upload = uploadPhoto();
        if (isset($upload['error'])) {
            return ['status' => 0, 'messages' => $upload['error']];
        }

        $photoPath = $upload['fileName'] ?? $old['product_photo'];

        if (isset($upload['fileName']) && $old['product_photo'] && file_exists($_SESSION['dir_root'] . '/' . $old['product_photo'])) {
            unlink($_SESSION['dir_root'] . '/' . $old['product_photo']);
        }

        $stmt = $db->prepare("UPDATE products SET product_name = :name, product_code = :code, product_price = :price, product_qty = :qty, category_id = :category, brand_id = :brand, product_photo = :photo WHERE id = :id");
        $stmt->execute([
            'id' => $data['productId'],
            'name' => $data['product_name'],
            'code' => $data['product_code'],
            'price' => $data['price'],
            'qty' => $data['stock'],
            'category' => $data['category_id'],
            'brand' => $data['brand_id'],
            'photo' => $photoPath
        ]);

        return ['status' => 1, 'messages' => 'Produk berhasil diupdate.'];
    } catch (PDOException $e) {
        return ['status' => 0, 'messages' => 'Error: ' . $e->getMessage()];
    }
}

// ======== Delete Product =========

function delete($data)
{
    try {
        $db = db();

        if (empty($data['product_id'])) {
            return ['status' => 0, 'messages' => 'Product ID diperlukan.'];
        }

        $stmt = $db->prepare("SELECT product_photo FROM products WHERE id = :id");
        $stmt->execute(['id' => $data['product_id']]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            return ['status' => 0, 'messages' => 'Produk tidak ditemukan.'];
        }

        if ($product['product_photo'] && file_exists($_SESSION['dir_root'] . '/' . $product['product_photo'])) {
            unlink($_SESSION['dir_root'] . '/' . $product['product_photo']);
        }

        $stmt = $db->prepare("DELETE FROM products WHERE id = :id");
        $stmt->execute(['id' => $data['product_id']]);

        return ['status' => 1, 'messages' => 'Produk berhasil dihapus.'];
    } catch (PDOException $e) {
        return ['status' => 0, 'messages' => 'Error: ' . $e->getMessage()];
    }
}
