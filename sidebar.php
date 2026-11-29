<?php
if (!isset($_SESSION['username'], $_SESSION['id_role'])) {
    header('Location: index.php');
    exit;
}

$menus = [
    1 => ['Admin', [
        ['admindashboard.php', 'Dashboard'],
        ['adminbarang.php', 'Barang'],
        ['adminkategori.php', 'Kategori'],
        ['adminuser.php', 'User'],
        ['adminlaporan.php', 'Laporan'],
    ]],
    2 => ['Kasir', [
        ['kasirdashboard.php', 'Dashboard'],
        ['kasirtransaksi.php', 'Transaksi'],
        ['kasirriwayat.php', 'Riwayat'],
    ]],
    3 => ['Owner', [
        ['ownerdashboard.php', 'Dashboard'],
        ['ownerlaporan.php', 'Laporan'],
    ]],
];
[$roleLabel, $menu] = $menus[(int) $_SESSION['id_role']];
$currentPage = basename($_SERVER['SCRIPT_NAME']);
$username = $_SESSION['username'];
?>
<a class="skip-link" href="#konten">Ke konten utama</a>
<header class="nav-glass">
    <a class="nav-brand" href="<?= $menu[0][0] ?>"><i class="bi bi-cpu-fill" aria-hidden="true"></i> Toko Komputer</a>
    <nav class="nav-menu" aria-label="Navigasi <?= $roleLabel ?>">
        <?php foreach ($menu as [$href, $label]): ?>
            <a href="<?= $href ?>" <?= $currentPage === $href ? 'aria-current="page"' : '' ?>><?= $label ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="nav-account">
        <span class="user-chip"><i class="bi bi-person-circle" aria-hidden="true"></i> <?= htmlspecialchars($username) ?></span>
        <a href="auth/logout.php" class="btn-logout">Logout</a>
    </div>
</header>
