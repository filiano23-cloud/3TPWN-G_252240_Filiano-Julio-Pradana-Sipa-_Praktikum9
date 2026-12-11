<?php
require __DIR__ . "/auth.php";
require_once __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Daftar Kategori";
$daftar = [];
$pesan = "";

try {
    $daftar = ambilJumlahPerKategori($koneksi);
} catch (mysqli_sql_exception $e) {
    error_log("Kategori gagal dimuat: " . $e->getMessage());
    $pesan = "Daftar kategori gagal dimuat. Coba lagi beberapa saat.";
}

require __DIR__ . "/partials/header.php";
?>
        <main class="konten">
            <h1><?= $judulHalaman ?></h1>

            <?php if ($pesan !== ""): ?>
                <p class="pesan-error"><?= $pesan ?></p>
            <?php else: ?>
                <table class="tabel-data">
                    <caption>Jumlah judul per kategori</caption>
                    <thead>
                        <tr>
                            <th scope="col">Kategori</th>
                            <th scope="col">Jumlah buku</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($daftar as $k): ?>
                        <tr>
                            <td><a href="index.php?kategori=<?= $k["id"] ?>"><?= htmlspecialchars($k["nama"]) ?></a></td>
                            <td><?= $k["jumlah"] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </main>

<?php require __DIR__ . "/partials/footer.php"; ?>
