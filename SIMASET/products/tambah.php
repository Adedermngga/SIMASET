
<?php

require_once __DIR__ . "/../config/database.php";
wajib_login();

$error = "";

$data = [
    "kode_aset" => "",
    "nama_aset" => "",
    "category_id" => "",
    "jumlah" => "0",
    "kondisi" => "Baik",
    "lokasi" => "",
    "tanggal_perolehan" => "",
    "keterangan" => ""
];

// Proses penyimpanan data
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    cek_csrf();

    $data["kode_aset"] = trim($_POST["kode_aset"] ?? "");
    $data["nama_aset"] = trim($_POST["nama_aset"] ?? "");
    $data["category_id"] = $_POST["category_id"] ?? "";
    $data["jumlah"] = $_POST["jumlah"] ?? "0";
    $data["kondisi"] = $_POST["kondisi"] ?? "Baik";
    $data["lokasi"] = trim($_POST["lokasi"] ?? "");
    $data["tanggal_perolehan"] = $_POST["tanggal_perolehan"] ?? "";
    $data["keterangan"] = trim($_POST["keterangan"] ?? "");

    $category_id = (int)$data["category_id"];
    $jumlah = filter_var($data["jumlah"], FILTER_VALIDATE_INT);

    if (
        $data["kode_aset"] === "" ||
        $data["nama_aset"] === "" ||
        $category_id <= 0
    ) {
        $error = "Kode aset, nama aset, dan kategori wajib diisi.";

    } elseif ($jumlah === false || $jumlah < 0) {
        $error = "Jumlah aset harus berupa angka dan tidak boleh negatif.";

    } elseif (!in_array(
        $data["kondisi"],
        ["Baik", "Rusak Ringan", "Rusak Berat"],
        true
    )) {
        $error = "Kondisi aset tidak valid.";

    } else {

        $cekKategori = $conn->prepare(
            "SELECT id FROM categories WHERE id = ?"
        );
        $cekKategori->bind_param("i", $category_id);
        $cekKategori->execute();
        $kategoriAda = $cekKategori->get_result()->num_rows > 0;
        $cekKategori->close();

        if (!$kategoriAda) {
            $error = "Kategori aset tidak ditemukan.";
        } else {

            $stmt = $conn->prepare(
                "INSERT INTO products
                (kode_aset, nama_aset, category_id, jumlah, kondisi,
                 lokasi, tanggal_perolehan, keterangan)
                VALUES (?, ?, ?, ?, ?, ?, NULLIF(?, ''), ?)"
            );

            if (!$stmt) {
                die("Kesalahan database: " . $conn->error);
            }

            $stmt->bind_param(
                "ssiissss",
                $data["kode_aset"],
                $data["nama_aset"],
                $category_id,
                $jumlah,
                $data["kondisi"],
                $data["lokasi"],
                $data["tanggal_perolehan"],
                $data["keterangan"]
            );

            try {
                if ($stmt->execute()) {
                    $stmt->close();
                    header("Location: index.php");
                    exit;
                }
            } catch (mysqli_sql_exception $e) {
                if ($e->getCode() == 1062) {
                    $error = "Kode aset sudah digunakan. Silakan gunakan kode lain.";
                } else {
                    $error = "Gagal menyimpan data aset: " . $e->getMessage();
                }
            }

            $stmt->close();
        }
    }
}

// Ambil daftar kategori
$kategori = $conn->query(
    "SELECT * FROM categories ORDER BY nama_kategori"
);

if (!$kategori) {
    die("Gagal mengambil kategori: " . $conn->error);
}

$pageTitle = "Tambah Data Aset";
$active = "products";

require __DIR__ . "/../includes/header.php";
?>

<div class="container-fluid p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4>Tambah Data Aset</h4>
            <p class="text-muted mb-0">
                Masukkan informasi aset baru.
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

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kode Aset</label>
                        <input type="text" name="kode_aset"
                               class="form-control"
                               placeholder="Contoh: AST002"
                               value="<?= e($data["kode_aset"]) ?>"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Aset</label>
                        <input type="text" name="nama_aset"
                               class="form-control"
                               placeholder="Masukkan nama aset"
                               value="<?= e($data["nama_aset"]) ?>"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category_id"
                                class="form-select" required>
                            <option value="">Pilih Kategori</option>

                            <?php while ($kat = $kategori->fetch_assoc()): ?>
                                <option value="<?= (int)$kat["id"] ?>"
                                    <?= (string)$data["category_id"] === (string)$kat["id"] ? "selected" : "" ?>>
                                    <?= e($kat["nama_kategori"]) ?>
                                </option>
                            <?php endwhile; ?>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah</label>
                        <input type="number" name="jumlah"
                               class="form-control"
                               min="0"
                               value="<?= e($data["jumlah"]) ?>"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kondisi</label>
                        <select name="kondisi" class="form-select" required>
                            <?php foreach (
                                ["Baik", "Rusak Ringan", "Rusak Berat"]
                                as $kondisi
                            ): ?>
                                <option value="<?= e($kondisi) ?>"
                                    <?= $data["kondisi"] === $kondisi ? "selected" : "" ?>>
                                    <?= e($kondisi) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Lokasi</label>
                        <input type="text" name="lokasi"
                               class="form-control"
                               placeholder="Contoh: Ruang Administrasi"
                               value="<?= e($data["lokasi"]) ?>">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Perolehan</label>
                        <input type="date" name="tanggal_perolehan"
                               class="form-control"
                               value="<?= e($data["tanggal_perolehan"]) ?>">
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Masukkan keterangan aset"><?= e($data["keterangan"]) ?></textarea>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Data
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Batal
                </a>

            </form>

        </div>
    </div>
</div>

<?php require __DIR__ . "/../includes/footer.php"; ?>
