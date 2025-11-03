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
    case 'login':
        $result = login($sanitizeData);
        break;
    case 'create_users':
        $result = create($sanitizeData);
        break;
    case 'update_users':
        $result = update($sanitizeData);
        break;
    case 'delete_users':
        $result = delete($sanitizeData);
        break;
}

echo json_encode($result);
die();

function login($data)
{
    try {
        $stmt = db()->prepare("SELECT * FROM users WHERE email = :email OR username = :email");
        $stmt->execute(['email' => $data['email']]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($data['password'], $user['password'])) {
            // Password benar, set session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];

            return ['status' => 1, 'message' => 'Login successful.'];
        } else {
            return ['status' => 0, 'message' => 'Invalid email or password.'];
        }
    } catch (PDOException $e) {
        return ['status' => 0, 'message' => 'Error: ' . $e->getMessage()];
    }
}

function create($data)
{
    try {
        $stmt = db()->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
        $stmt->execute([
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_BCRYPT),
        ]);

        return ['status' => 1, 'message' => 'User created successfully.'];
    } catch (PDOException $e) {
        return ['status' => 0, 'message' => 'Error: ' . $e->getMessage()];
    }
}

function update($data)
{
    try {
        $id = $data['id'];
        $username = $data['username'];
        $email = $data['email'];
        $password = $data['password'] ?? '';

        if (!$id || !$username || !$email) {
            return ['status' => 0, 'messages' => 'ID, username dan email wajib diisi.'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['status' => 0, 'messages' => 'Format email tidak valid.'];
        }

        if (!empty($password)) {
            if (strlen($password) < 6) {
                return ['status' => 0, 'messages' => 'Password minimal 6 karakter.'];
            }
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = db()->prepare("UPDATE users SET username = :username, email = :email, password = :password WHERE id = :id");
            $stmt->execute([
                'username' => $username,
                'email' => $email,
                'password' => $hashedPassword,
                'id' => $id
            ]);
        } else {
            $stmt = db()->prepare("UPDATE users SET username = :username, email = :email WHERE id = :id");
            $stmt->execute([
                'username' => $username,
                'email' => $email,
                'id' => $id
            ]);
        }

        return ['status' => 1, 'messages' => 'User berhasil diupdate.'];
    } catch (PDOException $e) {
        return ['status' => 0, 'messages' => 'Error: ' . $e->getMessage()];
    }
}
function delete($data)
{
    try {
        $id = $data['user_id'];

        if (!$id) {
            return ['status' => 0, 'messages' => 'ID wajib diisi.'];
        }

        $stmt = db()->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);

        return ['status' => 1, 'messages' => 'User berhasil dihapus.'];
    } catch (PDOException $e) {
        return ['status' => 0, 'messages' => 'Error: ' . $e->getMessage()];
    }
}