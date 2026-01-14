<?php
include '../fungsi/autentikasi.php';
cekLogin();
include '../config/koneksi.php';

// Ambil kata kunci pencarian dari URL jika ada
$search_query = isset($_GET['search']) ? $_GET['search'] : '';

// Ambil data produk dengan filter pencarian
$query = "SELECT ProdukID, NamaProduk, Harga, Stok FROM produk";
if (!empty($search_query)) {
    $query .= " WHERE NamaProduk LIKE '%" . mysqli_real_escape_string($koneksi, $search_query) . "%'";
}
$result = mysqli_query($koneksi, $query);

include '../template/header.php';

// Alert pesan
if (isset($_GET['pesan']) && $_GET['pesan'] == 'sukses') {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">✅ Data produk berhasil disimpan!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
}
if (isset($_GET['pesan']) && $_GET['pesan'] == 'edit_sukses') {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">✏️ Data produk berhasil diperbarui!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
}
if (isset($_GET['pesan']) && $_GET['pesan'] == 'hapus_sukses') {
    echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">🗑️ Data produk berhasil dihapus!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
}
?>

<!-- CSS Tampilan -->
<style>
    body {
        background: linear-gradient(135deg,rgb(90, 154, 238),rgb(90, 154, 238),rgb(54, 98, 165));
        min-height: 100vh;
        margin: 0;
        font-family: 'Georgia', serif;
    }
    h2 {
        color: #fff;
        font-weight: bold;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        margin-bottom: 20px;
    }
    .card-custom {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        padding: 20px;
        backdrop-filter: blur(10px);
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }
    .table {
        border-radius: 10px;
        overflow: hidden;
    }
    .table thead {
        background: linear-gradient(90deg,rgb(110, 146, 224),rgb(110, 146, 224));
        color: #fff;
        text-align: center;
    }
    .table tbody tr:hover {
        background-color: rgba(255,255,255,0.1);
        transition: 0.3s;
    }
    .badge {
        font-size: 0.85rem;
        padding: 5px 10px;
        border-radius: 8px;
    }
    .btn {
        border-radius: 8px;
        margin: 2px;
    }
    .alert {
        border-radius: 10px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.2);
    }
</style>

<div class="container py-4">
    <h2 class="text-center">📦 Manajemen Produk</h2>
    <div class="card-custom">

        <!-- Tombol Tambah & Pencarian -->
        <div class="row mb-3">
            <div class="col-md-6">
                <?php if ($_SESSION['Level'] == 'administrator'): ?>
                    <a href="tambah_produk.php" class="btn btn-success">
                        ➕ Tambah Produk
                    </a>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <form action="" method="GET" class="d-flex">
                    <input class="form-control me-2" type="search" placeholder="🔍 Cari produk..." 
                        name="search" value="<?= htmlspecialchars($search_query); ?>">
                    <button class="btn btn-light" type="submit">Cari</button>
                </form>
            </div>
        </div>

        <!-- Tabel Produk -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <?php if ($_SESSION['Level'] == 'administrator'): ?>
                        <th>Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while($row = mysqli_fetch_assoc($result)):
                        $stok = $row['Stok'];
                        if ($stok == 0) {
                            $badge = "<span class='badge bg-danger'>Habis</span>";
                        } elseif ($stok < 10) {
                            $badge = "<span class='badge bg-warning text-dark'>Hampir Habis</span>";
                        } else {
                            $badge = "<span class='badge bg-success'>Tersedia</span>";
                        }
                    ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= $row['NamaProduk']; ?></td>
                        <td>Rp <?= number_format($row['Harga'], 0, ',', '.'); ?></td>
                        <td><?= $row['Stok']; ?> <?= $badge; ?></td>
                        <?php if ($_SESSION['Level'] == 'administrator'): ?>
                        <td>
                            <a href="edit_produk.php?id=<?= $row['ProdukID']; ?>" class="btn btn-warning btn-sm">
                                ✏️ Edit
                            </a>
                            <a href="../proses/proses_hapus_produk.php?id=<?= $row['ProdukID']; ?>" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?');">
                                🗑️ Hapus
                            </a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../template/footer.php'; ?>
