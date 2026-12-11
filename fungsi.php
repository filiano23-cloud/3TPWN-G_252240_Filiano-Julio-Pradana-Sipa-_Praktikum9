<?php
const NAMA_APLIKASI = "Perpus Mini";

// Tugas 2: pilihan urutan. ORDER BY hanya diambil dari daftar ini.
const PILIHAN_URUTAN = [
    "judul" => ["label" => "Judul", "sql" => "b.judul"],
    "tahun" => ["label" => "Tahun terbaru", "sql" => "b.tahun DESC, b.judul"],
    "stok"  => ["label" => "Stok tersedikit", "sql" => "b.stok ASC, b.judul"],
];

function labelStok(int $stok): string
{
    if ($stok === 0) {
        return "Habis";
    }

    if ($stok <= 2) {
        return "Menipis";
    }

    return "Tersedia";
}

function tanggalServer(): string
{
    date_default_timezone_set("Asia/Makassar");

    return date("d-m-Y");
}

function ambilKategori(mysqli $koneksi): array
{
    $hasil = mysqli_query($koneksi, "SELECT id, nama FROM kategori ORDER BY nama");

    $daftar = [];
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[$baris["id"]] = $baris["nama"];
    }

    return $daftar;
}

function ambilBuku(mysqli $koneksi, int $kategoriId = 0, string $kunci = "", string $urut = "judul"): array
{
    $pola = "%" . $kunci . "%";
    $urutan = PILIHAN_URUTAN[$urut]["sql"] ?? PILIHAN_URUTAN["judul"]["sql"];

    $sql = "SELECT b.id, b.judul, b.penulis, b.tahun, b.stok, b.rak, b.diubah, b.dipinjam, k.nama AS kategori
            FROM buku b
            JOIN kategori k ON k.id = b.kategori_id
            WHERE (? = 0 OR b.kategori_id = ?)
              AND (b.judul LIKE ? OR b.penulis LIKE ?)
            ORDER BY " . $urutan;

    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "iiss", $kategoriId, $kategoriId, $pola, $pola);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);

    $daftar = [];
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[] = $baris;
    }

    return $daftar;
}

function ambilRingkasan(mysqli $koneksi): array
{
    $hasil = mysqli_query(
        $koneksi,
        "SELECT COUNT(*) AS judul, COALESCE(SUM(stok), 0) AS stok FROM buku"
    );

    return mysqli_fetch_assoc($hasil);
}

// Tugas 3: LEFT JOIN agar kategori tanpa buku tetap tampil dengan jumlah 0
function ambilJumlahPerKategori(mysqli $koneksi): array
{
    $hasil = mysqli_query(
        $koneksi,
        "SELECT k.id, k.nama, COUNT(b.id) AS jumlah
         FROM kategori k
         LEFT JOIN buku b ON b.kategori_id = k.id
         GROUP BY k.id, k.nama
         ORDER BY k.nama"
    );

    $daftar = [];
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[] = $baris;
    }

    return $daftar;
}

// Praktikum 8: token CSRF dan pengambilan satu baris
function tokenCsrf(): string
{
    if (empty($_SESSION["token"])) {
        $_SESSION["token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["token"];
}

function tokenSah(): bool
{
    $kirim = $_POST["token"] ?? "";

    if (!isset($_SESSION["token"]) || $kirim === "") {
        return false;
    }

    return hash_equals($_SESSION["token"], $kirim);
}

function ambilBukuSatu(mysqli $koneksi, int $id): array|false
{
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT id, judul, penulis, kategori_id, tahun, stok, rak, dipinjam
         FROM buku WHERE id = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    // fetch_assoc memberi null bila baris tidak ada
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?? false;
}

// Praktikum 9: log aktivitas
function catatLog(mysqli $koneksi, string $aksi, string $keterangan, bool $anonim = false): void
{
    $id = $anonim ? null : (int) ($_SESSION["id"] ?? 0);
    $keterangan = mb_substr($keterangan, 0, 120);

    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO log_aktivitas (pengguna_id, aksi, keterangan)
         VALUES (?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "iss", $id, $aksi, $keterangan);
    mysqli_stmt_execute($stmt);
}

function ambilLog(mysqli $koneksi, int $batas = 20): array
{
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT l.aksi, l.keterangan, l.waktu, p.nama
         FROM log_aktivitas l
         LEFT JOIN pengguna p ON p.id = l.pengguna_id
         ORDER BY l.id DESC
         LIMIT ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $batas);
    mysqli_stmt_execute($stmt);

    $daftar = [];
    $hasil = mysqli_stmt_get_result($stmt);
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[] = $baris;
    }

    return $daftar;
}
