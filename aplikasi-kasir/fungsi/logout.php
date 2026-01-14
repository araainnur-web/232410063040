<?php
session_start();
include '../config/koneksi.php';

// Jika user masih login dan ada sesi
if (isset($_SESSION['UserID'])) {
    $userID = $_SESSION['UserID'];

    // Simpan waktu logout terakhir ke database
    $waktu_logout = date("Y-m-d H:i:s");
    $query = "UPDATE user SET LastLogout = ? WHERE UserID = ?";
    $stmt = mysqli_prepare($koneksi, $query);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "si", $waktu_logout, $userID);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

// Bersihkan semua sesi
$_SESSION = [];

// Hapus cookie sesi jika ada
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Hancurkan sesi sepenuhnya
session_destroy();

// Arahkan ke halaman login utama
header("Location: ../index.php");
exit;
?>
