
<?php

require_once __DIR__ . "/config/database.php";

wajib_login();

// Menghitung total jenis aset
$query_jenis = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM products"
);

$total_jenis = mysqli_fetch_assoc($query_jenis)["total"];

// Menghitung seluruh unit aset
$query_stok = mysqli_query(
    $conn,
    "SELECT COALESCE(SUM(jumlah), 0) AS total FROM products"
);

$total_stok = mysqli_fetch_assoc($query_stok)["total"];

// Menghitung kategori aset
$query_kategori = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM categories"
);

$total_kategori = mysqli_fetch_assoc($query_kategori)["total"];

// Menghitung aset yang kondisinya tidak baik
$query_rusak = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total
     FROM products
     WHERE kondisi != 'Baik'"
);

$total_rusak = mysqli_fetch_assoc($query_rusak)["total"];

// Mengambil data aset terbaru
$query_aset = mysqli_query(
    $conn,
    "SELECT products.*, categories.nama_kategori
     FROM products
     LEFT JOIN categories
     ON products.category_id = categories.id
     ORDER BY products.id DESC
     LIMIT 5"
);

$pageTitle = "Dashboard";
$active = "dashboard";

require __DIR__ . "/includes/header.php";

?>

<div class="container-fluid p-4">

    <h4 class="mb-2">Selamat Datang di SIMASET</h4>

    <p class="text-muted">
        Sistem Informasi Manajemen Aset
    </p>

    <!-- Ringkasan Data -->
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="stat-card">
                <p>Total Jenis Aset</p>
                <h2><?= e($total_jenis) ?></h2>
                <small class="text-muted">Jenis aset terdaftar</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <p>Total Unit Aset</p>
                <h2><?= e($total_stok) ?></h2>
                <small class="text-muted">Jumlah seluruh aset</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <p>Kategori Aset</p>
                <h2><?= e($total_kategori) ?></h2>
                <small class="text-muted">Kategori tersedia</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card">
                <p>Aset Bermasalah</p>
                <h2><?= e($total_rusak) ?></h2>
                <small class="text-muted">Rusak ringan dan berat</small>
            </div>
        </div>

    </div>

    <!-- Tabel Aset Terbaru -->
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white p-3">
            <strong>Data Aset Terbaru</strong>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Aset</th>
                            <th>Nama Aset</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Kondisi</th>
                            <th>Lokasi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (mysqli_num_rows($query_aset) > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($row = mysqli_fetch_assoc($query_aset)): ?>

                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= e($row["kode_aset"]) ?></td>
                                <td><?= e($row["nama_aset"]) ?></td>
                                <td><?= e($row["nama_kategori"] ?? "-") ?></td>
                                <td><?= e($row["jumlah"]) ?></td>
                                <td><?= e($row["kondisi"]) ?></td>
                                <td><?= e($row["lokasi"]) ?></td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data aset.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <a href="products/index.php" class="btn btn-primary">
                Lihat Semua Aset
            </a>

        </div>

    </div>

</div>

<?php require __DIR__ . "/includes/footer.php"; ?>
