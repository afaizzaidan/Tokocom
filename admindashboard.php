<?php
require 'admincek_login.php';
?>
<?php require_once __DIR__ . '/config/assets.php'; ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ringkasan Admin | Toko Komputer</title>
    <link href="<?= assetUrl('assets/vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= assetUrl('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
    <link href="<?= assetUrl('assets/css/style.css') ?>" rel="stylesheet">
    
</head>
<body class="role-admin">
<?php include 'sidebar.php'; ?>
<main class="app-wrap" id="konten">
    <div class="panel">
        <div class="mb-4">
            <h1 class="h3 fw-bold mb-1">Dashboard Admin</h1>
            <div class="meta">Selamat datang, <b><?= htmlspecialchars($_SESSION['username']) ?></b></div>
        </div>
        <div class="grid">
            <?php foreach ([
                ['bi-cpu', 'Manajemen Barang', 'Tambah & kelola stok', 'adminbarang.php'],
                ['bi-tags', 'Kategori', 'Kelompokkan produk', 'adminkategori.php'],
                ['bi-people', 'User & Role', 'Manajemen akun', 'adminuser.php'],
                ['bi-bar-chart-line', 'Laporan', 'Ringkasan penjualan', 'adminlaporan.php'],
            ] as [$icon, $label, $description, $link]): ?>
                <div class="card-product card-simple text-center">
                    <div class="thumb"><i class="bi <?= $icon ?>" aria-hidden="true"></i></div>
                    <div class="product-title"><?= $label ?></div>
                    <div class="meta mb-3"><?= $description ?></div>
                    <a href="<?= $link ?>" class="btn btn-outline-light btn-sm">Buka</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>
</body>
</html>
