<?php
include 'admincek_login.php';
include 'config/database.php';

require 'config/admin_form.php';
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['hapus'])) {
            $conn->prepare('DELETE FROM barang WHERE id_barang = ?')->execute([formInt('hapus')]);
        } elseif (isset($_POST['tambah']) || isset($_POST['update'])) {
            $values = [formText('nama_barang', 100), formInt('id_kategori'), formInt('harga', 0), formInt('stok', 0)];
            if (isset($_POST['update'])) {
                $values[] = formInt('id_barang');
                $values[] = formInt('stok_awal', 0);
                $stmt = $conn->prepare('UPDATE barang SET nama_barang = ?, id_kategori = ?, harga = ?, stok = ? WHERE id_barang = ? AND stok = ?');
            } else {
                $stmt = $conn->prepare('INSERT INTO barang (nama_barang, id_kategori, harga, stok) VALUES (?, ?, ?, ?)');
            }
            $stmt->execute($values);
            if (isset($_POST['update']) && $stmt->affected_rows === 0) {
                $current = $conn->prepare('SELECT stok FROM barang WHERE id_barang = ?');
                $current->execute([$values[4]]);
                $product = $current->get_result()->fetch_assoc();
                if (!$product || (int) $product['stok'] !== $values[5]) {
                    throw new DomainException('Data barang atau stok sudah berubah. Periksa data terbaru dan coba lagi.');
                }
            }
        }
        header('Location: adminbarang.php');
        exit;
    } catch (DomainException $exception) {
        $error = $exception->getMessage();
    } catch (mysqli_sql_exception $exception) {
        error_log($exception->getMessage());
        $error = adminFormError($exception);
    }
}

/* ================= DATA ================= */
$dataKategori = mysqli_query($conn,"
    SELECT * FROM kategori ORDER BY nama_kategori
");
?>

<?php require_once __DIR__ . '/config/assets.php'; ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<title>Barang | Toko Komputer</title>

<link href="<?= assetUrl('assets/vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
<link href="<?= assetUrl('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
<link rel="stylesheet" href="<?= assetUrl('assets/css/style.css') ?>">
</head>

    <body class="role-admin">

    <?php include 'sidebar.php'; ?>

    <main class="app-wrap" id="konten">
        <div class="panel">
                <h1 class="visually-hidden">Barang</h1>
    <?php if ($error !== null): ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

            <div class="controls mb-4">
                <input id="search" class="form-control" placeholder="Cari barang..." type="search" aria-label="Cari barang">
                <button class="btn btn-primary ms-auto" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah barang
                </button>
            </div>

            <!-- ================= LOOP PER KATEGORI ================= -->
            <?php while ($k = mysqli_fetch_assoc($dataKategori)): ?>

                <h5 class="fw-bold text-white mt-4 mb-3">
                    <i class="bi bi-tags-fill"></i>
                    <?= htmlspecialchars((string) ($k['nama_kategori'] ?? '')) ?>
                </h5>

                <div class="grid">
                <?php
                $barang = mysqli_query($conn,"
                    SELECT * FROM barang
                    WHERE id_kategori = '{$k['id_kategori']}'
                    ORDER BY nama_barang
                ");

                if (mysqli_num_rows($barang) == 0):
                ?>
                    <div class="text-muted mb-4">
                        Tidak ada barang di kategori ini
                    </div>
                <?php endif; ?>

                <?php while ($b = mysqli_fetch_assoc($barang)):
                    $stokClass = $b['stok'] <= 5 ? 'stock-low' : 'stock-ok';
                ?>
                    <div class="card-product" data-name="<?= htmlspecialchars(strtolower($b['nama_barang'])) ?>">
                        <div class="thumb"><?= htmlspecialchars((string) ($b['nama_barang'] ?? '')) ?></div>

                        <div class="d-flex flex-column align-items-center justify-content-center mt-3">
                            <div class="price mb-2">
                                Rp <?= number_format($b['harga'],0,',','.') ?>
                            </div>
                            <div class="badge-stock <?= $stokClass ?>">
                                Stok <?= $b['stok'] ?>
                            </div>
                        </div>

                        <div class="d-flex justify-content-center align-items-center gap-2 mt-3">
                            <button type="button"
                                class="btn btn-sm btn-info btn-view" aria-label="Lihat detail barang"
                                data-nama="<?= htmlspecialchars($b['nama_barang']) ?>"
                                data-kategori="<?= htmlspecialchars($k['nama_kategori'] ?? '') ?>"
                                data-harga="<?= number_format($b['harga'],0,',','.') ?>"
                                data-stok="<?= $b['stok'] ?>">
                                <i class="bi bi-eye"></i>
                            </button>

                            <!-- EDIT -->
                            <button type="button"
                                class="btn btn-sm btn-outline-light btn-edit" aria-label="Edit barang"
                                data-id="<?= $b['id_barang'] ?>"
                                data-nama="<?= htmlspecialchars((string) ($b['nama_barang'] ?? '')) ?>"
                                data-kategori="<?= $b['id_kategori'] ?>"
                                data-harga="<?= $b['harga'] ?>"
                                data-stok="<?= $b['stok'] ?>">
                                <i class="bi bi-pencil"></i>
                            </button>

                            <!-- HAPUS -->
                            <form method="POST" onsubmit="return confirm('Yakin hapus data?')" class="m-0">
                                <?= csrfField() ?>
                                <input type="hidden" name="hapus" value="<?= $b['id_barang'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger" aria-label="Hapus barang">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>

                    </div>
                <?php endwhile; ?>
                </div>

            <?php endwhile; ?>

            <a href="admindashboard.php" class="btn btn-outline-light mt-4">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>

        </div>
    </main>

    <!-- ================= MODAL TAMBAH ================= -->
    <div class="modal fade" id="modalTambah">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <?= csrfField() ?>

                <div class="modal-header">
                    <h5 class="modal-title">Tambah Barang</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Barang</label>
                        <input name="nama_barang" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="id_kategori" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <?php
                            $kategoriTambah = mysqli_query($conn,"SELECT * FROM kategori");
                            while($kt=mysqli_fetch_assoc($kategoriTambah)):
                            ?>
                            <option value="<?= $kt['id_kategori'] ?>">
                                <?= htmlspecialchars((string) ($kt['nama_kategori'] ?? '')) ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col">
                            <label>Harga</label>
                            <input type="number" name="harga" min="0" max="2147483647" class="form-control" required>
                        </div>
                        <div class="col">
                            <label>Stok</label>
                            <input type="number" name="stok" min="0" max="2147483647" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-success" name="tambah">Simpan</button>
                </div>

                </form>
            </div>
        </div>
    </div>

    <!-- ================= MODAL EDIT ================= -->
    <div class="modal fade" id="modalEdit">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <?= csrfField() ?>

                <input type="hidden" name="id_barang" id="edit_id">
                <input type="hidden" name="stok_awal" id="edit_stok_awal">

                <div class="modal-header">
                    <h5 class="modal-title">Edit Barang</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Barang</label>
                        <input name="nama_barang" id="edit_nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Kategori</label>
                        <select name="id_kategori" id="edit_kategori" class="form-select" required>
                            <?php
                            $kategoriEdit = mysqli_query($conn,"SELECT * FROM kategori");
                            while($ke=mysqli_fetch_assoc($kategoriEdit)):
                            ?>
                            <option value="<?= $ke['id_kategori'] ?>">
                                <?= htmlspecialchars((string) ($ke['nama_kategori'] ?? '')) ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col">
                            <label>Harga</label>
                            <input type="number" name="harga" min="0" max="2147483647" id="edit_harga" class="form-control" required>
                        </div>
                        <div class="col">
                            <label>Stok</label>
                            <input type="number" name="stok" min="0" max="2147483647" id="edit_stok" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary" name="update">Update</button>
                </div>

                </form>
            </div>
        </div>
    </div>

    <!-- ================= MODAL VIEW ================= -->
    <div class="modal fade" id="modalView" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-eye"></i> Detail Barang
                    </h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="40%">Nama Barang</th>
                            <td id="view_nama"></td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td id="view_kategori"></td>
                        </tr>
                        <tr>
                            <th>Harga</th>
                            <td>Rp <span id="view_harga"></span></td>
                        </tr>
                        <tr>
                            <th>Stok</th>
                            <td id="view_stok"></td>
                        </tr>
                    </table>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>

            </div>
        </div>
    </div>

    <script src="<?= assetUrl('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>

    <script>
    document.getElementById("search").addEventListener("input", event => {
        const keyword = event.target.value.toLowerCase();
        document.querySelectorAll(".grid").forEach(grid => {
            let visible = false;
            grid.querySelectorAll("[data-name]").forEach(card => {
                card.hidden = !card.dataset.name.toLowerCase().includes(keyword);
                visible ||= !card.hidden;
            });
            const heading = grid.previousElementSibling;
            if (heading && heading.tagName === "H5") heading.hidden = keyword !== "" && !visible;
        });
    });
    document.querySelectorAll('.btn-edit').forEach(btn=>{
        btn.onclick = ()=>{
            document.getElementById('edit_id').value = btn.dataset.id;
            document.getElementById('edit_nama').value = btn.dataset.nama;
            document.getElementById('edit_kategori').value = btn.dataset.kategori;
            document.getElementById('edit_harga').value = btn.dataset.harga;
            document.getElementById('edit_stok').value = btn.dataset.stok;
            document.getElementById('edit_stok_awal').value = btn.dataset.stok;
            new bootstrap.Modal(document.getElementById('modalEdit')).show();
        }
    });

    document.querySelectorAll('.btn-view').forEach(btn=>{
    btn.onclick = ()=>{
        document.getElementById('view_nama').innerText = btn.dataset.nama;
        document.getElementById('view_kategori').innerText = btn.dataset.kategori;
        document.getElementById('view_harga').innerText = btn.dataset.harga;
        document.getElementById('view_stok').innerText = btn.dataset.stok;

        new bootstrap.Modal(
            document.getElementById('modalView')
        ).show();
    }
    });
    </script>

    </body>
</html>
