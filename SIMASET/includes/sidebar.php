
<?php

$prefix = (
    strpos($_SERVER["SCRIPT_NAME"], "/users/") !== false ||
    strpos($_SERVER["SCRIPT_NAME"], "/products/") !== false
) ? "../" : "";

?>

<aside class="sidebar">

    <div class="brand">
        SIMASET
    </div>

    <p>MENU UTAMA</p>

    <nav>

        <a
            href="<?= $prefix ?>index.php"
            class="side-link <?= $active === 'dashboard' ? 'active' : '' ?>"
        >
            <span>▦</span> Dashboard
        </a>

        <a
            href="<?= $prefix ?>products/index.php"
            class="side-link <?= $active === 'products' ? 'active' : '' ?>"
        >
            <span>▣</span> Data Aset
        </a>

        <a
            href="<?= $prefix ?>users/index.php"
            class="side-link <?= $active === 'users' ? 'active' : '' ?>"
        >
            <span>♙</span> Data Pengguna
        </a>

        <a
            href="<?= $prefix ?>logout.php"
            class="side-link"
            onclick="return confirm('Apakah Anda yakin ingin logout?')"
        >
            <span>⇥</span> Logout
        </a>

    </nav>

    <div style="margin-top:auto; padding:15px 10px; color:#9cacc4; font-size:12px;">
        Sistem Informasi Manajemen Aset
        <br>
        © 2026 SIMASET
    </div>

</aside>
