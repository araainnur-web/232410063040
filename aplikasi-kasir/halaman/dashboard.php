<?php
include '../fungsi/autentikasi.php';
cekLogin();
include '../config/koneksi.php';

// === DATA DARI DATABASE ===

// Jumlah Produk
$query_produk = "SELECT COUNT(*) AS total_produk FROM produk";
$result_produk = mysqli_query($koneksi, $query_produk);
$data_produk = mysqli_fetch_assoc($result_produk);
$total_produk = $data_produk['total_produk'];

// Total Transaksi Hari Ini
$tanggal_hari_ini = date("Y-m-d");
$query_penjualan = "SELECT IFNULL(SUM(TotalHarga), 0) AS total_penjualan 
                    FROM penjualan 
                    WHERE DATE(TanggalPenjualan) = '$tanggal_hari_ini'";
$result_penjualan = mysqli_query($koneksi, $query_penjualan);
$data_penjualan = mysqli_fetch_assoc($result_penjualan);
$total_penjualan = $data_penjualan['total_penjualan'];

// Total Pelanggan
$query_pelanggan = "SELECT COUNT(*) AS total_pelanggan FROM pelanggan";
$result_pelanggan = mysqli_query($koneksi, $query_pelanggan);
$data_pelanggan = mysqli_fetch_assoc($result_pelanggan);
$total_pelanggan = $data_pelanggan['total_pelanggan'];

// Produk Hampir Habis
$query_habis = "SELECT COUNT(*) AS hampir_habis FROM produk WHERE Stok <= 5";
$result_habis = mysqli_query($koneksi, $query_habis);
$data_habis = mysqli_fetch_assoc($result_habis);
$hampir_habis = $data_habis['hampir_habis'];

// Transaksi Bulan Ini
$bulan_ini = date("Y-m");
$query_bulan = "SELECT IFNULL(SUM(TotalHarga), 0) AS total_bulan 
                FROM penjualan 
                WHERE DATE_FORMAT(TanggalPenjualan, '%Y-%m') = '$bulan_ini'";
$result_bulan = mysqli_query($koneksi, $query_bulan);
$data_bulan = mysqli_fetch_assoc($result_bulan);
$total_bulan = $data_bulan['total_bulan'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard - Aplikasi Kasir</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<style>
body {
  background: linear-gradient(135deg, #0d47a1, #1976d2, #42a5f5);
  font-family: 'Poppins', sans-serif;
  color: #fff;
}
.sidebar {
  width: 230px;
  height: 100vh;
  background: #0a2e63;
  position: fixed;
  left: 0;
  top: 0;
  box-shadow: 2px 0 8px rgba(0,0,0,0.3);
  padding: 20px;
}
.sidebar h4 {
  font-weight: 700;
  color: #ffffff;
  margin-bottom: 30px;
}
.sidebar a {
  display: block;
  padding: 10px 15px;
  color: #bbdefb;
  font-weight: 500;
  border-radius: 10px;
  text-decoration: none;
  margin-bottom: 10px;
  transition: 0.3s;
}
.sidebar a.active, .sidebar a:hover {
  background: #1976d2;
  color: #fff;
}
.sidebar .logout {
  position: absolute;
  bottom: 20px;
  width: 85%;
  background: #1565c0;
  text-align: center;
  border-radius: 10px;
}
.content {
  margin-left: 250px;
  padding: 30px;
}
.header-dashboard {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: linear-gradient(to right,#1565c0,#42a5f5);
  padding: 20px 30px;
  border-radius: 12px;
  color: #fff;
  box-shadow: 0 3px 8px rgba(0,0,0,0.3);
}
.card {
  border: none;
  border-radius: 12px;
  color: #fff;
  padding: 25px 20px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.25);
}
.bg-cyan { background: #00acc1; }
.bg-green { background: #2e7d32; }
.bg-blue { background: #1565c0; }
.bg-orange { background: #ef6c00; }
.bg-gray { background: #37474f; }
.card i {
  font-size: 35px;
  opacity: 0.8;
}
.card h5 {
  font-size: 17px;
  margin-top: 10px;
  font-weight: 600;
}
.card h3 {
  margin-top: 5px;
  font-weight: 700;
}
.card .btn-detail {
  background: rgba(255,255,255,0.2);
  border: none;
  color: #fff;
  padding: 5px 15px;
  border-radius: 8px;
  margin-top: 10px;
  text-decoration: none;
  display: inline-block;
}
.card .btn-detail:hover {
  background: rgba(255,255,255,0.4);
  color: #fff;
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <h4><i class="bi bi-cash-stack me-2"></i>Aplikasi Kasir</h4>
  <a href="dashboard.php" class="active"><i class="bi bi-house-door me-2"></i>Dashboard</a>
  <a href="penjualan.php"><i class="bi bi-cart4 me-2"></i>Penjualan</a>
  <a href="produk.php"><i class="bi bi-box-seam me-2"></i>Produk</a>
  <a href="user.php"><i class="bi bi-people me-2"></i>Manajemen User</a>
  <div class="logout mt-auto">
    <a href="../fungsi/logout.php" class="d-block py-2 text-white"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
  </div>
</div>

<!-- ISI DASHBOARD -->
<div class="content">
  <div class="header-dashboard mb-4">
    <div>
      <h4>Selamat datang, <strong><?= $_SESSION['Username']; ?></strong> 👋</h4>
      <small>Anda login sebagai <strong><?= $_SESSION['Level']; ?></strong></small>
    </div>
    <div><i class="bi bi-calendar-event"></i> <?= date("d F Y"); ?></div>
  </div>

  <div class="row g-4">
    <div class="col-md-6 col-lg-3">
      <div class="card bg-cyan text-center">
        <i class="bi bi-box"></i>
        <h5>Jumlah Produk</h5>
        <h3><?= $total_produk; ?></h3>
        <a href="produk.php" class="btn-detail">Lihat Detail</a>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="card bg-green text-center">
        <i class="bi bi-cash-stack"></i>
        <h5>Total Transaksi Hari Ini</h5>
        <h3>Rp <?= number_format($total_penjualan,0,',','.'); ?></h3>
        <a href="penjualan.php" class="btn-detail">Lihat Detail</a>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="card bg-blue text-center">
        <i class="bi bi-people"></i>
        <h5>Total Pelanggan</h5>
        <h3><?= $total_pelanggan; ?></h3>
        <a href="pelanggan.php" class="btn-detail">Lihat Detail</a>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="card bg-orange text-center">
        <i class="bi bi-exclamation-triangle"></i>
        <h5>Produk Hampir Habis</h5>
        <h3><?= $hampir_habis; ?></h3>
        <a href="produk.php?filter=habis" class="btn-detail">Lihat Detail</a>
      </div>
    </div>

    <div class="col-md-6 col-lg-3">
      <div class="card bg-gray text-center">
        <i class="bi bi-graph-up"></i>
        <h5>Transaksi Bulan Ini</h5>
        <h3>Rp <?= number_format($total_bulan,0,',','.'); ?></h3>
        <a href="laporan.php?filter=bulan" class="btn-detail">Lihat Detail</a>
      </div>
    </div>
  </div>
</div>

</body>
</html>
