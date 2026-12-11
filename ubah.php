<?php
require __DIR__ . "/auth.php";
butuhPeran("admin");
require_once __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Ubah Buku";
$errors = [];
$kategori = ambilKategori($koneksi);

$id = (int) ($_GET["id"] ?? $_POST["id"] ?? 0);
$buku = $id > 0 ? ambilBukuSatu($koneksi, $id) : false;

if ($buku === false) {
    header("Location: index.php?status=tidak-ada");
    exit;
}

$isian = [
    "judul" => $buku["judul"],
    "penulis" => $buku["penulis"],
    "kategori_id" => (int) $buku["kategori_id"],
    "tahun" => (int) $buku["tahun"],
    "stok" => (int) $buku["stok"],
    "rak" => $buku["rak"]
];

if (isset($_POST["simpan"])) {
    if (!tokenSah()) {
        header("Location: index.php?status=token");
        exit;
    }

    $isian = [
        "judul" => trim($_POST["judul"] ?? ""),
        "penulis" => trim($_POST["penulis"] ?? ""),
        "kategori_id" => (int) ($_POST["kategori_id"] ?? 0),
        "tahun" => (int) ($_POST["tahun"] ?? 0),
        "stok" => (int) ($_POST["stok"] ?? 0),
        "rak" => trim($_POST["rak"] ?? "")
    ];

    if ($isian["judul"] === "") {
        $errors[] = "Judul wajib diisi.";
    }
    if ($isian["penulis"] === "") {
        $errors[] = "Penulis wajib diisi.";
    }
    if (!isset($kategori[$isian["kategori_id"]])) {
        $errors[] = "Kategori belum dipilih dengan benar.";
    }
    if ($isian["tahun"] < 1900 || $isian["tahun"] > 2026) {
        $errors[] = "Tahun harus berada antara 1900 dan 2026.";
    }
    if ($isian["stok"] < 0) {
        $errors[] = "Stok tidak boleh bernilai negatif.";
    }
    if ($isian["rak"] === "" || strlen($isian["rak"]) > 10) {
        $errors[] = "Rak wajib diisi, maksimal 10 karakter.";
    }

    // Tugas 3: stok baru tidak boleh lebih kecil dari pinjaman tercatat
    if ($isian["stok"] >= 0 && $isian["stok"] < (int) $buku["dipinjam"]) {
        $errors[] = "Stok tidak boleh kurang dari jumlah dipinjam (" . (int) $buku["dipinjam"] . ").";
    }

    if ($errors === []) {
        $stmt = mysqli_prepare($koneksi,
            "UPDATE buku
             SET judul = ?, penulis = ?, kategori_id = ?, tahun = ?, stok = ?, rak = ?
             WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "ssiiisi",
            $isian["judul"], $isian["penulis"], $isian["kategori_id"],
            $isian["tahun"], $isian["stok"], $isian["rak"], $id);
        mysqli_stmt_execute($stmt);
        catatLog($koneksi, "ubah", "Buku: " . $isian["judul"]);

        header("Location: index.php?status=ubah");
        exit;
    }
}

require __DIR__ . "/partials/header.php";
?>
        <main class="konten">
            <h1><?= $judulHalaman ?></h1>
            <p class="ringkas">Ubah isian, lalu simpan. Nomor baris tidak dapat diubah.</p>

            <?php if ($errors !== []): ?>
                <ul class="pesan-error">
                    <?php foreach ($errors as $g): ?>
                        <li><?= htmlspecialchars($g) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form action="ubah.php" method="post" class="form-vertikal">
                <input type="hidden" name="id" value="<?= $id ?>">
                <input type="hidden" name="token" value="<?= tokenCsrf() ?>">

                <p><label for="judul">Judul</label>
                   <input type="text" id="judul" name="judul" maxlength="120"
                          value="<?= htmlspecialchars($isian["judul"]) ?>" required></p>

                <p><label for="penulis">Penulis</label>
                   <input type="text" id="penulis" name="penulis" maxlength="80"
                          value="<?= htmlspecialchars($isian["penulis"]) ?>" required></p>

                <p><label for="kategori_id">Kategori</label>
                   <select id="kategori_id" name="kategori_id" required>
                    <option value="">Pilih kategori</option>
                    <?php foreach ($kategori as $id => $nama): ?>
                        <option value="<?= $id ?>"
                            <?= $isian["kategori_id"] === $id ? "selected" : "" ?>>
                            <?= htmlspecialchars($nama) ?>
                        </option>
                    <?php endforeach; ?>
                   </select></p>

                <p><label for="tahun">Tahun</label>
                   <input type="number" id="tahun" name="tahun" min="1900" max="2026"
                          value="<?= htmlspecialchars((string) $isian["tahun"]) ?>" required></p>

                <p><label for="stok">Stok</label>
                   <input type="number" id="stok" name="stok" min="0"
                          value="<?= htmlspecialchars((string) $isian["stok"]) ?>" required></p>

                <p><label for="rak">Rak</label>
                   <input type="text" id="rak" name="rak" maxlength="10" placeholder="Contoh: A-01"
                          value="<?= htmlspecialchars($isian["rak"]) ?>" required></p>

                <button type="submit" name="simpan">Simpan perubahan</button>
            </form>
        </main>

<?php require __DIR__ . "/partials/footer.php"; ?>
