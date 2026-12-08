
<?php

require_once __DIR__ . "/../config/database.php";
wajib_login();

$error = "";
$nama = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    cek_csrf();

    $nama = trim($_POST["nama"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi_password"] ?? "";

    if ($nama === "" || $username === "" || $password === "") {
        $error = "Semua kolom wajib diisi.";

    } elseif (strlen($password) < 6) {
        $error = "Password minimal terdiri dari 6 karakter.";

    } elseif ($password !== $konfirmasi) {
        $error = "Konfirmasi password tidak sesuai.";

    } else {

        // Periksa apakah username sudah digunakan
        $cek = $conn->prepare(
            "SELECT id FROM users WHERE username = ?"
        );

        $cek->bind_param("s", $username);
        $cek->execute();

        $sudahAda = $cek->get_result()->num_rows > 0;
        $cek->close();

        if ($sudahAda) {
            $error = "Username sudah digunakan. Silakan gunakan username lain.";

        } else {

            // Enkripsi password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            // Simpan pengguna baru dengan role Admin
            $stmt = $conn->prepare(
                "INSERT INTO users (nama, username, password, role)
                 VALUES (?, ?, ?, 'admin')"
            );

            if (!$stmt) {
                die("Kesalahan database: " . $conn->error);
            }

            $stmt->bind_param(
                "sss",
                $nama,
                $username,
                $password_hash
            );

            if ($stmt->execute()) {
                $stmt->close();
                header("Location: index.php");
                exit;
            } else {
                $error = "Gagal menambahkan pengguna: " . $stmt->error;
                $stmt->close();
            }
        }
    }
}

$pageTitle = "Tambah Pengguna";
$active = "users";

require __DIR__ . "/../includes/header.php";
?>

<div class="container-fluid p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Tambah Pengguna</h4>
            <p class="text-muted mb-0">
                Tambahkan akun administrator baru.
            </p>
        </div>

        <a href="index.php" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            <?php if ($error !== ""): ?>
                <div class="alert alert-danger">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST">

                <input type="hidden" name="csrf_token"
                       value="<?= e(csrf_token()) ?>">

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text"
                           name="nama"
                           class="form-control"
                           placeholder="Masukkan nama lengkap"
                           value="<?= e($nama) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text"
                           name="username"
                           class="form-control"
                           placeholder="Masukkan username"
                           value="<?= e($username) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Minimal 6 karakter"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password"
                           name="konfirmasi_password"
                           class="form-control"
                           placeholder="Masukkan ulang password"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <input type="text"
                           class="form-control"
                           value="Administrator"
                           readonly>
                    <small class="text-muted">
                        Semua pengguna memiliki hak akses Admin.
                    </small>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Pengguna
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Batal
                </a>

            </form>

        </div>
    </div>

</div>

<?php require __DIR__ . "/../includes/footer.php"; ?>
