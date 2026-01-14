<?php
include '../fungsi/autentikasi.php';
cekLogin();
if ($_SESSION['Level'] != 'petugas') {
    header('Location: pelanggan.php');
    exit;
}
include '../config/koneksi.php';
include '../template/header.php';
?>

<!-- CSS Background Biru Klasik -->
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
        font-weight: bold;
    }
    .card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        padding: 20px;
    }
    label {
        color: #fff;
        font-weight: bold;
    }
</style>

<div class="container py-5">
    <h2>Tambah Pelanggan</h2>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <!-- Tambahkan enctype agar bisa upload foto -->
                <form action="../proses/proses_tambah_pelanggan.php" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="NamaPelanggan" class="form-label">Nama Pelanggan</label>
                        <input type="text" class="form-control" id="NamaPelanggan" name="NamaPelanggan" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="mb-3">
                        <label for="JenisKelamin" class="form-label">Jenis Kelamin</label>
                        <select class="form-control" id="JenisKelamin" name="JenisKelamin" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="Alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="Alamat" name="Alamat" rows="3" placeholder="Masukkan alamat" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="NomorTelepon" class="form-label">Nomor Telepon</label>
                        <input type="text" class="form-control" id="NomorTelepon" name="NomorTelepon" placeholder="08xxxxxxxxxx" required>
                    </div>

                    <div class="mb-3">
                        <label for="Foto" class="form-label">Foto (opsional)</label>
                        <input type="file" class="form-control" id="Foto" name="Foto" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="manajemen_pelanggan.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../template/footer.php'; ?>
