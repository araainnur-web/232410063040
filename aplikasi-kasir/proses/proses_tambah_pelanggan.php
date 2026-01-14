<?php
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama      = $_POST['NamaPelanggan'];
    $jk        = $_POST['JenisKelamin'];
    $alamat    = $_POST['Alamat'];
    $telepon   = $_POST['NomorTelepon'];

    // Ambil data foto (jika diunggah)
    $foto = null;
    if (isset($_FILES['Foto']) && $_FILES['Foto']['error'] === UPLOAD_ERR_OK) {
        $foto = file_get_contents($_FILES['Foto']['tmp_name']);
    }

    $query = "INSERT INTO pelanggan (NamaPelanggan, JenisKelamin, Alamat, NomorTelepon, Foto)
              VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $query);

    mysqli_stmt_bind_param($stmt, "ssssb", $nama, $jk, $alamat, $telepon, $foto);
    mysqli_stmt_send_long_data($stmt, 4, $foto);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: ../halaman/pelanggan.php?pesan=sukses");
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>
