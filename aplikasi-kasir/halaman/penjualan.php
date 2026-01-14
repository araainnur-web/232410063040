<?php
// =============================
// Penjualan Page (Updated Version)
// =============================
session_start();
include '../fungsi/autentikasi.php';
cekLogin();
include '../config/koneksi.php';

// --- AMBIL DATA PRODUK UNTUK DROPDOWN ---
$query_produk = "SELECT ProdukID, NamaProduk, Harga, Stok FROM produk WHERE Stok > 0";
$result_produk = mysqli_query($koneksi, $query_produk);
if (!$result_produk) {
    die("Gagal mengambil data produk: " . mysqli_error($koneksi));
}

// --- AMBIL DATA PELANGGAN UNTUK DROPDOWN ---
$query_pelanggan = "SELECT PelangganID, NamaPelanggan FROM pelanggan WHERE PelangganID != 1";
$result_pelanggan = mysqli_query($koneksi, $query_pelanggan);
if (!$result_pelanggan) {
    die("Gagal mengambil data pelanggan: " . mysqli_error($koneksi));
}

include '../template/header.php';
?>

<style>
    body {
        background: linear-gradient(135deg, rgb(90, 154, 238), rgb(50, 125, 230));
        color: white;
        font-family: 'Georgia', serif;
    }

    .card, .table, .form-control {
        background-color: #ffffff;
        color: #000;
        border-radius: 10px;
    }

    h2, h4 {
        color: #fff;
        font-weight: bold;
    }

    .subtitle {
        font-size: 0.95rem;
        opacity: 0.9;
        margin-bottom: 20px;
    }

    label {
        font-weight: bold;
        color: #fff;
    }

    .table thead {
        background-color: rgb(45, 107, 199);
        color: #fff;
    }

    #total-harga-display {
        font-size: 1.5rem;
        color: #28a745;
        font-weight: bold;
    }

    .btn-primary {
        background-color: #28a745;
        border: none;
    }

    .btn-danger {
        border-radius: 6px;
    }

    .keranjang-anim {
        animation: fadeIn 0.5s ease-in-out;
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(5px);}
        to {opacity: 1; transform: translateY(0);}
    }
</style>

<div class="container py-4">
    <h2>Transaksi Penjualan</h2>
    <p class="subtitle">Silakan pilih pelanggan dan produk yang ingin ditambahkan ke keranjang, lalu simpan transaksi.</p>

    <form action="../proses/proses_penjualan.php" method="POST">
        <div class="form-group mb-3">
            <label for="pelanggan_id">Pelanggan</label>
            <select name="pelanggan_id" class="form-control" required>
                <option value="" selected>-- Pilih Pelanggan --</option>
                <?php while ($row_pelanggan = mysqli_fetch_assoc($result_pelanggan)) : ?>
                    <option value="<?= htmlspecialchars($row_pelanggan['PelangganID']); ?>">
                        <?= htmlspecialchars($row_pelanggan['NamaPelanggan']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <hr>
        <h4>Pilih Barang</h4>
        <div class="row mb-3">
            <div class="col-md-5">
                <label for="produk_input">Produk</label>
                <select id="produk_input" class="form-control">
                    <option value="">-- Pilih Produk --</option>
                    <?php mysqli_data_seek($result_produk, 0); ?>
                    <?php while ($row_produk = mysqli_fetch_assoc($result_produk)) : ?>
                        <option 
                            value="<?= htmlspecialchars($row_produk['ProdukID']); ?>"
                            data-harga="<?= htmlspecialchars($row_produk['Harga']); ?>"
                            data-nama="<?= htmlspecialchars($row_produk['NamaProduk']); ?>"
                            data-stok="<?= htmlspecialchars($row_produk['Stok']); ?>">
                            <?= htmlspecialchars($row_produk['NamaProduk']); ?> (Stok: <?= $row_produk['Stok']; ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="jumlah_input">Jumlah</label>
                <input type="number" id="jumlah_input" class="form-control" min="1" value="1">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="button" class="btn btn-primary btn-block" id="tambah-keranjang">
                    Tambah ke Keranjang
                </button>
            </div>
        </div>

        <hr>
        <h4>Keranjang Belanja</h4>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="keranjang-body"></tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Total Harga</strong></td>
                        <td colspan="2"><strong id="total-harga-display">Rp 0</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div id="keranjang-inputs"></div>

        <input type="hidden" name="total_harga" id="total_harga">
        <button type="submit" class="btn btn-success btn-block mt-3" id="simpan-transaksi" disabled>
            Simpan Transaksi
        </button>
    </form>
</div>

<?php include '../template/footer.php'; ?>

<script>
$(document).ready(function() {
    let keranjang = {};

    function hitungTotal() {
        let total = 0;
        for (const id in keranjang) {
            total += keranjang[id].subtotal;
        }
        $('#total-harga-display').text('Rp ' + total.toLocaleString('id-ID'));
        $('#total_harga').val(total);

        if (Object.keys(keranjang).length > 0) {
            $('#simpan-transaksi').removeAttr('disabled');
        } else {
            $('#simpan-transaksi').attr('disabled', 'disabled');
        }
    }

    function renderKeranjang() {
        $('#keranjang-body').empty();
        $('#keranjang-inputs').empty();

        for (const id in keranjang) {
            const item = keranjang[id];
            const row = `
                <tr class="keranjang-anim">
                    <td>${item.nama}</td>
                    <td>Rp ${item.harga.toLocaleString('id-ID')}</td>
                    <td>
                        <input type="number" class="form-control jumlah-keranjang" 
                               data-id="${item.id}" value="${item.jumlah}" min="1" max="${item.stok}">
                    </td>
                    <td>Rp ${item.subtotal.toLocaleString('id-ID')}</td>
                    <td>
                        <button type="button" class="btn btn-danger btn-sm hapus-keranjang" data-id="${item.id}">
                            Hapus
                        </button>
                    </td>
                </tr>`;
            $('#keranjang-body').append(row);

            // input tersembunyi untuk dikirim ke PHP
            $('#keranjang-inputs').append(`
                <input type="hidden" name="produk_id[]" value="${item.id}">
                <input type="hidden" name="jumlah[]" value="${item.jumlah}">
            `);
        }
        hitungTotal();
    }

    $('#tambah-keranjang').click(function() {
        const produk = $('#produk_input');
        const jumlah = parseInt($('#jumlah_input').val());
        const produkID = produk.val();

        if (!produkID) {
            alert('Silakan pilih produk terlebih dahulu.');
            return;
        }

        const harga = parseFloat(produk.find(':selected').data('harga'));
        const nama = produk.find(':selected').data('nama');
        const stok = parseInt(produk.find(':selected').data('stok'));

        if (jumlah <= 0 || jumlah > stok) {
            alert('Jumlah tidak valid atau melebihi stok.');
            return;
        }

        if (keranjang[produkID]) {
            const totalJumlah = keranjang[produkID].jumlah + jumlah;
            if (totalJumlah > stok) {
                alert('Jumlah melebihi stok yang tersedia.');
                return;
            }
            keranjang[produkID].jumlah = totalJumlah;
            keranjang[produkID].subtotal = totalJumlah * harga;
        } else {
            keranjang[produkID] = {
                id: produkID,
                nama: nama,
                harga: harga,
                jumlah: jumlah,
                stok: stok,
                subtotal: harga * jumlah
            };
        }
        renderKeranjang();
    });

    $(document).on('click', '.hapus-keranjang', function() {
        const id = $(this).data('id');
        delete keranjang[id];
        renderKeranjang();
    });

    $(document).on('change', '.jumlah-keranjang', function() {
        const id = $(this).data('id');
        const baru = parseInt($(this).val());
        const stok = keranjang[id].stok;

        if (baru <= 0 || baru > stok) {
            alert('Jumlah tidak valid atau melebihi stok.');
            $(this).val(keranjang[id].jumlah);
            return;
        }

        keranjang[id].jumlah = baru;
        keranjang[id].subtotal = baru * keranjang[id].harga;
        renderKeranjang();
    });
});
</script>
