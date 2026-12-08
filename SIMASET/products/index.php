
<?php

require_once __DIR__ . "/../config/database.php";

wajib_login();

// Mengambil kata pencarian
$cari = trim($_GET["cari"] ?? "");

// Mengambil data aset
if ($cari !== "") {

    $sql = "SELECT
                products.*,
                categories.nama_kategori
            FROM products
            LEFT JOIN categories
                ON products.category_id = categories.id
            WHERE products.kode_aset LIKE ?
               OR products.nama_aset LIKE ?
               OR categories.nama_kategori LIKE ?
            ORDER BY products.id DESC";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Kesalahan database: " . $conn->error);
    }

    $kata = "%" . $cari . "%";

    $stmt->bind_param("sss", $kata, $kata, $kata);
    $stmt->execute();

    $data_aset = $stmt->get_result();

} else {

    $sql = "SELECT
                products.*,
                categories.nama_kategori
            FROM products
            LEFT JOIN categories
                ON products.category_id = categories.id
            ORDER BY products.id DESC";

    $data_aset = $conn->query($sql);

    if (!$data_aset) {
        die("Gagal mengambil data aset: " . $conn->error);
    }
}

$pageTitle = "Data Aset";
$active = "products";

require __DIR__ . "/../includes/header.php";

?>

<div class="container-fluid p-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

        <div>
            <h4 class="mb-1">Data Aset</h4>

            <p class="text-muted mb-0">
                Kelola seluruh data aset yang dimiliki.
            </p>
        </div>

        <a href="tambah.php" class="btn btn-primary">
            + Tambah Aset
        </a>

    </div>

    <!-- Pencarian -->
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form method="GET" action="">

                <div class="row g-2">

                    <div class="col-md-10">

                        <input
                            type="text"
                            name="cari"
                            class="form-control"
                            placeholder="Cari kode aset, nama aset, atau kategori..."
                            value="<?= e($cari) ?>"
                        >

                    </div>

                    <div class="col-md-2">

                        <button type="submit" class="btn btn-primary w-100">
                            Cari
                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <!-- Tabel Data Aset -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white">

            <strong>Daftar Seluruh Aset</strong>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Aset</th>
                            <th>Nama Aset</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Kondisi</th>
                            <th>Lokasi</th>
                            <th>Tanggal Perolehan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($data_aset->num_rows > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($row = $data_aset->fetch_assoc()): ?>

                            <tr>

                                <td><?= $no++ ?></td>

                                <td><?= e($row["kode_aset"]) ?></td>

                                <td><?= e($row["nama_aset"]) ?></td>

                                <td>
                                    <?= e($row["nama_kategori"] ?? "-") ?>
                                </td>

                                <td><?= e($row["jumlah"]) ?></td>

                                <td>

                                    <?php if ($row["kondisi"] === "Baik"): ?>

                                        <span class="badge bg-success">
                                            Baik
                                        </span>

                                    <?php elseif ($row["kondisi"] === "Rusak Ringan"): ?>

                                        <span class="badge bg-warning text-dark">
                                            Rusak Ringan
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-danger">
                                            Rusak Berat
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td><?= e($row["lokasi"] ?? "-") ?></td>

                                <td><?= e($row["tanggal_perolehan"] ?? "-") ?></td>

                                <td>

                                    <div class="d-flex gap-1">

                                        <a
                                            href="edit.php?id=<?= (int)$row["id"] ?>"
                                            class="btn btn-sm btn-warning"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="hapus.php"
                                            method="POST"
                                            class="form-hapus"
                                        >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= e(csrf_token()) ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="id"
                                                value="<?= (int)$row["id"] ?>"
                                            >

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-danger"
                                            >
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9" class="text-center py-4">
                                Belum ada data aset.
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
