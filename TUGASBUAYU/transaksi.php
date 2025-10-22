<?php
// transaksi.php
require_once 'db.php';

 $pelanggans = $conn->query("SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC");
 $produks = $conn->query("SELECT * FROM produk WHERE stok > 0 ORDER BY nama_produk ASC");
?>
<h2>Transaksi Baru</h2>
<form action="index.php?page=transaksi_proses" method="POST"> <!-- Diubah -->
    <div class="mb-3">
        <label for="id_pelanggan" class="form-label">Pilih Pelanggan</label>
        <select name="id_pelanggan" id="id_pelanggan" class="form-select" required>
            <option value="">-- Pilih Pelanggan --</option>
            <?php while($p = $pelanggans->fetch_assoc()): ?>
            <option value="<?php echo $p['id_pelanggan']; ?>"><?php echo $p['nama_pelanggan']; ?></option>
            <?php endwhile; ?>
        </select>
    </div>

    <hr>
    <h4>Pilih Produk & Jumlah</h4>
    <p>Masukkan jumlah pada produk yang ingin dibeli. Kosongkan jika tidak dibeli.</p>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok Tersedia</th>
                    <th>Jumlah Beli</th>
                </tr>
            </thead>
            <tbody>
                <?php if($produks->num_rows > 0): ?>
                    <?php while($pr = $produks->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $pr['nama_produk']; ?></td>
                        <td><?php echo number_format($pr['harga'], 0, ',', '.'); ?></td>
                        <td><?php echo $pr['stok']; ?></td>
                        <td>
                            <input type="number" name="jumlah[<?php echo $pr['id_produk']; ?>]" class="form-control" min="0" max="<?php echo $pr['stok']; ?>" value="0">
                            <input type="hidden" name="harga[<?php echo $pr['id_produk']; ?>]" value="<?php echo $pr['harga']; ?>">
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada produk dengan stok tersedia.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <button type="submit" class="btn btn-success"><i class="bi bi-cart-check"></i> Proses Transaksi</button>
    <a href="index.php?page=beranda" class="btn btn-secondary">Batal</a> <!-- Diubah -->
</form>