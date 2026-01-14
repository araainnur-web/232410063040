<?php
include '../fungsi/autentikasi.php';
cekLogin();
include '../config/koneksi.php';

// Cek level pengguna
$level_user = $_SESSION['Level'];

// Ambil data pelanggan dari database
$query = "SELECT * FROM pelanggan";
$result = mysqli_query($koneksi, $query);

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
    }
    .table {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 10px;
        overflow: hidden;
    }
    .table th {
        background-color: #1e3c72;
        color: #fff;
        text-align: center;
    }
    .table td {
        vertical-align: middle;
        text-align: center;
    }
    .btn {
        border-radius: 8px;
    }
    .foto-pelanggan {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #1e3c72;
    }
</style>

<h2>Manajemen Pelanggan</h2>
<div class="row mb-3">
    <div class="col">
        <a href="dashboard.php" class="btn btn-secondary">Kembali</a>
    </div>
    <?php if ($level_user == 'petugas'): ?>
    <div class="col text-end">
        <a href="tambah_pelanggan.php" class="btn btn-primary">Tambah Pelanggan</a>
    </div>
    <?php endif; ?>
</div>

<div class="table-responsive">
    <table class="table table-bordered table-striped shadow">
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>Nama Pelanggan</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
                <th>Nomor Telepon</th>
                <?php if ($level_user == 'petugas'): ?>
                <th>Aksi</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)):
                // Jangan tampilkan Pelanggan Umum di daftar
                if ($row['PelangganID'] != 1):
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td>
                    <?php if (!empty($row['Foto'])): ?>
                        <img src="data:image/jpeg;base64,<?= base64_encode($row['Foto']); ?>" alt="Foto Pelanggan" class="foto-pelanggan">
                    <?php else: ?>
                        <img src="../uploads/default.png" alt="Default" class="foto-pelanggan">
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['NamaPelanggan']); ?></td>
                <td><?= htmlspecialchars($row['JenisKelamin']); ?></td>
                <td><?= htmlspecialchars($row['Alamat']); ?></td>
                <td><?= htmlspecialchars($row['NomorTelepon']); ?></td>
                <?php if ($level_user == 'petugas'): ?>
                <td>
                    <a href="edit_pelanggan.php?id=<?= $row['PelangganID']; ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="../proses/proses_hapus_pelanggan.php?id=<?= $row['PelangganID']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?');">Hapus</a>
                </td>
                <?php endif; ?>
            </tr>
            <?php
                endif;
            endwhile;
            ?>
        </tbody>
    </table>
</div>

<?php include '../template/footer.php'; ?>
