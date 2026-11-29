<?php
function formText(string $key, int $maximum): string
{
    $value = $_POST[$key] ?? null;
    if (!is_string($value) || trim($value) === '' || mb_strlen(trim($value), 'UTF-8') > $maximum) {
        throw new DomainException('Isi semua kolom wajib sesuai batas panjangnya.');
    }
    return trim($value);
}

function formInt(string $key, int $minimum = 1): int
{
    $value = filter_var($_POST[$key] ?? null, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => $minimum, 'max_range' => 2147483647],
    ]);
    if ($value === false) {
        throw new DomainException('Periksa kembali nilai yang dimasukkan.');
    }
    return $value;
}

function adminFormError(mysqli_sql_exception $error): string
{
    return match ($error->getCode()) {
        1062 => 'Data dengan nama tersebut sudah ada.',
        1451 => 'Data masih digunakan dan tidak dapat dihapus.',
        1452 => 'Kategori atau peran yang dipilih sudah tidak tersedia.',
        default => 'Perubahan gagal disimpan. Silakan coba lagi.',
    };
}
