<?php
include 'ownercek_login.php';
include 'config/database.php';

/* ======================
   FILTER PERIODE
====================== */
require 'config/report_filter.php';
$periode = 'Semua Periode';
if ($dari !== '' || $sampai !== '') {
    $periode = ($dari !== '' ? date('d-m-Y', strtotime($dari)) : 'Awal')
        . ' s/d ' . ($sampai !== '' ? date('d-m-Y', strtotime($sampai)) : 'Sekarang');
}

/* ======================
   TOTAL PENJUALAN
====================== */
$total = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT SUM(total) AS total_penjualan
        FROM transaksi t $where
    ")
);

/* ======================
   DATA TRANSAKSI
====================== */
$transaksi = mysqli_query($conn,"
    SELECT 
        t.tanggal,
        t.total,
        t.nama_pembeli,
        u.username,
        GROUP_CONCAT(CONCAT(b.nama_barang, ' (', d.qty, ')') SEPARATOR ', ') AS barang_dibeli
    FROM transaksi t
    JOIN users u ON t.id_user = u.id_user
    LEFT JOIN detail_transaksi d ON t.id_transaksi = d.id_transaksi
    LEFT JOIN barang b ON d.id_barang = b.id_barang
    $where
    GROUP BY t.id_transaksi, t.tanggal, t.nama_pembeli, t.total, u.username
    ORDER BY t.tanggal ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cetak Laporan Penjualan</title>

<style>
body {
    max-width: 1000px;
    margin: 32px auto;
    padding: 0 18px;
    font: 12px/1.5 system-ui, sans-serif;
    color: #202430;
}

.report-heading { padding: 0 0 14px; margin: 0 0 18px; border-bottom: 2px solid #000; text-align: center; }
.report-heading p { margin: 0; color: #505563; }
.report-heading h1 { margin: 2px 0; font-size: 24px; }
.print-table { overflow-x: auto; }
.print-table table { min-width: 520px; }

table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    border:1px solid #d0d3da;
    padding:6px 8px;
    vertical-align:top;
}

th{
    background:#eaeaea;
    font-size:11px;
    text-transform:uppercase;
}

td{
    font-size:11px;
}

.text-left{ text-align:left; }
.text-center{ text-align:center; }
.text-right{ text-align:right; }

.total-row{
    font-weight:bold;
    background:#f2f2f2;
}

.footer{
    margin-top:30px;
    text-align:right;
    font-size:11px;
}

@media print{
    .no-print{ display:none; }
    body { max-width: none; margin: 0; padding: 0; }
    .print-table { overflow: visible; }
    .print-table table { min-width: 0; }
    tr { break-inside: avoid; }
}
</style>
    </head>

    <body>
        <header class="report-heading">
            <h1>LAPORAN PENJUALAN</h1>
            <p>Periode: <?= htmlspecialchars($periode) ?></p>
        </header>

        <div class="print-table">
        <table>
            <thead>
                <tr>
                    <th width="4%">No</th>
                    <th width="14%">Tanggal</th>
                    <th width="18%">Kasir</th>
                    <th width="20%">Pembeli</th>
                    <th width="30%">Barang Dibeli</th>
                    <th width="14%">Total</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $no = 1;
                while($t = mysqli_fetch_assoc($transaksi)){
                ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="text-center">
                            <?= $t['tanggal'] ? date('d-m-Y H:i', strtotime($t['tanggal'])) : '-' ?>
                        </td>
                        <td><?= htmlspecialchars((string) ($t['username'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string) ($t['nama_pembeli'] ?? '')) ?></td>
                        <td><?= htmlspecialchars((string) ($t['barang_dibeli'] ?? '')) ?></td>
                        <td class="text-right">
                            Rp <?= number_format($t['total'],0,',','.') ?>
                        </td>
                    </tr>
                    <?php } ?>

                    <?php if ($no === 1): ?>
                    <tr>
                        <td colspan="6" class="text-center">
                            Tidak ada data transaksi
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>

            <tfoot>
                <tr class="total-row">
                    <td colspan="5" class="text-center">
                        TOTAL PENJUALAN
                    </td>
                    <td class="text-right">
                        Rp <?= number_format($total['total_penjualan'] ?? 0,0,',','.') ?>
                    </td>
                </tr>
            </tfoot>
        </table>
        </div>

        <div class="footer">
            Dicetak pada: <?= date('d-m-Y H:i:s') ?>
        </div>

        <div class="no-print">
            <br>
            <button onclick="window.print()">🖨 Cetak</button>
        </div>

    </body>
</html>