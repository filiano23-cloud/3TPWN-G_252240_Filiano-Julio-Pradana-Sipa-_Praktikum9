<?php
require __DIR__ . "/auth.php";
require_once __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

// Tugas 2: pilihan tampilan disimpan di cookie, dibaca di halaman katalog
if (isset($_GET["tema"])) {
    if (in_array($_GET["tema"], ["terang", "gelap"], true)) {
        setcookie("tampilan", $_GET["tema"], time() + 60 * 60 * 24 * 30, "/");
    }

    $tetap = [];
    foreach (["kategori", "cari", "urut"] as $k) {
        if (isset($_GET[$k]) && is_string($_GET[$k]) && $_GET[$k] !== "") {
            $tetap[$k] = $_GET[$k];
        }
    }

    header("Location: index.php" . ($tetap ? "?" . http_build_query($tetap) : ""));
    exit;
}

$tema = ($_COOKIE["tampilan"] ?? "") === "gelap" ? "gelap" : "terang";

$judulHalaman = "Katalog Buku";
$kategoriTerpilih = (int) ($_GET["kategori"] ?? 0);
$kunci = trim($_GET["cari"] ?? "");
$urut = $_GET["urut"] ?? "judul";
if (!isset(PILIHAN_URUTAN[$urut])) {
    $urut = "judul";
}
$status = $_GET["status"] ?? "";

// Teks pesan hanya diambil dari daftar putih, bukan dari URL.
$teksStatus = [
    "tambah"    => ["Buku baru berhasil disimpan.", "pesan-sukses"],
    "ubah"      => ["Perubahan berhasil disimpan.", "pesan-sukses"],
    "hapus"     => ["Buku berhasil dihapus.", "pesan-sukses"],
    "tidak-ada" => ["Buku tidak ditemukan.", "pesan-error"],
    "token"     => ["Sesi formulir tidak sah.", "pesan-error"],
];

$pesan = "";
$kelasPesan = "";

if (is_string($status) && isset($teksStatus[$status])) {
    [$pesan, $kelasPesan] = $teksStatus[$status];
}

$kategori = [];
$buku = [];
$ringkas = ["judul" => 0, "stok" => 0];

try {
    $kategori = ambilKategori($koneksi);
    $buku = ambilBuku($koneksi, $kategoriTerpilih, $kunci, $urut);
    $ringkas = ambilRingkasan($koneksi);
} catch (mysqli_sql_exception $e) {
    error_log("Katalog gagal dimuat: " . $e->getMessage());
    $pesan = "Katalog buku gagal dimuat. Coba lagi beberapa saat.";
    $kelasPesan = "pesan-error";
}

require __DIR__ . "/partials/header.php";
?>
        <main class="konten">
            <h1><?= $judulHalaman ?></h1>
            <p class="ringkas">
                Menampilkan <?= count($buku) ?> dari <?= $ringkas["judul"] ?> judul
                <?php if (isset($kategori[$kategoriTerpilih])): ?>
                    pada kategori <?= htmlspecialchars($kategori[$kategoriTerpilih]) ?>
                <?php endif; ?>
                <?php if ($kunci !== ""): ?>
                    untuk kata kunci "<?= htmlspecialchars($kunci) ?>"
                <?php endif; ?>
            </p>

            <?php if ($pesan !== ""): ?>
                <p class="<?= $kelasPesan ?>"><?= $pesan ?></p>
            <?php endif; ?>

            <form action="index.php" method="get" class="form-urut">
                <input type="hidden" name="kategori" value="<?= $kategoriTerpilih ?>">
                <input type="hidden" name="cari" value="<?= htmlspecialchars($kunci) ?>">
                <label for="urut">Urutkan</label>
                <select id="urut" name="urut">
                    <?php foreach (PILIHAN_URUTAN as $nilai => $pilihan): ?>
                        <option value="<?= $nilai ?>" <?= $urut === $nilai ? "selected" : "" ?>>
                            <?= $pilihan["label"] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Terapkan</button>
            </form>

            <?php if (count($buku) === 0): ?>
                <p class="ringkas">Tidak ada buku yang cocok.</p>
            <?php else: ?>
                <table class="tabel-data">
                    <caption>Koleksi <?= NAMA_APLIKASI ?></caption>
                    <thead>
                        <tr>
                            <th scope="col">Judul</th>
                            <th scope="col">Penulis</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Tahun</th>
                            <th scope="col">Stok</th>
                            <th scope="col">Rak</th>
                            <th scope="col">Diubah</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($buku as $b): ?>
                        <tr>
                            <td class="judul-buku"><?= htmlspecialchars($b["judul"]) ?></td>
                            <td><?= htmlspecialchars($b["penulis"]) ?></td>
                            <td><?= htmlspecialchars($b["kategori"]) ?></td>
                            <td><?= $b["tahun"] ?></td>
                            <td><?= $b["stok"] ?> &middot; <?= labelStok((int) $b["stok"]) ?></td>
                            <td><?= htmlspecialchars($b["rak"]) ?></td>
                            <td><?= $b["diubah"] ? date("d-m-Y H:i", strtotime($b["diubah"])) : "-" ?></td>
                            <td class="aksi">
                                <?php if (($_SESSION["peran"] ?? "") === "admin"): ?>
                                    <a href="ubah.php?id=<?= (int) $b["id"] ?>">Ubah</a>
                                    <form action="hapus.php" method="post" class="form-hapus">
                                        <input type="hidden" name="id" value="<?= (int) $b["id"] ?>">
                                        <input type="hidden" name="token" value="<?= tokenCsrf() ?>">
                                        <button type="submit" class="tautan-bahaya">Hapus</button>
                                    </form>
                                <?php else: ?>
                                    <span class="ringkas">&mdash;</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </main>

<?php require __DIR__ . "/partials/sidebar.php"; ?>
<?php require __DIR__ . "/partials/footer.php"; ?>
