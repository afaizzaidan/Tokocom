<?php
date_default_timezone_set('Asia/Jakarta');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(
        getenv('TOKOCOM_DB_HOST') ?: 'localhost',
        getenv('TOKOCOM_DB_USER') ?: 'root',
        getenv('TOKOCOM_DB_PASSWORD') ?: '',
        getenv('TOKOCOM_DB_NAME') ?: 'dbtokocom',
        (int) (getenv('TOKOCOM_DB_PORT') ?: 3306)
    );
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    error_log($exception->getMessage());
    http_response_code(503);
    exit('Database Toko Komputer tidak tersedia. Periksa layanan MySQL dan konfigurasi database.');
}
