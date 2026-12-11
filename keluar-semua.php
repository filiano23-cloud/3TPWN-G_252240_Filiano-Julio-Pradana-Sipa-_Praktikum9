<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/fungsi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !tokenSah()) {
    header("Location: index.php?status=token");
    exit;
}

// Semua sesi yang dibuat sebelum waktu ini dianggap tidak berlaku (lihat auth.php)
$stmt = mysqli_prepare($koneksi, "UPDATE pengguna SET keluar_semua = FROM_UNIXTIME(?) WHERE id = ?");
$sekarang = time();
mysqli_stmt_bind_param($stmt, "ii", $sekarang, $_SESSION["id"]);
mysqli_stmt_execute($stmt);

catatLog($koneksi, "keluar-semua", "Semua sesi dikeluarkan");

$_SESSION = [];
session_destroy();

header("Location: login.php");
exit;
