<?php
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['id'])) {
        $id_user = intval($_POST['id']);

        $query = "DELETE FROM user WHERE UserID = ?";
        $stmt = mysqli_prepare($koneksi, $query);
        mysqli_stmt_bind_param($stmt, "i", $id_user);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header('Location: ../halaman/user.php?pesan=hapus_sukses');
            exit();
        } else {
            echo "Error: " . mysqli_error($koneksi);
        }
    } else {
        header('Location: ../halaman/user.php?pesan=hapus_gagal');
        exit();
    }
} else {
    header('Location: ../halaman/user.php');
    exit();
}
