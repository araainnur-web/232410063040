<?php
include '../fungsi/autentikasi.php';
cekLogin();
include '../config/koneksi.php';

// Ambil filter (bulan)
$filter = $_GET['filter'] ?? '';

if ($filter == 'bulan') {
    $bulan_ini = date("Y-m");
    $judul = "Transaksi Bulan Ini";
    $query = "SELECT p.PenjualanID, p.TanggalPenjualan, pl.NamaPelanggan, p.TotalHarga
              FROM penjualan p
              LEFT JOIN pelanggan pl ON p.PelangganID = pl.PelangganID
              WHERE DATE_FORMAT(p.TanggalPenjualan,'%Y-%m') = '$bulan_ini'
              ORDER BY p.TanggalPenjualan DESC";
    $result = mysqli_query($koneksi, $query);
} else {
    $judul = "Daftar Semua Transaksi";
    $query = "SELECT p.PenjualanID, p.TanggalPenjualan, pl.NamaPelanggan, p.TotalHarga
              FROM penjualan p
              LEFT JOIN pelanggan pl ON p.PelangganID = pl.PelangganID
              ORDER BY p.TanggalPenjualan DESC";
    $result = mysqli_query($koneksi, $query);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title><?= $judul; ?> - Aplikasi Kasir</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
body { background: #e3f2fd; font-family: 'Poppins', sans-serif; }
.container { margin-top: 50px; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
h2 { color: #1565c0; font-weight: 700; margin-bottom: 25px; }
.table th { background: #1976d2; color: #fff; }
.btn-kembali {
    background: #1565c0;
    color: #fff;
    border: none;
    padding: 8px 18px;
    border-radius: 8px;
    text-decoration: none;
}
.btn-kembali:hover {
    background: #0d47a1;
    color: #fff;
}
</style>
</head>
<body>

<div class="container">
    <h2><i class="bi bi-graph-up-arrow me-2"></i><?= $judul; ?></h2>
    <a href="dashboard.php" class="btn-kembali mb-3"><i class="bi bi-arrow-left-circle"></i> Kembali</a>
    
    <table class="table table-bordered table-hover">
        <thead class="text-center">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Pelanggan</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if (mysqli_num_rows($result) > 0) {
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td class='text-center'>{$no}</td>
                            <td>{$row['TanggalPenjualan']}</td>
                            <td>{$row['NamaPelanggan']}</td>
                            <td>Rp " . number_format($row['TotalHarga'], 0, ',', '.') . "</td>
                          </tr>";
                    $no++;
                }
            } else {
                echo "<tr><td colspan='4' class='text-center text-danger'>Tidak ada transaksi bulan ini.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
