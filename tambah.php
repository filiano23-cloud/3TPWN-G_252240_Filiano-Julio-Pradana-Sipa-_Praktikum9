<?php
require __DIR__ . "/auth.php";
butuhPeran("admin");
require_once __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Tambah Buku";
$errors = [];
$kategori = ambilKategori($koneksi);
$isian = ["judul" => "", "penulis" => "", "kategori_id" => 0,
          "tahun" => "", "stok" => "", "rak" => ""];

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

    if ($errors === []) {
        $stmt = mysqli_prepare($koneksi,
            "INSERT INTO buku (judul, penulis, kategori_id, tahun, stok, rak)
             VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssiiis",
            $isian["judul"], $isian["penulis"], $isian["kategori_id"],
            $isian["tahun"], $isian["stok"], $isian["rak"]);
        mysqli_stmt_execute($stmt);
        catatLog($koneksi, "tambah", "Buku: " . $isian["judul"]);

        header("Location: index.php?status=tambah");
        exit;
    }
}

require __DIR__ . "/partials/header.php";
?>
        <main class="konten">
            <h1><?= $judulHalaman ?></h1>
            <p class="ringkas">Isi seluruh kolom, lalu simpan.</p>

            <?php if ($errors !== []): ?>
                <ul class="pesan-error">
                    <?php foreach ($errors as $g): ?>
                        <li><?= htmlspecialchars($g) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form action="tambah.php" method="post" class="form-vertikal">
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

                <button type="submit" name="simpan">Simpan</button>
            </form>
        </main>

<?php require __DIR__ . "/partials/footer.php"; ?>
