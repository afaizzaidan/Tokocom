<?php
session_start();

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_string($username) || !is_string($password)
    || trim($username) === '' || $password === '') {
    header('Location: ../index.php?error=login');
    exit;
}

require __DIR__ . '/../config/database.php';

$stmt = $conn->prepare('SELECT id_user, username, password, id_role FROM users WHERE username = ? LIMIT 2');
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->num_rows === 1 ? $result->fetch_assoc() : null;
$pages = [1 => 'admindashboard.php', 2 => 'kasirdashboard.php', 3 => 'ownerdashboard.php'];

if (!$user || !isset($pages[$user['id_role']])) {
    header('Location: ../index.php?error=login');
    exit;
}

$stored = $user['password'];
$isLegacy = password_get_info($stored)['algo'] === null;
if (!($isLegacy ? hash_equals($stored, $password) : password_verify($password, $stored))) {
    header('Location: ../index.php?error=login');
    exit;
}

if ($isLegacy && strlen($password) <= 72 && !str_contains($password, "\0")) {
    require __DIR__ . '/../config/password_schema.php';
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $update = $conn->prepare('UPDATE users SET password = ? WHERE id_user = ? AND BINARY password = ?');
    $update->bind_param('sis', $hash, $user['id_user'], $stored);
    $update->execute();
}

session_regenerate_id(true);
$_SESSION = [
    'id_user' => (int) $user['id_user'],
    'username' => $user['username'],
    'id_role' => (int) $user['id_role'],
];
header('Location: ../' . $pages[$user['id_role']]);
exit;
