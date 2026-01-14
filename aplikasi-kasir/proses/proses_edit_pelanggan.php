<?php
include '../fungsi/autentikasi.php';
cekLogin();
include '../config/koneksi.php';

// Pastikan hanya petugas yang bisa edit
if ($_SESSION['Level'] != 'petugas') {
    header('Location: ../halaman/pelanggan.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['PelangganID']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['NamaPelanggan']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['Alamat']);
    $telepon = mysqli_real_escape_string($koneksi, $_POST['NomorTelepon']);

    // Jangan edit pelanggan default (misalnya ID = 1)
    if ($id == 1) {
        header("Location: ../halaman/pelanggan.php?status=forbidden");
        exit;
    }

    $query = "UPDATE pelanggan 
              SET NamaPelanggan = '$nama', 
                  Alamat = '$alamat', 
                  NomorTelepon = '$telepon' 
              WHERE PelangganID = $id";

    if (mysqli_query($koneksi, $query)) {
        header("Location: ../halaman/pelanggan.php?status=updated");
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    header("Location: ../halaman/pelanggan.php");
    exit;
}
