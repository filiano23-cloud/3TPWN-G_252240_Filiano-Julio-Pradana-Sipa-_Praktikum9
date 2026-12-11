<?php
    // $judulHalaman diisi oleh halaman pemanggil; session dibuka oleh auth.php.
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $judulHalaman ?> &middot; <?= NAMA_APLIKASI ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?= ($tema ?? "terang") === "gelap" ? "gelap" : "" ?>">
    <header class="navbar">
        <a class="brand" href="index.php"><?= NAMA_APLIKASI ?></a>
        <nav class="menu">
            <a href="index.php">Katalog</a>
            <a href="kategori.php">Kategori</a>
            <?php if (($_SESSION["peran"] ?? "") === "admin"): ?>
                <a href="tambah.php">Tambah Buku</a>
                <a href="aktivitas.php">Aktivitas</a>
            <?php endif; ?>
            <span class="akun">
                <?= htmlspecialchars($_SESSION["nama"]) ?>
                <span class="lencana"><?= htmlspecialchars($_SESSION["peran"] ?? "") ?></span>
                <a href="logout.php">Keluar</a>
                <form action="keluar-semua.php" method="post" class="form-keluar">
                    <input type="hidden" name="token" value="<?= tokenCsrf() ?>">
                    <button type="submit" class="tautan-kecil">Keluar semua sesi</button>
                </form>
            </span>
        </nav>
    </header>

    <div class="halaman">
