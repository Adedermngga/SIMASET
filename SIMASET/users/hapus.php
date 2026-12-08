
<?php
require_once "../config/database.php";

wajib_login();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

cek_csrf();

$id = (int) ($_POST["id"] ?? 0);

if ($id <= 0) {
    exit("ID pengguna tidak valid.");
}

// Mencegah akun yang sedang digunakan dihapus
if ($id === (int) $_SESSION["user_id"]) {
    exit("Akun yang sedang digunakan tidak dapat dihapus.");
}

// Menghapus pengguna
$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    header("Location: index.php?pesan=hapus_berhasil");
    exit;
}

header("Location: index.php?pesan=hapus_gagal");
exit;
