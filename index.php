<?php require_once __DIR__ . '/config/assets.php'; ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Toko Komputer</title>
    <link href="<?= assetUrl('assets/vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= assetUrl('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
    <link href="<?= assetUrl('assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="login-page">
<main class="login-panel">
    <header class="login-title">
        <h1>Toko Komputer</h1>
        <p>Silakan login untuk melanjutkan</p>
    </header>
    <form method="post" action="auth/login_proses.php">
        <?php if (($_GET['error'] ?? null) === 'login'): ?>
            <p class="alert alert-danger" role="alert">Username atau password salah.</p>
        <?php endif; ?>
        <div class="mb-3">
            <label class="form-label" for="username">Username</label>
            <div class="input-group">
                <span class="input-group-text" aria-hidden="true"><i class="bi bi-person"></i></span>
                <input class="form-control" id="username" name="username" autocomplete="username" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <div class="input-group">
                <span class="input-group-text" aria-hidden="true"><i class="bi bi-lock"></i></span>
                <input class="form-control" type="password" id="password" name="password" autocomplete="current-password" required>
            </div>
        </div>
        <button class="btn btn-primary w-100" type="submit"><i class="bi bi-box-arrow-in-right me-1" aria-hidden="true"></i> Login</button>
    </form>
    <p class="login-footer">&copy; <?= date('Y') ?> Toko Komputer</p>
</main>
</body>
</html>
