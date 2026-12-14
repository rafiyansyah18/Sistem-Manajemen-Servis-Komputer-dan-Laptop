<?php
$pageTitle = "Data Teknisi Workshop";
require_once 'config/koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM teknisi ORDER BY id_teknisi DESC");
require_once 'layout/header.php';
?>
<div class="grid grid-12">
  <div class="card col-span-4">
    <div class="card-header"><h2 class="card-title"><svg class="svg-icon"><use href="#ico-tech"></use></svg><span>Tambah Teknisi</span></h2></div>
    <form action="proses/proses_teknisi.php" method="POST">
      <div class="card-body">
        <div class="form-group"><label class="form-label">Nama Teknisi *</label><input type="text" name="nama_teknisi" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Keahlian *</label><input type="text" name="keahlian" class="form-control" required></div>
        <div class="form-group"><label class="form-label">No. HP *</label><input type="text" name="no_hp" class="form-control"></div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select name="status" class="form-control"><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select>
        </div>
      </div>
      <div class="card-footer"><button type="submit" name="simpan" class="btn btn-primary btn-block">Simpan Teknisi</button></div>
    </form>
  </div>

  <div class="col-span-8">
    <div class="grid grid-12">
      <?php while ($t = mysqli_fetch_assoc($result)): ?>
      <div class="col-span-6">
        <div class="tech-card">
          <div class="tech-card-head">
            <div class="user-avatar"><?= strtoupper(substr($t['nama_teknisi'], 0, 2)) ?></div>
            <div>
              <div class="font-bold"><?= htmlspecialchars($t['nama_teknisi']) ?></div>
              <div class="small" style="color:#d1d5db;"><?= htmlspecialchars($t['keahlian']) ?></div>
            </div>
          </div>
          <div class="tech-meta-row"><span class="text-muted">Kontak HP</span><strong><?= htmlspecialchars($t['no_hp'] ?? '-') ?></strong></div>
          <div class="tech-meta-row">
            <span class="status-pill <?= $t['status'] === 'aktif' ? 'st-selesai' : 'st-menunggu' ?>"><?= ucfirst($t['status']) ?></span>
            <a href="proses/proses_teknisi.php?hapus=<?= $t['id_teknisi'] ?>" onclick="return confirm('Hapus teknisi?')" class="btn btn-xs btn-danger-soft">Hapus</a>
          </div>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</div>
<?php require_once 'layout/footer.php'; ?>