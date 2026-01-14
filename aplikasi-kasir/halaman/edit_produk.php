<?php
include '../fungsi/autentikasi.php';
cekLogin();
if ($_SESSION['Level'] != 'administrator') {
    header('Location: produk.php');
    exit;
}
include '../config/koneksi.php';

// Ambil data produk berdasarkan ID
$id_produk = $_GET['id'];
$query = "SELECT * FROM produk WHERE ProdukID = $id_produk";
$result = mysqli_query($koneksi, $query);
$data_produk = mysqli_fetch_assoc($result);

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
    }
</style>

<div class="container py-5">
    <h2>Edit Produk</h2>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <form action="../proses/proses_edit_produk.php" method="POST">
                    <input type="hidden" name="id" value="<?= $data_produk['ProdukID']; ?>">
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label">Nama Produk</label>
                        <input type="text" class="form-control" id="nama_produk" name="nama_produk" value="<?= $data_produk['NamaProduk']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="harga" class="form-label">Harga</label>
                        <input type="number" class="form-control" id="harga" name="harga" value="<?= $data_produk['Harga']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="stok" class="form-label">Stok</label>
                        <input type="number" class="form-control" id="stok" name="stok" value="<?= $data_produk['Stok']; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="produk.php" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../template/footer.php'; ?>
