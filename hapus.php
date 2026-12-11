<?php
require __DIR__ . "/auth.php";
butuhPeran("admin");
require_once __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$isPost = $_SERVER["REQUEST_METHOD"] === "POST";

// Setiap kiriman POST wajib membawa token yang sah.
if ($isPost && !tokenSah()) {
    header("Location: index.php?status=token");
    exit;
}

$id = (int) ($_POST["id"] ?? $_GET["id"] ?? 0);
$buku = $id > 0 ? ambilBukuSatu($koneksi, $id) : false;

if ($buku === false) {
    header("Location: index.php?status=tidak-ada");
    exit;
}

// Hanya POST dari halaman konfirmasi yang menghapus. GET hanya membaca.
if ($isPost && isset($_POST["yakin"])) {
    $stmt = mysqli_prepare($koneksi, "DELETE FROM buku WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) === 0) {
        header("Location: index.php?status=tidak-ada");
        exit;
    }

    catatLog($koneksi, "hapus", "Buku id " . $id);

    header("Location: index.php?status=hapus");
    exit;
}

// Tugas 1: halaman konfirmasi
$judulHalaman = "Hapus Buku";
require __DIR__ . "/partials/header.php";
?>
        <main class="konten">
            <h1><?= $judulHalaman ?></h1>
            <p>Yakin ingin menghapus <strong><?= htmlspecialchars($buku["judul"]) ?></strong>
               karya <?= htmlspecialchars($buku["penulis"]) ?>?</p>

            <form action="hapus.php" method="post">
                <input type="hidden" name="id" value="<?= $id ?>">
                <input type="hidden" name="token" value="<?= tokenCsrf() ?>">
                <button type="submit" name="yakin" class="tombol-bahaya">Ya, hapus</button>
                <a href="index.php">Batal</a>
            </form>
        </main>

<?php require __DIR__ . "/partials/footer.php"; ?>
