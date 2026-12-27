<?php
session_start();
require_once './config/database.php'; 
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    


$type        = $_POST['type'] ?? '';
$date        = $_POST['transiction_date'] ?? '';
$categoryRaw = $_POST['category_id'] ?? '';
$description = trim($_POST['descriptions'] ?? '');
$amount      = $_POST['amount'] ?? '';
$userId = $_SESSION['id'] ?? null;   

if (
    !$userId
    || !in_array($type, ['income', 'expense'], true)
    || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)
    || !ctype_digit((string) $categoryRaw)
    || (int) $categoryRaw <= 0
    || !preg_match('/^[a-zA-Z][a-zA-Z ]{4,29}$/', $description)
    || !preg_match('/^[0-9]{1,5}(\.[0-9]{1,2})?$/', (string) $amount)
    || (float) $amount <= 0
) {
    http_response_code(400);
    exit;
}

$categoryId = (int) $categoryRaw;

$check = $conn->prepare('SELECT 1 FROM categories WHERE id = ? AND  user_id = ?');
$check->execute([$categoryId, $userId]);

if (!$check->fetch(PDO::FETCH_ASSOC)) {
    header('Location: ' . ($type === 'income' ? 'incomes.php' : 'expenses.php') . '?error=1');
    exit;
}

$stmt = $conn->prepare(
    'INSERT INTO transictions (amount, descriptions, type, transiction_date, category_id, user_id)
     VALUES (?, ?, ?, ?, ?, ?)'
);
$stmt->execute([
    (float) $amount,
    $description,
    $type,
    $date,
    $categoryId,
    $userId,
]);

header('Location: ' . ($type === 'income' ? 'incomes.php' : 'expenses.php') . '?succes=true');
exit;
}
else if ($_SERVER['REQUEST_METHOD'] === 'PATCH') {
    parse_str(file_get_contents('php://input') ?: '', $raw);

    $userId      = $_SESSION['id'] ?? null;
    $id          = $raw['id'] ?? '';
    $type        = $raw['type'] ?? '';
    $date        = $raw['transiction_date'] ?? '';
    $categoryRaw = $raw['category_id'] ?? '';
    $description = trim($raw['descriptions'] ?? '');
    $amount      = $raw['amount'] ?? '';

    if (
        !$userId
        || !ctype_digit((string) $id) || (int) $id <= 0
        || !in_array($type, ['income', 'expense'], true)
        || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)
        || !ctype_digit((string) $categoryRaw) || (int) $categoryRaw <= 0
        || !preg_match('/^[a-zA-Z][a-zA-Z ]{4,29}$/', $description)
        || !preg_match('/^[0-9]{1,5}(\.[0-9]{1,2})?$/', (string) $amount) || (float) $amount <= 0
    ) {
        http_response_code(400);
        exit;
    }

    $check = $conn->prepare('SELECT 1 FROM categories WHERE id = ? AND user_id = ?');
    $check->execute([(int) $categoryRaw, (int) $userId]);
    if (!$check->fetch(PDO::FETCH_ASSOC)) {
        http_response_code(400);
        exit;
    }

    $stmt = $conn->prepare(
        'UPDATE transictions
         SET type = ?, transiction_date = ?, category_id = ?, descriptions = ?, amount = ?
         WHERE id = ? AND user_id = ?'
    );
    $stmt->execute([
        $type,
        $date,
        (int) $categoryRaw,
        $description,
        (float) $amount,
        (int) $id,
        (int) $userId,
    ]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        exit;
    }

    http_response_code(200);
    exit;
}

else if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    parse_str(file_get_contents('php://input') ?: '', $raw);
    $id     = $raw['id'] ?? '';
    $type   = $raw['type'] ?? '';
    $userId = $_SESSION['id'] ?? null;    

    if (!$userId || !preg_match('/^[0-9]+$/', (string) $id) || !in_array($type, ['income', 'expense'], true)) {
        http_response_code(400);
        exit;
    }

    $stmt = $conn->prepare('DELETE FROM transictions WHERE id = ? AND type = ? AND user_id = ?');
    $stmt->execute([(int) $id, $type, $userId]);

    if ($stmt->rowCount() === 0) {
        http_response_code(404);

        exit;
    }

    http_response_code(200);
    exit;

}

?>