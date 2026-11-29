<?php
include 'kasircek_login.php';
include 'config/database.php';

require 'config/admin_form.php';

$error = null;
$_SESSION['sale_token'] ??= bin2hex(random_bytes(32));
if (isset($_POST['proses'])) {
    $items = [];
    try {
        if (!is_string($_POST['sale_token'] ?? null) || !hash_equals($_SESSION['sale_token'], $_POST['sale_token'])) {
            throw new DomainException('Form transaksi sudah digunakan. Periksa riwayat sebelum mencoba lagi.');
        }
        $buyer = formText('nama_pembeli', 100);
        if (!is_array($_POST['barang_id'] ?? null) || !is_array($_POST['qty'] ?? null) || !$_POST['barang_id']) {
            throw new DomainException('Pilih minimal satu barang.');
        }
        $limits = ['options' => ['min_range' => 1, 'max_range' => 2147483647]];
        foreach ($_POST['barang_id'] as $value) {
            $id = filter_var($value, FILTER_VALIDATE_INT, $limits);
            $qty = $id !== false ? filter_var($_POST['qty'][$id] ?? null, FILTER_VALIDATE_INT, $limits) : false;
            if ($qty === false || isset($items[$id])) {
                throw new DomainException('Periksa jumlah setiap barang yang dipilih.');
            }
            $items[$id] = $qty;
        }
        ksort($items, SORT_NUMERIC);

        $conn->begin_transaction();
        $sale = $conn->prepare("INSERT INTO transaksi (id_user, nama_pembeli, tanggal, total, status) VALUES (?, ?, ?, 0, 'selesai')");
        $sale->execute([$_SESSION['id_user'], $buyer, date('Y-m-d H:i:s')]);
        $saleId = $conn->insert_id;
        $product = $conn->prepare('SELECT harga, stok FROM barang WHERE id_barang = ? FOR UPDATE');
        $detail = $conn->prepare('INSERT INTO detail_transaksi (id_transaksi, id_barang, qty, harga, subtotal) VALUES (?, ?, ?, ?, ?)');
        $stock = $conn->prepare('UPDATE barang SET stok = stok - ? WHERE id_barang = ?');
        $total = 0;

        foreach ($items as $id => $qty) {
            $product->execute([$id]);
            $row = $product->get_result()->fetch_assoc();
            if (!$row || $qty > $row['stok']) {
                throw new DomainException('Stok berubah atau tidak mencukupi. Periksa daftar barang dan coba lagi.');
            }
            $price = (int) $row['harga'];
            $subtotal = $price * $qty;
            if ($price < 0 || $subtotal > 2147483647 - $total) {
                throw new DomainException('Harga barang atau total transaksi di luar batas yang dapat disimpan.');
            }
            $total += $subtotal;
            $detail->execute([$saleId, $id, $qty, $price, $subtotal]);
            $stock->execute([$qty, $id]);
        }

        $conn->prepare('UPDATE transaksi SET total = ? WHERE id_transaksi = ?')->execute([$total, $saleId]);
        $conn->commit();
        unset($_SESSION['sale_token']);
        header('Location: kasirtransaksi.php?success=1');
        exit;
    } catch (DomainException $exception) {
        $conn->rollback();
        $error = $exception->getMessage();
    } catch (mysqli_sql_exception $exception) {
        $conn->rollback();
        error_log($exception->getMessage());
        $error = 'Transaksi gagal disimpan. Silakan coba lagi.';
    }
}

/* ================= DATA BARANG ================= */
$dataBarang = mysqli_query($conn,"
    SELECT barang.*, kategori.nama_kategori
    FROM barang
    JOIN kategori ON barang.id_kategori = kategori.id_kategori
    WHERE barang.stok > 0
    ORDER BY kategori.nama_kategori, barang.nama_barang
");
?>

<?php require_once __DIR__ . '/config/assets.php'; ?>
<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Transaksi penjualan | Toko Komputer</title>

        <link href="<?= assetUrl('assets/vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
        <link href="<?= assetUrl('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
        <link rel="stylesheet" href="<?= assetUrl('assets/css/style.css') ?>">
    </head>

    <body class="role-kasir">

        <?php include 'sidebar.php'; ?>

        <main class="app-wrap" id="konten">
            <div class="panel">

                <h1 class="h4 fw-bold mb-3"><i class="bi bi-receipt" aria-hidden="true"></i> Transaksi Penjualan</h1>

                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success">
                        Transaksi berhasil disimpan
                    </div>
                <?php endif; ?>

                <?php if ($error !== null): ?>
                    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST" id="formTransaksi">
                    <?= csrfField() ?>
                    <input type="hidden" name="sale_token" value="<?= $_SESSION['sale_token'] ?>">

                    <div class="mb-3">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="namaPembeli">Nama pembeli</label>
                                <input type="text" name="nama_pembeli" id="namaPembeli" class="form-control" maxlength="100" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="searchBarang">Cari barang</label>
                                <input type="search"
                                    id="searchBarang"
                                    class="form-control"
                                    placeholder="Ketik nama barang...">
                                </div>
                    </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th>Pilih</th>
                                    <th>Barang</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th width="120">Jumlah</th>
                                </tr>
                            </thead>

                            <tbody id="tabelBarang">

                                <?php
                                $lastKategori = '';
                                while ($b = mysqli_fetch_assoc($dataBarang)):
                                    if ($lastKategori != $b['nama_kategori']):
                                ?>
                                <tr class="table-secondary fw-bold kategori-row">
                                    <td colspan="5">
                                        <i class="bi bi-tags-fill"></i>
                                        <?= htmlspecialchars((string) ($b['nama_kategori'] ?? '')) ?>
                                    </td>
                                </tr>
                                <?php
                                    $lastKategori = $b['nama_kategori'];
                                    endif;
                                ?>
                                <tr class="barang-row"
                                    data-nama="<?= htmlspecialchars(strtolower($b['nama_barang'])) ?>">

                                    <td class="text-center">
                                        <input type="checkbox"
                                            name="barang_id[]"
                                            aria-label="Pilih <?= htmlspecialchars($b['nama_barang']) ?>"
                                            value="<?= $b['id_barang'] ?>"
                                            data-nama="<?= htmlspecialchars($b['nama_barang']) ?>"
                                            data-harga="<?= $b['harga'] ?>">
                                    </td>

                                    <td><?= htmlspecialchars((string) ($b['nama_barang'] ?? '')) ?></td>

                                    <td class="text-end">
                                        Rp <?= number_format($b['harga'],0,',','.') ?>
                                    </td>

                                    <td class="text-center"><?= $b['stok'] ?></td>

                                    <td>
                                        <input type="number"
                                            name="qty[<?= $b['id_barang'] ?>]" disabled
                                            class="form-control"
                                            aria-label="Jumlah <?= htmlspecialchars($b['nama_barang']) ?>"
                                            min="1"
                                            max="<?= $b['stok'] ?>">
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                                <tr id="noProducts" hidden><td colspan="5" class="empty-cell"></td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="checkout-summary">
                        <div aria-live="polite">
                            <span class="metric-label" id="summaryCount">0 jenis barang dipilih</span>
                            <strong class="metric-value" id="summaryTotal">Rp 0</strong>
                        </div>
                        <button type="button" class="btn btn-success" id="btnPreview" disabled>
                            <i class="bi bi-eye" aria-hidden="true"></i> Proses Transaksi
                        </button>
                    </div>

                </form>

            </div>
        </main>

        <!-- ================= MODAL PREVIEW ================= -->
        <div class="modal fade" id="modalPreview" tabindex="-1" aria-labelledby="previewTitle">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="previewTitle">Tinjau transaksi</h5>
                        <button class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Barang</th>
                                    <th width="80">Jumlah</th>
                                    <th width="140">Harga</th>
                                    <th width="140">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="previewBody"></tbody>
                            <tfoot>
                                <tr class="fw-bold">
                                    <td colspan="3" class="text-end">TOTAL</td>
                                    <td class="total-cell" id="previewTotal">Rp 0</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary"
                            data-bs-dismiss="modal">
                            Batal
                        </button>

                        <button type="submit"
                            name="proses"
                            form="formTransaksi"
                            class="btn btn-success">
                            Konfirmasi Transaksi
                        </button>
                    </div>

                </div>
            </div>
        </div>

        <script src="<?= assetUrl('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>

        <script src="<?= assetUrl('assets/js/kasir-transaksi.js') ?>"></script>

    </body>
</html>
