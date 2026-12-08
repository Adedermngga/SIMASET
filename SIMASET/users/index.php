
<?php

require_once __DIR__ . "/../config/database.php";
wajib_login();

$cari = trim($_GET["cari"] ?? "");

if ($cari !== "") {
    $stmt = $conn->prepare(
        "SELECT id, nama, username, role, created_at
         FROM users
         WHERE nama LIKE ? OR username LIKE ?
         ORDER BY id DESC"
    );

    $kata = "%" . $cari . "%";
    $stmt->bind_param("ss", $kata, $kata);
    $stmt->execute();
    $data_pengguna = $stmt->get_result();

} else {
    $data_pengguna = $conn->query(
        "SELECT id, nama, username, role, created_at
         FROM users
         ORDER BY id DESC"
    );

    if (!$data_pengguna) {
        die("Gagal mengambil data pengguna: " . $conn->error);
    }
}

$pageTitle = "Data Pengguna";
$active = "users";

require __DIR__ . "/../includes/header.php";
?>

<div class="container-fluid p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Data Pengguna</h4>
            <p class="text-muted mb-0">
                Kelola akun administrator SIMASET.
            </p>
        </div>

        <a href="tambah.php" class="btn btn-primary">
            + Tambah Pengguna
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">

            <form method="GET" class="row g-2">
                <div class="col-md-5">
                    <input type="text"
                           name="cari"
                           class="form-control"
                           placeholder="Cari nama atau username..."
                           value="<?= e($cari) ?>">
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>

                    <a href="index.php" class="btn btn-secondary">
                        Reset
                    </a>
                </div>
            </form>

        </div>
    </div>

    <div class="card">
        <div class="card-header bg-white">
            <strong>Daftar Pengguna</strong>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Tanggal Dibuat</th>
                            <th width="18%">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if ($data_pengguna->num_rows > 0): ?>

                            <?php $no = 1; ?>

                            <?php while ($user = $data_pengguna->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++ ?></td>

                                    <td><?= e($user["nama"]) ?></td>

                                    <td><?= e($user["username"]) ?></td>

                                    <td>
                                        <span class="badge bg-primary">
                                            <?= e($user["role"]) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= e($user["created_at"]) ?>
                                    </td>

                                    <td>
                                        <a href="edit.php?id=<?= (int)$user["id"] ?>"
                                           class="btn btn-warning btn-sm">
                                            Edit
                                        </a>

                                        <?php if ((int)$user["id"] !== (int)$_SESSION["user_id"]): ?>
                                            <form method="POST"
                                                  action="hapus.php"
                                                  class="d-inline form-hapus">

                                                <input type="hidden"
                                                       name="csrf_token"
                                                       value="<?= e(csrf_token()) ?>">

                                                <input type="hidden"
                                                       name="id"
                                                       value="<?= (int)$user["id"] ?>">

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-muted small">
                                                Akun aktif
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada data pengguna.
                                </td>
                            </tr>

                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<?php require __DIR__ . "/../includes/footer.php"; ?>
