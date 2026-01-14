<?php
include '../fungsi/autentikasi.php';
cekLogin();
include '../config/koneksi.php';

// Ambil filter dari URL (kalau ada)
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';

// Query default: tampilkan semua penjualan
$query = "SELECT p.PenjualanID, p.TanggalPenjualan, p.TotalHarga, u.Username 
          FROM penjualan p 
          JOIN user u ON p.UserID = u.UserID";

// Jika klik “Lihat Detail” transaksi bulan ini
if ($filter === 'bulan') {
    $bulan_ini = date("Y-m");
    $query .= " WHERE DATE_FORMAT(p.TanggalPenjualan, '%Y-%m') = '$bulan_ini'";
}

$query .= " ORDER BY p.TanggalPenjualan DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Penjualan</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<style>
body {
    background: #e3f2fd;
    font-family: 'Poppins', sans-serif;
}
.container {
    margin-top: 50px;
}
h2 {
    color: #0d47a1;
    margin-bottom: 20px;
    font-weight: bold;
}
.table th {
    background-color: #1565c0;
    color: white;
    text-align: center;
}
.table td {
    text-align: center;
}
</style>
</head>
<body>

<div class="container">
    <h2>Laporan Penjualan <?= ($filter === 'bulan') ? 'Bulan Ini' : ''; ?></h2>
    <a href="dashboard.php" class="btn btn-secondary mb-3">Kembali</a>
    <div class="table-responsive">
        <table class="table table-bordered table-striped shadow-sm">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal Penjualan</th>
                    <th>Total Harga</th>
                    <th>Kasir</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($result) > 0):
                    while ($row = mysqli_fetch_assoc($result)):
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= date("d-m-Y", strtotime($row['TanggalPenjualan'])); ?></td>
                    <td>Rp <?= number_format($row['TotalHarga'], 0, ',', '.'); ?></td>
                    <td><?= $row['Username']; ?></td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="4">Tidak ada transaksi bulan ini.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
