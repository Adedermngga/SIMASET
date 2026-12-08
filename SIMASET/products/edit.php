
<?php
require_once __DIR__ . "/../config/database.php";
wajib_login();

// Ambil ID aset dari URL
$id = (int)($_GET["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Ambil data aset berdasarkan ID
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$aset = $result->fetch_assoc();
$stmt->close();

if (!$aset) {
    exit("Data aset tidak ditemukan.");
}

$error = "";

// Proses ketika tombol Simpan ditekan
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    cek_csrf();

    $kode_aset = trim($_POST["kode_aset"] ?? "");
    $nama_aset = trim($_POST["nama_aset"] ?? "");
    $category_id = (int)($_POST["category_id"] ?? 0);
    $jumlah = (int)($_POST["jumlah"] ?? 0);
    $kondisi = $_POST["kondisi"] ?? "";
    $lokasi = trim($_POST["lokasi"] ?? "");
    $tanggal_perolehan = $_POST["tanggal_perolehan"] ?? "";
    $keterangan = trim($_POST["keterangan"] ?? "");

    if ($kode_aset === "" || $nama_aset === "" || $category_id <= 0) {
        $error = "Kode aset, nama aset, dan kategori wajib diisi.";
    } elseif ($jumlah < 0) {
        $error = "Jumlah aset tidak boleh negatif.";
    } elseif (!in_array($kondisi, ["Baik", "Rusak Ringan", "Rusak Berat"], true)) {
        $error = "Kondisi aset tidak valid.";
    } else {
        $stmt = $conn->prepare(
            "UPDATE products
             SET kode_aset = ?, nama_aset = ?, category_id = ?,
                 jumlah = ?, kondisi = ?, lokasi = ?,
                 tanggal_perolehan = NULLIF(?, ''),
                 keterangan = ?
             WHERE id = ?"
        );

        if (!$stmt) {
            die("Kesalahan database: " . $conn->error);
        }

        $stmt->bind_param(
            "ssiissssi",
            $kode_aset,
            $nama_aset,
            $category_id,
            $jumlah,
            $kondisi,
            $lokasi,
            $tanggal_perolehan,
            $keterangan,
            $id
        );

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: index.php");
            exit;
        } else {
            $error = "Gagal memperbarui data. Pastikan kode aset tidak digunakan aset lain.";
            $stmt->close();
        }
    }

    // Pertahankan isian jika validasi gagal
    $aset["kode_aset"] = $kode_aset;
    $aset["nama_aset"] = $nama_aset;
    $aset["category_id"] = $category_id;
    $aset["jumlah"] = $jumlah;
    $aset["kondisi"] = $kondisi;
    $aset["lokasi"] = $lokasi;
    $aset["tanggal_perolehan"] = $tanggal_perolehan;
    $aset["keterangan"] = $keterangan;
}

// Ambil daftar kategori
$kategori = $conn->query("SELECT * FROM categories ORDER BY nama_kategori");

$pageTitle = "Edit Data Aset";
$active = "products";

require __DIR__ . "/../includes/header.php";
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Edit Data Aset</h4>
            <p class="text-muted mb-0">Perbarui informasi aset.</p>
        </div>
        <a href="index.php" class="btn btn-secondary">Kembali</a>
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

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Aset</label>
                        <input type="text" name="kode_aset"
                               class="form-control"
                               value="<?= e($aset["kode_aset"]) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Aset</label>
                        <input type="text" name="nama_aset"
                               class="form-control"
                               value="<?= e($aset["nama_aset"]) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Pilih Kategori</option>
                            <?php while ($kat = $kategori->fetch_assoc()): ?>
                                <option value="<?= (int)$kat["id"] ?>"
                                    <?= (int)$aset["category_id"] === (int)$kat["id"] ? "selected" : "" ?>>
                                    <?= e($kat["nama_kategori"]) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah"
                               class="form-control" min="0"
                               value="<?= e($aset["jumlah"]) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kondisi</label>
                        <select name="kondisi" class="form-select" required>
                            <?php foreach (["Baik", "Rusak Ringan", "Rusak Berat"] as $kondisi): ?>
                                <option value="<?= e($kondisi) ?>"
                                    <?= $aset["kondisi"] === $kondisi ? "selected" : "" ?>>
                                    <?= e($kondisi) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lokasi</label>
                        <input type="text" name="lokasi"
                               class="form-control"
                               value="<?= e($aset["lokasi"]) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Perolehan</label>
                        <input type="date" name="tanggal_perolehan"
                               class="form-control"
                               value="<?= e($aset["tanggal_perolehan"] === "0000-00-00" ? "" : $aset["tanggal_perolehan"]) ?>">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" class="form-control"
                                  rows="3"><?= e($aset["keterangan"]) ?></textarea>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>
                <a href="index.php" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . "/../includes/footer.php"; ?>
