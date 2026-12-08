
<?php

require_once __DIR__ . "/../config/database.php";
wajib_login();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

cek_csrf();

$id = (int)($_POST["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");

if (!$stmt) {
    die("Kesalahan database: " . $conn->error);
}

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: index.php");
    exit;
}

$error = "Data aset gagal dihapus: " . $stmt->error;
$stmt->close();

$pageTitle = "Hapus Data Aset";
$active = "products";

require __DIR__ . "/../includes/header.php";
?>

<div class="container-fluid p-4">
    <div class="alert alert-danger">
        <?= e($error) ?>
    </div>

    <a href="index.php" class="btn btn-primary">
        Kembali ke Data Aset
    </a>
</div>

<?php require __DIR__ . "/../includes/footer.php"; ?>
