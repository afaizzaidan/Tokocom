<?php
include 'ownercek_login.php';
include 'config/database.php';

require 'config/report_delete.php';

$detailData = null;

if (isset($_GET['detail'])) {
    $idDetail = (int)$_GET['detail'];

    $detailData = mysqli_query($conn, "
        SELECT 
            b.nama_barang,
            dt.qty,
            dt.harga,
            dt.subtotal
        FROM detail_transaksi dt
        LEFT JOIN barang b ON dt.id_barang = b.id_barang
        WHERE dt.id_transaksi = '$idDetail'
    ");
}

require 'config/report_filter.php';
$periodQuery = 'dari=' . $dari . '&amp;sampai=' . $sampai;

$totalQuery = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT SUM(total) AS total_penjualan
        FROM transaksi t $where
    ")
);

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
    <title>Laporan penjualan | Toko Komputer</title>

    <link href="<?= assetUrl('assets/vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= assetUrl('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?= assetUrl('assets/css/style.css') ?>">
    </head>

    <body class="role-owner">

        <?php include 'sidebar.php'; ?>

        <main class="app-wrap" id="konten">
            <div class="panel">
                <?php if ($error !== null): ?>
                    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <h1 class="h4 fw-bold mb-3"><i class="bi bi-receipt" aria-hidden="true"></i> Laporan Penjualan</h1>

                <!-- FILTER -->
                <div class="filter-card">
                    <form method="get" class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label" for="dari">Dari Tanggal</label>
                            <input type="date" id="dari" name="dari" class="form-control" value="<?= $dari ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="sampai">Sampai Tanggal</label>
                            <input type="date" id="sampai" name="sampai" class="form-control" value="<?= $sampai ?>">
                        </div>
                        <div class="col-md-4">
                            <button class="btn btn-outline-light">
                                <i class="bi bi-filter"></i> Filter
                            </button>
                            <a href="ownercetak.php?dari=<?= $dari ?>&amp;sampai=<?= $sampai ?>"
                            target="_blank"
                            class="btn btn-success ms-2">
                                <i class="bi bi-printer"></i> Cetak
                            </a>
                        </div>
                    </form>
                </div>

                <!-- TOTAL -->
                <div class="metric-card report-total">
                    <span class="metric-icon"><i class="bi bi-wallet2" aria-hidden="true"></i></span>
                    <div><span class="metric-label">Total penjualan</span><strong class="metric-value">Rp <?= number_format($totalQuery['total_penjualan'] ?? 0,0,',','.') ?>
                </strong></div>
                </div>

                <!-- TABEL -->
                <div class="table-card">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-primary text-center">
                                <tr>
                                    <th width="40">No</th>
                                    <th>Tanggal</th>
                                    <th>Kasir</th>
                                    <th>Pembeli</th>
                                    <th>Barang Dibeli</th>
                                    <th>Total</th>
                                    <th width="120">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php $no=1; while($t=mysqli_fetch_assoc($transaksi)): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><?= $t['tanggal'] ?></td>
                                    <td><?= htmlspecialchars((string) ($t['username'] ?? '')) ?></td>
                                    <td><?= htmlspecialchars((string) ($t['nama_pembeli'] ?? '')) ?></td>
                                    <td style="font-size:13px">
                                        <?= htmlspecialchars((string) ($t['daftar_barang'] ?? '')) ?>
                                    </td>
                                    <td class="total-cell">
                                        Rp <?= number_format($t['total'],0,',','.') ?>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="?detail=<?= $t['id_transaksi'] ?>&amp;<?= $periodQuery ?>"
                                            class="btn btn-info btn-sm" aria-label="Lihat detail transaksi">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <form method="POST" onsubmit="return confirm('Hapus transaksi? Stok akan dikembalikan.')">
                                                <?= csrfField() ?>
                                                <button type="submit" name="hapus" value="<?= $t['id_transaksi'] ?>" class="btn btn-danger btn-sm" aria-label="Hapus transaksi">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <?php if ($no === 1): ?>
                                <tr><td class="empty-cell" colspan="7">Tidak ada transaksi pada periode ini.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <a href="ownerdashboard.php" class="btn btn-outline-light">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>

            </div>
        </main>

        <?php if ($detailData): ?>
        <div class="modal fade show" id="modalDetail" style="display:block;" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-eye"></i> Detail Transaksi
                    </h5>
                    <a href="?<?= $periodQuery ?>" class="btn-close"></a>
                </div>

                <div class="modal-body">
                    <table class="table table-bordered">
                        <thead class="table-primary text-center">
                            <tr>
                                <th>Barang</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($d = mysqli_fetch_assoc($detailData)): ?>
                            <tr>
                                <td><?= htmlspecialchars((string) ($d['nama_barang'] ?? '')) ?></td>
                                <td class="text-center"><?= $d['qty'] ?></td>
                                <td>Rp <?= number_format($d['harga'] ?? ($d['qty'] > 0 ? $d['subtotal'] / $d['qty'] : 0),0,',','.') ?></td>
                                <td>Rp <?= number_format($d['subtotal'],0,',','.') ?></td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <div class="modal-footer">
                    <a href="?<?= $periodQuery ?>" class="btn btn-secondary">Tutup</a>
                </div>

                </div>
            </div>
        </div>
        <div class="modal-backdrop fade show"></div>
        <?php endif; ?>
        
        <script src="<?= assetUrl('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
    </body>
</html>