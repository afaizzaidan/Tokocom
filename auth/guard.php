<?php
session_start();

if (!isset($_SESSION['id_user'], $_SESSION['username'], $_SESSION['id_role'])
    || (int) $_SESSION['id_role'] !== $requiredRole) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && (!is_string($_POST['csrf_token'] ?? null)
        || !isset($_SESSION['csrf_token'])
        || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']))) {
    http_response_code(403);
    exit('Form sudah tidak berlaku. Muat ulang halaman dan coba lagi.');
}
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
}

