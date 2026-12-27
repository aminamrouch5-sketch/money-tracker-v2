<?php
session_start();
require_once './config/database.php';

$userId  = $_SESSION['id'] ?? null;
$pattern = '/^[A-Za-z][A-Za-z ]{2,29}$/';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');

    if (!$userId || !preg_match($pattern, $name)) {
        http_response_code(400);
        exit;
    }

    $check = $conn->prepare('SELECT 1 FROM categories WHERE name = ? AND user_id = ?');
    $check->execute([$name, $userId]);
    if ($check->fetch(PDO::FETCH_ASSOC)) {
        header('Location: categories.php?error=1');
        exit;
    }

    $stmt = $conn->prepare('INSERT INTO categories (name, user_id) VALUES (?, ?)');
    $stmt->execute([$name, $userId]);

    header('Location: categories.php?succes=true');
    exit;
}
else if ($_SERVER['REQUEST_METHOD'] === 'PATCH') {
    parse_str(file_get_contents('php://input') ?: '', $raw);

    $id   = $raw['id'] ?? '';
    $name = trim($raw['name'] ?? '');

    if (
        !$userId
        || !ctype_digit((string) $id) || (int) $id <= 0
        || !preg_match($pattern, $name)
    ) {
        http_response_code(400);
        exit;
    }

    // the category must be mine (common categories have user_id NULL)
    $mine = $conn->prepare('SELECT 1 FROM categories WHERE id = ? AND user_id = ?');
    $mine->execute([(int) $id, (int) $userId]);
    if (!$mine->fetch(PDO::FETCH_ASSOC)) {
        http_response_code(404);
        exit;
    }

    // name already used by a common category or one of mine
    $check = $conn->prepare('SELECT 1 FROM categories WHERE name = ? AND user_id = ?');
    $check->execute([$name,(int) $userId]);
    if ($check->fetch(PDO::FETCH_ASSOC)) {
        http_response_code(409);
        exit;
    }

    $stmt = $conn->prepare('UPDATE categories SET name = ? WHERE id = ? AND user_id = ?');
    $stmt->execute([$name, (int) $id, (int) $userId]);

    http_response_code(200);
    exit;
}
else if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    
    parse_str(file_get_contents('php://input') ?: '', $raw);
    $id = $raw['id'] ?? '';

    if (!$userId || !preg_match('/^[0-9]+$/', (string) $id)) {
        http_response_code(400);
        exit;
    }
        echo $userId;
        $stmt = $conn->prepare('DELETE FROM categories WHERE id = ? AND user_id = ?');
        $stmt->execute([(int) $id, (int) $userId]);
    

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        exit;
    }

    http_response_code(200);
    exit;
}
