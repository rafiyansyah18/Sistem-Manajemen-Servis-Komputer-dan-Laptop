<?php
$pageTitle = "Stok Sparepart & Gudang";
require_once 'config/koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM sparepart ORDER BY id_sparepart DESC");
require_once 'layout/header.php';
?>
<div class="grid grid-12">
  <div class="card col-span-4">
    <div class="card-header"><h2 class="card-title"><svg class="svg-icon"><use href="#ico-chip"></use></svg><span>Tambah Sparepart</span></h2></div>
    <form action="proses/proses_sparepart.php" method="POST">
      <div class="card-body">
        <div class="form-group"><label class="form-label">Nama Sparepart *</label><input type="text" name="nama_sparepart" class="form-control" required></div>
        <div class="form-group">
          <label class="form-label">Kategori</label>
          <select name="kategori" class="form-control">
            <option value="Storage (SSD/HDD)">Storage (SSD/HDD)</option>
            <option value="Memory (RAM)">Memory (RAM)</option>
            <option value="Baterai & Charger">Baterai &amp; Charger</option>
            <option value="Layar LCD / LED">Layar LCD / LED</option>
            <option value="Keyboard & Touchpad">Keyboard &amp; Touchpad</option>
            <option value="Cooling & Thermal">Cooling &amp; Thermal</option>
          </select>
        </div>
        <div class="form-group"><label class="form-label">Harga Jual (Rp) *</label><input type="number" name="harga" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Jumlah Stok *</label><input type="number" name="stok" class="form-control" value="5" required></div>
      </div>
      <div class="card-footer"><button type="submit" name="simpan" class="btn btn-primary btn-block">Simpan Sparepart</button></div>
    </form>
  </div>

  <div class="card col-span-8">
    <div class="card-header"><h2 class="card-title">Inventaris Suku Cadang</h2></div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table>
          <thead><tr><th>Nama Part</th><th>Kategori</th><th>Harga</th><th class="text-center">Stok</th><th class="text-center">Aksi</th></tr></thead>
          <tbody>
            <?php while ($p = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td><strong><?= htmlspecialchars($p['nama_sparepart']) ?></strong></td>
              <td class="small"><?= htmlspecialchars($p['kategori']) ?></td>
              <td class="font-bold">Rp <?= number_format($p['harga'], 0, ',', '.') ?></td>
              <td class="text-center"><span class="status-pill <?= $p['stok'] <= 2 ? 'st-sparepart' : 'st-selesai' ?>"><?= $p['stok'] ?> Unit</span></td>
              <td class="text-center"><a href="proses/proses_sparepart.php?hapus=<?= $p['id_sparepart'] ?>" onclick="return confirm('Hapus?')" class="btn btn-xs btn-danger-soft">Hapus</a></td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once 'layout/footer.php'; ?>