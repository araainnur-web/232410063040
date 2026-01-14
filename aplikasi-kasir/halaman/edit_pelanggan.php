<?php
include '../fungsi/autentikasi.php';
cekLogin();
include '../config/koneksi.php';

// Cek hanya petugas yang bisa akses
if ($_SESSION['Level'] != 'petugas') {
    header("Location: pelanggan.php");
    exit;
}

// Ambil ID pelanggan dari URL
if (!isset($_GET['id'])) {
    header("Location: pelanggan.php");
    exit;
}
$id = intval($_GET['id']);

// Ambil data pelanggan dari database
$query = "SELECT * FROM pelanggan WHERE PelangganID = $id";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 0) {
    header("Location: pelanggan.php?status=notfound");
    exit;
}
$pelanggan = mysqli_fetch_assoc($result);

include '../template/header.php';
?>

<!-- CSS sama seperti halaman pelanggan -->
<style>
    body {
        background: linear-gradient(to right, #1e3c72, #2a5298, #6dd5ed);
        min-height: 100vh;
        margin: 0;
        font-family: 'Georgia', serif;
    }
    h2 {
        color: #fff;
        margin-bottom: 20px;
        text-align: center;
    }
    .card {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        padding: 20px;
    }
    label {
        font-weight: bold;
    }
    .btn {
        border-radius: 8px;
    }
</style>

<div class="container py-5">
    <h2>Edit Pelanggan</h2>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <form action="../proses/proses_edit_pelanggan.php" method="POST">
                    <input type="hidden" name="PelangganID" value="<?= $pelanggan['PelangganID']; ?>">

                    <div class="mb-3">
                        <label for="NamaPelanggan" class="form-label">Nama Pelanggan</label>
                        <input type="text" class="form-control" id="NamaPelanggan" name="NamaPelanggan"
                               value="<?= htmlspecialchars($pelanggan['NamaPelanggan']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="Alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="Alamat" name="Alamat" rows="3" required><?= htmlspecialchars($pelanggan['Alamat']); ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="NomorTelepon" class="form-label">Nomor Telepon</label>
                        <input type="text" class="form-control" id="NomorTelepon" name="NomorTelepon"
                               value="<?= htmlspecialchars($pelanggan['NomorTelepon']); ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary">💾 Simpan</button>
                    <a href="manajemen_pelanggan.php" class="btn btn-secondary">⬅ Kembali</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../template/footer.php'; ?>
