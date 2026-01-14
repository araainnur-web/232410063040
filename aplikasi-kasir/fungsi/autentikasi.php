<?php
// ===============================
// autentikasi.php (versi aman)
// ===============================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once '../config/koneksi.php'; // pastikan koneksi siap

function cekLogin() {
    if (!isset($_SESSION['UserID']) || empty($_SESSION['UserID'])) {
        session_destroy();
        header("Location: ../index.php");
        exit();
    }
}

function cekHakAkses($level_diperlukan) {
    if (!isset($_SESSION['Level']) || $_SESSION['Level'] !== $level_diperlukan) {
        header("Location: ../halaman/dashboard.php");
        exit();
    }
}

function getUserAktif($koneksi) {
    if (isset($_SESSION['UserID'])) {
        $id = $_SESSION['UserID'];
        $query = mysqli_query($koneksi, "SELECT * FROM user WHERE UserID = '$id' LIMIT 1");
        if ($query && mysqli_num_rows($query) > 0) {
            return mysqli_fetch_assoc($query);
        }
    }
    return null;
}
?>
