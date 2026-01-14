<?php
include '../fungsi/autentikasi.php';
cekLogin();
if ($_SESSION['Level'] != 'administrator') {
    header('Location: dashboard.php');
    exit;
}
include '../config/koneksi.php';

// Ambil data user dari database
$query = "SELECT UserID, Username, Level FROM user";
$result = mysqli_query($koneksi, $query);

include '../template/header.php';

// Pesan sukses/error
if (isset($_GET['pesan']) && $_GET['pesan'] == 'sukses') {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">✅ Data user berhasil disimpan!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
}
if (isset($_GET['pesan']) && $_GET['pesan'] == 'edit_sukses') {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">✏️ Data user berhasil diperbarui!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
}
if (isset($_GET['pesan']) && $_GET['pesan'] == 'hapus_sukses') {
    echo '<div class="alert alert-info alert-dismissible fade show" role="alert">🗑️ Data user berhasil dihapus!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>';
}
?>

<!-- CSS Background Biru Klasik -->
<style>
    body {
        background: linear-gradient(to right, #1e3c72, #2a5298, #6dd5ed);
        min-height: 100vh;
        margin: 0;
        font-family: 'Georgia', serif;
    }
    h2, th, td {
        color: #fff;
    }
    .table {
        background: rgba(0, 0, 0, 0.3);
        border-radius: 12px;
        overflow: hidden;
    }
    .table tbody tr:hover {
        background: rgba(255, 255, 255, 0.1);
        transition: 0.3s;
    }
    .badge {
        font-size: 0.9rem;
        padding: 6px 12px;
        border-radius: 8px;
    }
</style>

<div class="container py-4">
    <h2 class="mb-3">👥 Manajemen User</h2>
    <div class="row mb-3">
        <div class="col">
            <a href="dashboard.php" class="btn btn-secondary">⬅ Kembali</a>
        </div>
        <div class="col text-end">
            <a href="tambah_user.php" class="btn btn-primary">➕ Tambah User</a>
        </div>
    </div>

    <table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Level</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $result = mysqli_query($koneksi, "SELECT * FROM user");
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $row['UserName']; ?></td>
            <td><?php echo $row['Level']; ?></td>
            <td>
                <!-- Tombol Edit -->
                <a href="../halaman/edit_user.php?id=<?php echo $row['UserID']; ?>" 
                   class="btn btn-warning btn-sm">Edit</a>

                <!-- Tombol Hapus -->
                <form action="../proses/proses_hapus_user.php" method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?php echo $row['UserID']; ?>">
                    <button type="submit" onclick="return confirm('Yakin ingin hapus user ini?')" 
                            class="btn btn-danger btn-sm">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>


<?php include '../template/footer.php'; ?>
