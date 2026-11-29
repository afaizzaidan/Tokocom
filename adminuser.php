<?php
include 'admincek_login.php';
include 'config/database.php';

require 'config/admin_form.php';
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['hapus'])) {
            $id = formInt('hapus');
            if ($id === $_SESSION['id_user']) {
                throw new DomainException('Akun yang sedang Anda gunakan tidak dapat dihapus.');
            }
            $conn->prepare('DELETE FROM users WHERE id_user = ?')->execute([$id]);
        } elseif (isset($_POST['tambah']) || isset($_POST['update'])) {
            $username = formText('username', 50);
            $role = formInt('id_role');
            $password = $_POST['password'] ?? '';
            $editing = isset($_POST['update']);
            if (!is_string($password) || strlen($password) > 72 || str_contains($password, chr(0))
                || (!$editing && $password === '')) {
                throw new DomainException('Masukkan password yang valid dengan panjang maksimal 72 byte.');
            }
            $id = $editing ? formInt('id_user') : null;
            if ($id === $_SESSION['id_user'] && $role !== $_SESSION['id_role']) {
                throw new DomainException('Peran akun yang sedang Anda gunakan tidak dapat diubah.');
            }
            if ($password !== '') {
                require 'config/password_schema.php';
                $hash = password_hash($password, PASSWORD_DEFAULT);
            }
            if (!$editing) {
                $conn->prepare('INSERT INTO users (username, password, id_role) VALUES (?, ?, ?)')
                    ->execute([$username, $hash, $role]);
            } elseif ($password !== '') {
                $conn->prepare('UPDATE users SET username = ?, password = ?, id_role = ? WHERE id_user = ?')
                    ->execute([$username, $hash, $role, $id]);
            } else {
                $conn->prepare('UPDATE users SET username = ?, id_role = ? WHERE id_user = ?')
                    ->execute([$username, $role, $id]);
            }
            if ($id === $_SESSION['id_user']) {
                $_SESSION['username'] = $username;
            }
        }
        header('Location: adminuser.php');
        exit;
    } catch (DomainException $exception) {
        $error = $exception->getMessage();
    } catch (mysqli_sql_exception $exception) {
        error_log($exception->getMessage());
        $error = adminFormError($exception);
    }
}

$dataUser = mysqli_query($conn,"
    SELECT users.*, roles.nama_role
    FROM users JOIN roles ON users.id_role = roles.id_role
");
$dataRole = mysqli_query($conn,"SELECT * FROM roles");
?>

<?php require_once __DIR__ . '/config/assets.php'; ?>
<!doctype html>
<html lang="id">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengguna | Toko Komputer</title>

    <link href="<?= assetUrl('assets/vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= assetUrl('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?= assetUrl('assets/css/style.css') ?>">
    </head>
    <body class="role-admin">

    <?php include 'sidebar.php'; ?>

    <main class="app-wrap" id="konten">
        <div class="panel">
                <h1 class="visually-hidden">Pengguna</h1>
    <?php if ($error !== null): ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

            <div class="controls">
                <input class="form-control" placeholder="Cari pengguna..." type="search" id="cariPengguna" aria-label="Cari pengguna">
                <button class="btn btn-primary ms-auto" onclick="tambahUser()">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah pengguna
                </button>
            </div>

            <div class="grid">
            <?php while($u=mysqli_fetch_assoc($dataUser)): ?>
                <div class="card-product card-simple text-center">
                    <div class="thumb"><i class="bi bi-person-circle" aria-hidden="true"></i></div>
                    <div class="product-title">
                        <?= htmlspecialchars($u['username']) ?>
                    </div>

                    <div class="badge-role">
                        <?= htmlspecialchars((string) ($u['nama_role'] ?? '')) ?>
                    </div>

                    <div class="card-actions justify-content-center">
                        <button class="btn btn-sm btn-outline-light" aria-label="Edit pengguna"
                            onclick="editUser(
                                <?= $u['id_user'] ?>,
                                <?= htmlspecialchars(json_encode($u['username']), ENT_QUOTES) ?>,
                                '<?= $u['id_role'] ?>'
                            )">
                            <i class="bi bi-pencil"></i>
                        </button>

                        <form method="POST" onsubmit="return confirm('Hapus user ini?')">
                            <?= csrfField() ?>
                            <input type="hidden" name="hapus" value="<?= $u['id_user'] ?>">
                            <button class="btn btn-sm btn-danger" aria-label="Hapus pengguna">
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
                    <input type="hidden" name="id_user" id="uid">

                    <div class="modal-header">
                        <h5 class="modal-title">Form User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <label>Username</label>
                        <input name="username" id="uname" class="form-control mb-2" required>

                        <label>Password <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
                        <input id="upassword" name="password" type="password" class="form-control mb-2">

                        <label>Role</label>
                        <select name="id_role" id="urole" class="form-select">
                            <?php mysqli_data_seek($dataRole,0); while($r=mysqli_fetch_assoc($dataRole)): ?>
                                <option value="<?= $r['id_role'] ?>">
                                    <?= htmlspecialchars((string) ($r['nama_role'] ?? '')) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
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
        document.getElementById("cariPengguna").addEventListener("input", event => {
            const keyword = event.target.value.toLowerCase().trim();
            document.querySelectorAll(".grid .card-product").forEach(card => {
                card.hidden = !card.textContent.toLowerCase().includes(keyword);
            });
        });
        const modal = new bootstrap.Modal(document.getElementById('modalForm'));
        const uid = document.getElementById('uid');
        const uname = document.getElementById('uname');
        const upassword = document.getElementById('upassword');
        const urole = document.getElementById('urole');
        const btnTambah = document.getElementById('btnTambah');
        const btnUpdate = document.getElementById('btnUpdate');

        function tambahUser(){
            uid.value = '';
            uname.value = '';
            urole.selectedIndex = 0;
            upassword.value = '';
            upassword.required = true;
            btnTambah.classList.remove('d-none');
            btnUpdate.classList.add('d-none');
            modal.show();
        }

        function editUser(id,u,r){
            uid.value = id;
            uname.value = u;
            urole.value = r;
            upassword.value = '';
            upassword.required = false;
            btnTambah.classList.add('d-none');
            btnUpdate.classList.remove('d-none');
            modal.show();
    }
    </script>

    </body>
</html>
