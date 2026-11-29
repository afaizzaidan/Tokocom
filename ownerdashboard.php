<?php
require 'ownercek_login.php';
require 'config/database.php';

$days = [];
$totals = [];
$dailySales = $conn->query('
    SELECT DATE(tanggal) AS hari, SUM(total) AS total FROM transaksi
    WHERE tanggal IS NOT NULL GROUP BY DATE(tanggal) ORDER BY DATE(tanggal)
');
while ($row = $dailySales->fetch_assoc()) {
    $days[] = date('d/m/Y', strtotime($row['hari']));
    $totals[] = (int) $row['total'];
}

$products = [];
$quantities = [];
$productSales = $conn->query('
    SELECT b.nama_barang, SUM(d.qty) AS qty FROM detail_transaksi d
    JOIN barang b ON d.id_barang = b.id_barang
    GROUP BY b.id_barang, b.nama_barang ORDER BY qty DESC, b.nama_barang
');
while ($row = $productSales->fetch_assoc()) {
    $products[] = $row['nama_barang'];
    $quantities[] = (int) $row['qty'];
}
?>
<?php require_once __DIR__ . '/config/assets.php'; ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ringkasan Owner | Toko Komputer</title>
    <link href="<?= assetUrl('assets/vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= assetUrl('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
    <link href="<?= assetUrl('assets/css/style.css') ?>" rel="stylesheet">
    <script src="<?= assetUrl('assets/vendor/chart.js/chart.umd.min.js') ?>" defer></script>
    <script src="<?= assetUrl('assets/js/owner-charts.js') ?>" defer></script>
</head>
<body class="role-owner">
<?php include 'sidebar.php'; ?>
<main class="app-wrap" id="konten">
    <div class="panel">
        <div class="mb-4">
            <h1 class="h3 fw-bold mb-1">Dashboard Owner</h1>
            <div class="meta">Selamat datang, <b><?= htmlspecialchars($_SESSION['username']) ?></b></div>
        </div>
        <div class="chart-grid mb-4">
            <article class="card-product">
                <h2 class="h5 mb-3"><i class="bi bi-bar-chart-line" aria-hidden="true"></i> Total Penjualan per Hari</h2>
                <div class="chart-frame">
                    <p class="chart-empty"><?= $days ? 'Grafik belum dapat dimuat.' : 'Belum ada data penjualan.' ?></p>
                    <?php if ($days): ?>
                        <canvas hidden id="barChart" role="img" aria-label="Grafik nilai penjualan per hari"></canvas>
                    <?php endif; ?>
                </div>
            </article>
            <article class="card-product">
                <h2 class="h5 mb-3"><i class="bi bi-pie-chart" aria-hidden="true"></i> Penjualan per Barang</h2>
                <div class="chart-frame">
                    <p class="chart-empty"><?= $products ? 'Grafik belum dapat dimuat.' : 'Belum ada barang terjual.' ?></p>
                    <?php if ($products): ?>
                        <canvas hidden id="pieChart" role="img" aria-label="Grafik jumlah unit terjual per barang"></canvas>
                    <?php endif; ?>
                </div>
            </article>
        </div>
        <a href="ownerlaporan.php" class="btn btn-outline-light">
            <i class="bi bi-file-earmark-text" aria-hidden="true"></i> Lihat Laporan Penjualan
        </a>
    </div>
    <script id="chartData" type="application/json"><?= json_encode([
        'days' => $days, 'totals' => $totals, 'products' => $products, 'quantities' => $quantities,
    ], JSON_HEX_TAG | JSON_INVALID_UTF8_SUBSTITUTE) ?></script>
</main>
</body>
</html>
