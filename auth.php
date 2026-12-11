<?php
// auth.php - penjaga halaman dan pemeriksa peran
session_start();
require_once __DIR__ . "/koneksi.php";

if (!isset($_SESSION["id"])) {
    header("Location: login.php");
    exit;
}

// Tugas 3: sesi yang dibuat sebelum "Keluar semua sesi" tidak berlaku lagi
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT UNIX_TIMESTAMP(keluar_semua) AS batas FROM pengguna WHERE id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $_SESSION["id"]);
mysqli_stmt_execute($stmt);
$akun = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($akun === null
    || ($akun["batas"] !== null && (int) $akun["batas"] >= (int) ($_SESSION["masuk"] ?? 0))) {
    $_SESSION = [];
    session_destroy();
    header("Location: login.php");
    exit;
}

function butuhPeran(string $peran): void
{
    if (($_SESSION["peran"] ?? "") !== $peran) {
        http_response_code(403);
        exit("Halaman ini hanya untuk " . htmlspecialchars($peran) . ".");
    }
}
