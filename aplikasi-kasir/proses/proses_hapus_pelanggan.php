<?php
include '../fungsi/autentikasi.php';
cekLogin();
include '../config/koneksi.php';

// Pastikan hanya petugas yang bisa hapus
if ($_SESSION['Level'] != 'petugas') {
    header('Location: ../halaman/pelanggan.php');
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Jangan hapus pelanggan default (misalnya ID = 1)
    if ($id == 1) {
        header("Location: ../halaman/pelanggan.php?status=forbidden");
        exit;
    }

    $query = "DELETE FROM pelanggan WHERE PelangganID = $id";
    if (mysqli_query($koneksi, $query)) {
        header("Location: ../halaman/pelanggan.php?status=deleted");
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
} else {
    header("Location: ../halaman/pelanggan.php");
    exit;
}
