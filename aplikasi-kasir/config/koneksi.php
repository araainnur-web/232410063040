<?php
// ===============================
// koneksi.php (versi stabil & universal)
// ===============================

// Konfigurasi database
$host     = "localhost";
$user     = "root";        // Ubah kalau pakai user lain
$password = "";            // Isi kalau MySQL kamu pakai password
$database = "db_kasirara"; // Pastikan nama DB sesuai di phpMyAdmin

// Membuat koneksi
$koneksi = mysqli_connect($host, $user, $password, $database);

// Cek koneksi
if (!$koneksi) {
    die("❌ Koneksi ke database gagal: " . mysqli_connect_error());
}

// Pastikan koneksi ini hanya dibuat sekali, walau file di-include berkali-kali
if (!function_exists('cekKoneksi')) {
    function cekKoneksi($koneksi) {
        if (!$koneksi) {
            die("Koneksi tidak tersedia.");
        }
        return true;
    }
}
?>
