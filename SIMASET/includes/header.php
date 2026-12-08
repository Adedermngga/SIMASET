
<?php

// Judul halaman
if (!isset($pageTitle)) {
    $pageTitle = "SIMASET";
}

// Menu aktif
if (!isset($active)) {
    $active = "";
}

// Menentukan lokasi folder
$prefix = (
    strpos($_SERVER["SCRIPT_NAME"], "/users/") !== false ||
    strpos($_SERVER["SCRIPT_NAME"], "/products/") !== false
) ? "../" : "";

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> - SIMASET</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- CSS SIMASET -->
    <link
        href="<?= $prefix ?>assets/css/style.css"
        rel="stylesheet"
    >

</head>

<body>

    <div class="app-shell">

        <!-- Sidebar -->
        <?php require __DIR__ . "/sidebar.php"; ?>

        <!-- Konten Utama -->
        <main class="main-content">

            <!-- Header Atas -->
            <nav class="topbar">

                <div>
                    <strong><?= e($pageTitle) ?></strong>
                </div>

                <div>
                    <span>
                        Administrator:
                        <strong><?= e($_SESSION["nama"] ?? "Admin") ?></strong>
                    </span>
                </div>

            </nav>
