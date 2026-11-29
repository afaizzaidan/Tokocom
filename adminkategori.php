<?php
include 'admincek_login.php';
include 'config/database.php';

require 'config/admin_form.php';
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['hapus'])) {
            $conn->prepare('DELETE FROM kategori WHERE id_kategori = ?')->execute([formInt('hapus')]);
        } elseif (isset($_POST['update'])) {
            $conn->prepare('UPDATE kategori SET nama_kategori = ? WHERE id_kategori = ?')
                ->execute([formText('nama_kategori', 50), formInt('id_kategori')]);
        } elseif (isset($_POST['tambah'])) {
            $conn->prepare('INSERT INTO kategori (nama_kategori) VALUES (?)')->execute([formText('nama_kategori', 50)]);
        }
        header('Location: adminkategori.php');
        exit;
    } catch (DomainException $exception) {
        $error = $exception->getMessage();
    } catch (mysqli_sql_exception $exception) {
        error_log($exception->getMessage());
        $error = adminFormError($exception);
    }
}

$dataKategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori");
?>

<?php require_once __DIR__ . '/config/assets.php'; ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kategori | Toko Komputer</title>

    <link href="<?= assetUrl('assets/vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= assetUrl('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?= assetUrl('assets/css/style.css') ?>">
</head>
<body class="role-admin">

<?php include 'sidebar.php'; ?>

<main class="app-wrap" id="konten">
<div class="panel">
                <h1 class="visually-hidden">Kategori</h1>
    <?php if ($error !== null): ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="controls">
        <input type="text" class="form-control" placeholder="Cari kategori..." type="search" aria-label="Cari kategori" id="cariKategori">
        <button class="btn btn-primary ms-auto" onclick="tambahKategori()">
            <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah kategori
        </button>
    </div>

    <div class="grid">
    <?php while($k = mysqli_fetch_assoc($dataKategori)): ?>
        <div class="card-product card-simple text-center">
                    <div class="thumb"><i class="bi bi-tags-fill" aria-hidden="true"></i></div>
                    <div class="product-title">
                <?= htmlspecialchars($k['nama_kategori']) ?>
            </div>

            <div class="card-actions justify-content-center">
                <button class="btn btn-sm btn-outline-light" aria-label="Edit kategori"
                    onclick="editKategori(
                        <?= $k['id_kategori'] ?>,
                        <?= htmlspecialchars(json_encode($k['nama_kategori']), ENT_QUOTES) ?>
                    )">
                    <i class="bi bi-pencil"></i>
                </button>

                <form method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                    <?= csrfField() ?>
                    <input type="hidden" name="hapus" value="<?= $k['id_kategori'] ?>">
                    <button class="btn btn-sm btn-danger" aria-label="Hapus kategori">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    <?php endwhile; ?>
    </div>
	
    <a href="admindashboard.php" class="btn btn-outline-light mt-4">
       	<i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>
</main>

<div class="modal fade" id="modalForm" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST">
                <?= csrfField() ?>
                <input type="hidden" name="id_kategori" id="kid">

                <div class="modal-header">
                    <h5 class="modal-title">Form Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label class="mb-2">Nama Kategori</label>
                    <input type="text"
                           name="nama_kategori"
                           id="knama"
                           class="form-control"
                           placeholder="Contoh: Aksesoris"
                           required>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-success" name="tambah" id="btnTambah">
                        <i class="bi bi-check"></i> Simpan
                    </button>
                    <button class="btn btn-primary d-none" name="update" id="btnUpdate">
                        <i class="bi bi-arrow-repeat"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="<?= assetUrl('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>

<script>
document.getElementById("cariKategori").addEventListener("input", event => {
    const keyword = event.target.value.toLowerCase();
    document.querySelectorAll(".grid .card-product").forEach(card => {
        card.hidden = !card.querySelector(".product-title").textContent.toLowerCase().includes(keyword);
    });
});
const modal = new bootstrap.Modal(document.getElementById('modalForm'));
const kid = document.getElementById('kid');
const knama = document.getElementById('knama');
const btnTambah = document.getElementById('btnTambah');
const btnUpdate = document.getElementById('btnUpdate');

function tambahKategori(){
    kid.value = '';
    knama.value = '';
    btnTambah.classList.remove('d-none');
    btnUpdate.classList.add('d-none');
    modal.show();
}

function editKategori(id,nama){
    kid.value = id;
    knama.value = nama;
    btnTambah.classList.add('d-none');
    btnUpdate.classList.remove('d-none');
    modal.show();
}
</script>

</body>
</html>
