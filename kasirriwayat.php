<?php
include 'kasircek_login.php';
include 'config/database.php';

$kasirId = $_SESSION['id_user'];
require 'config/report_filter.php';

/* =========================
   DATA TRANSAKSI
========================= */
$transaksi = mysqli_query($conn,"
    SELECT 
        t.id_transaksi,
        t.tanggal,
        t.nama_pembeli,
        t.total,
        u.username,
        GROUP_CONCAT(
            CONCAT(b.nama_barang,' (',dt.qty,')')
            SEPARATOR ', '
        ) AS daftar_barang
    FROM transaksi t
    JOIN users u ON t.id_user = u.id_user
    LEFT JOIN detail_transaksi dt ON t.id_transaksi = dt.id_transaksi
    LEFT JOIN barang b ON dt.id_barang = b.id_barang
    $where
    GROUP BY t.id_transaksi, t.tanggal, t.nama_pembeli, t.total, u.username
    ORDER BY t.tanggal DESC
");
?>
<?php require_once __DIR__ . '/config/assets.php'; ?>
<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Riwayat transaksi | Toko Komputer</title>
        <link href="<?= assetUrl('assets/vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
        <link href="<?= assetUrl('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
        <link rel="stylesheet" href="<?= assetUrl('assets/css/style.css') ?>">
    </head>

    <body class="role-kasir">

        <?php include 'sidebar.php'; ?>

        <main class="app-wrap" id="konten">
            <div class="panel">

            <h1 class="h4 fw-bold mb-3"><i class="bi bi-clock-history" aria-hidden="true"></i> Riwayat Transaksi</h1>

            <!-- FILTER -->
            <form method="get" class="filter-card row g-3 align-items-end mx-0">
                <div class="col-md-4">
                    <label class="form-label" for="dari">Dari tanggal</label>
                    <input type="date" id="dari" name="dari" class="form-control" value="<?= $dari ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="sampai">Sampai tanggal</label>
                    <input type="date" id="sampai" name="sampai" class="form-control" value="<?= $sampai ?>">
                </div>
                <div class="col-md-4">
                    <button class="btn btn-outline-light">
                        <i class="bi bi-filter"></i> Filter
                    </button>
                </div>
            </form>

            <!-- TABEL -->
            <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th width="40">No</th>
                        <th>Tanggal</th>
                        <th>Pembeli</th>
                        <th>Barang Dibeli</th>
                        <th>Total</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $no=1; while($t=mysqli_fetch_assoc($transaksi)): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= $t['tanggal'] ?></td>
                            <td><?= htmlspecialchars((string) ($t['nama_pembeli'] ?? '')) ?></td>
                            <td style="font-size:13px"><?= htmlspecialchars((string) ($t['daftar_barang'] ?? '')) ?></td>
                            <td class="total-cell">Rp <?= number_format($t['total'],0,',','.') ?></td>
                        </tr>
                    <?php endwhile; ?>
                    <?php if ($no === 1): ?>
                        <tr><td class="empty-cell" colspan="5">Tidak ada transaksi pada periode ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
            </div>

            <a href="kasirdashboard.php" class="btn btn-outline-light mt-3">
            <i class="bi bi-arrow-left"></i> Kembali
            </a>

            </div>
        </main>

    </body>
</html>
