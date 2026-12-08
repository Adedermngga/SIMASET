
<?php

require_once __DIR__ . "/../config/database.php";
wajib_login();

$id = (int)($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Ambil data pengguna
$stmt = $conn->prepare(
    "SELECT id, nama, username FROM users WHERE id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();

$hasil = $stmt->get_result();
$user = $hasil->fetch_assoc();
$stmt->close();

if (!$user) {
    exit("Data pengguna tidak ditemukan.");
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    cek_csrf();

    $nama = trim($_POST["nama"] ?? "");
    $username = trim($_POST["username"] ?? "");

    if ($nama === "" || $username === "") {
        $error = "Nama dan username wajib diisi.";

    } else {

        // Periksa username agar tidak sama dengan pengguna lain
        $cek = $conn->prepare(
            "SELECT id FROM users WHERE username = ? AND id != ?"
        );
        $cek->bind_param("si", $username, $id);
        $cek->execute();

        $usernameAda = $cek->get_result()->num_rows > 0;
        $cek->close();

        if ($usernameAda) {
            $error = "Username sudah digunakan oleh pengguna lain.";

        } else {

            // Perbarui nama dan username saja
            $stmt = $conn->prepare(
                "UPDATE users SET nama = ?, username = ? WHERE id = ?"
            );

            if (!$stmt) {
                die("Kesalahan database: " . $conn->error);
            }

            $stmt->bind_param("ssi", $nama, $username, $id);

            if ($stmt->execute()) {

                // Perbarui session jika akun yang diedit sedang login
                if ((int)$_SESSION["user_id"] === $id) {
                    $_SESSION["nama"] = $nama;
                    $_SESSION["username"] = $username;
                }

                $stmt->close();

                header("Location: index.php");
                exit;

            } else {
                $error = "Gagal memperbarui data pengguna.";
                $stmt->close();
            }
        }
    }

    $user["nama"] = $nama;
    $user["username"] = $username;
}

$pageTitle = "Edit Pengguna";
$active = "users";

require __DIR__ . "/../includes/header.php";
?>

<div class="container-fluid p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Edit Pengguna</h4>
            <p class="text-muted mb-0">
                Ubah nama lengkap dan username administrator.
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
                           value="<?= e($user["nama"]) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text"
                           name="username"
                           class="form-control"
                           value="<?= e($user["username"]) ?>"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <input type="text"
                           class="form-control"
                           value="Administrator"
                           readonly>
                </div>

                <div class="alert alert-info">
                    Password akun tidak akan diubah melalui halaman ini.
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Batal
                </a>

            </form>

        </div>
    </div>

</div>

<?php require __DIR__ . "/../includes/footer.php"; ?>
