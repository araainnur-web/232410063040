<?php
session_start();
include '../config/koneksi.php';

// Pastikan request method POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Validasi sederhana
if ($username === '' || $password === '') {
    // Redirect kembali dengan pesan error (bisa ditangani di halaman login)
    $_SESSION['login_error'] = "Username dan password wajib diisi.";
    header("Location: ../index.php");
    exit;
}

// Gunakan prepared statement untuk menghindari SQL injection
$stmt = mysqli_prepare($koneksi, "SELECT UserID, Username, Password, Level FROM user WHERE Username = ? LIMIT 1");
if (!$stmt) {
    error_log("Prepared statement error: " . mysqli_error($koneksi));
    $_SESSION['login_error'] = "Terjadi kesalahan. Silakan coba lagi.";
    header("Location: ../index.php");
    exit;
}
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) === 1) {
    $data = mysqli_fetch_assoc($result);
    $storedHash = $data['Password'];

    $login_ok = false;

    // Jika password di DB sudah hashed (bcrypt/argon2-like), gunakan password_verify
    // Cek pola sederhana: bcrypt dimulai dengan $2y$ atau $2a$ atau $2b$; Argon2 starts with $argon2
    if (strpos($storedHash, '$2y$') === 0 || strpos($storedHash, '$2a$') === 0 || strpos($storedHash, '$2b$') === 0 || strpos($storedHash, '$argon2') === 0) {
        if (password_verify($password, $storedHash)) {
            $login_ok = true;
        }
    } else {
        // Jika password disimpan plain text (lama), bandingkan langsung
        if (hash_equals($storedHash, $password)) {
            $login_ok = true;
            // Rehash password ke bcrypt dan simpan ke DB supaya lebih aman
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $upd = mysqli_prepare($koneksi, "UPDATE user SET Password = ? WHERE UserID = ?");
            if ($upd) {
                mysqli_stmt_bind_param($upd, "si", $newHash, $data['UserID']);
                mysqli_stmt_execute($upd);
                mysqli_stmt_close($upd);
            }
        }
    }

    if ($login_ok) {
        // Keamanan session
        session_regenerate_id(true);

        $_SESSION['UserID']   = $data['UserID'];
        $_SESSION['Username'] = $data['Username'];
        $_SESSION['Level']    = $data['Level'];

        // Opsional: update last_login
        $now = date("Y-m-d H:i:s");
        $upd2 = mysqli_prepare($koneksi, "UPDATE user SET LastLogin = ? WHERE UserID = ?");
        if ($upd2) {
            mysqli_stmt_bind_param($upd2, "si", $now, $data['UserID']);
            mysqli_stmt_execute($upd2);
            mysqli_stmt_close($upd2);
        }

        // Redirect ke dashboard
        header("Location: ../halaman/dashboard.php");
        exit;
    } else {
        $_SESSION['login_error'] = "Username atau password salah.";
        header("Location: ../index.php");
        exit;
    }

} else {
    $_SESSION['login_error'] = "Username atau password salah.";
    header("Location: ../index.php");
    exit;
}

// Tutup statement
if (isset($stmt) && $stmt) mysqli_stmt_close($stmt);
?>
