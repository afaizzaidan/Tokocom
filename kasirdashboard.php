<?php
require 'kasircek_login.php';
?>
<?php require_once __DIR__ . '/config/assets.php'; ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ringkasan Kasir | Toko Komputer</title>
    <link href="<?= assetUrl('assets/vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= assetUrl('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
    <link href="<?= assetUrl('assets/css/style.css') ?>" rel="stylesheet">
    
</head>
<body class="role-kasir">
<?php include 'sidebar.php'; ?>
<main class="app-wrap" id="konten">
    <div class="panel">
        <h1 class="h4 mb-3">Dashboard <b><?= htmlspecialchars($_SESSION['username']) ?></b></h1>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card-product text-center h-100">
                    <div class="thumb"><i class="bi bi-cart-check" aria-hidden="true"></i></div>
                    <h2 class="h6 mt-2">Transaksi Penjualan</h2>
                    <p class="meta">Proses transaksi pelanggan</p>
                    <a href="kasirtransaksi.php" class="btn btn-outline-light btn-sm mt-2">Mulai Transaksi</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-product text-center h-100">
                    <div class="thumb"><i class="bi bi-clock-history" aria-hidden="true"></i></div>
                    <h2 class="h6 mt-2">Riwayat Transaksi</h2>
                    <p class="meta">Lihat transaksi yang Anda proses</p>
                    <a href="kasirriwayat.php" class="btn btn-outline-light btn-sm mt-2">Lihat Riwayat</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-product text-center h-100">
                    <div class="thumb"><i class="bi bi-person-circle" aria-hidden="true"></i></div>
                    <h2 class="h6 mt-2">Profil Saya</h2>
                    <p class="meta">Akun kasir</p>
                    <span class="badge-role">Kasir</span>
                </div>
            </div>
        </div>
    </div>
</main>
</body>
</html>
