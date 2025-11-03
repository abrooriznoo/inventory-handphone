<?php
if (!isset($_SESSION)) {
    session_start();
}

require_once $_SESSION["dir_root"] . "/db/koneksi.php";

$action = htmlspecialchars(filter_input(INPUT_POST, "action"));

date_default_timezone_set("Asia/Jakarta");

$sanitizeData = [];
foreach ($_POST as $key => $value) {
    if ($key === 'action')
        continue;

    if (is_array($value)) {
        // Tangani array (seperti periodDate[])
        $sanitizeData[$key] = array_map(function ($v) {
            return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8');
        }, $value);
    } else {
        // Tangani string biasa
        $sanitizeData[$key] = htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }
}

switch ($action) {
    case 'create_category':
        $result = create($sanitizeData);
        break;
    case 'update_category':
        $result = update($sanitizeData);
        break;
    case 'delete_category':
        $result = delete($sanitizeData);
        break;
}

echo json_encode($result);
die();


function create($data)
{
    try {
        $name = trim($data['categoryName']);
        if (empty($name)) {
            return ['status' => 0, 'messages' => 'Category name cannot be empty.'];
        }

        $stmt = db()->prepare("INSERT INTO categories (category_name) VALUES (:name)");
        $stmt->execute(['name' => $name]);

        return ['status' => 1, 'messages' => 'Category successfully added.'];
    } catch (PDOException $e) {
        return ['status' => 0, 'messages' => 'Error: ' . $e->getMessage()];
    }
}


function update($data)
{
    try {
        $id = $data['categoryId'];
        $name = trim($data['categoryName']);

        if (empty($id) || empty($name)) {
            return ['status' => 0, 'messages' => 'ID and category name are required.'];
        }

        $stmt = db()->prepare("UPDATE categories SET category_name = :name WHERE id = :id");
        $stmt->execute(['id' => $id, 'name' => $name]);

        return ['status' => 1, 'messages' => 'Category successfully updated.'];
    } catch (PDOException $e) {
        return ['status' => 0, 'messages' => 'Error: ' . $e->getMessage()];
    }
}
function delete($data)
{
    try {
        $id = $data['category_id'];
        if (empty($id)) {
            return ['status' => 0, 'messages' => 'Category ID is required.'];
        }

        $stmt = db()->prepare("DELETE FROM categories WHERE id = :id");
        $stmt->execute(['id' => $id]);

        return ['status' => 1, 'messages' => 'Category successfully deleted.'];
    } catch (PDOException $e) {
        return ['status' => 0, 'messages' => 'Error: ' . $e->getMessage()];
    }
}