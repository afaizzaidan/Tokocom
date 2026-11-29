<?php
function reportDate(mixed $value): string
{
    if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) {
        return '';
    }
    [$year, $month, $day] = array_map('intval', explode('-', $value));
    return checkdate($month, $day, $year) ? $value : '';
}

$dari = reportDate($_GET['dari'] ?? null);
$sampai = reportDate($_GET['sampai'] ?? null);
$conditions = [];
if ($dari !== '') {
    $conditions[] = "t.tanggal >= '$dari'";
}
if ($sampai !== '') {
    $conditions[] = "DATE(t.tanggal) <= '$sampai'";
}
if (isset($kasirId)) {
    $conditions[] = 't.id_user = ' . (int) $kasirId;
}
$where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
