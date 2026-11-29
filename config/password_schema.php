<?php
// Perbesar kolom pada instalasi lama agar hash password dapat disimpan utuh.
$column = $conn->query("SHOW COLUMNS FROM users LIKE 'password'")->fetch_assoc();
if ($column && preg_match('/^varchar\((\d+)\)$/i', $column['Type'], $matches)
    && (int) $matches[1] < 255) {
    $conn->query('ALTER TABLE users MODIFY COLUMN password VARCHAR(255) NOT NULL');
}
