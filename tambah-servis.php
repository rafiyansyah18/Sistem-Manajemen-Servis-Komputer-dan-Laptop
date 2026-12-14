<?php
$pageTitle = "Input Servis Baru";
require_once 'config/koneksi.php';

$qPelanggan = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC");
$qTeknisi   = mysqli_query($conn, "SELECT * FROM teknisi WHERE status = 'aktif'");
$qSparepart = mysqli_query($conn, "SELECT * FROM sparepart WHERE stok > 0");

require_once 'layout/header.php';
?>
<div class="card">
  <div class="card-header"><h2 class="card-title"><svg class="svg-icon"><use href="#ico-plus"></use></svg><span>Form Penerimaan Servis Baru</span></h2></div>
  <form action="proses/proses_servis.php" method="POST">
    <div class="card-body">
      <div class="section-divider"><svg class="svg-icon-sm"><use href="#ico-users"></use></svg><span>1. Informasi Pelanggan</span></div>
      <div class="form-row">
        <div class="form-col-4">
          <div class="form-group">
            <label class="form-label">Pilih Pelanggan Lama (Opsional)</label>
            <select name="id_pelanggan" class="form-control" onchange="autofillPelanggan(this)">
              <option value="">-- Pelanggan Baru / Ketik Manual --</option>
              <?php while ($p = mysqli_fetch_assoc($qPelanggan)): ?>
                <option value="<?= $p['id_pelanggan'] ?>" data-nama="<?= htmlspecialchars($p['nama_pelanggan']) ?>" data-hp="<?= htmlspecialchars($p['no_hp']) ?>">
                  <?= htmlspecialchars($p['nama_pelanggan']) ?> (<?= htmlspecialchars($p['no_hp']) ?>)
                </option>
              <?php endwhile; ?>
            </select>
          </div>
        </div>
        <div class="form-col-4">
          <div class="form-group"><label class="form-label">Nama Lengkap Pelanggan *</label><input type="text" id="servis-nama-pelanggan" name="nama_pelanggan" class="form-control" required></div>
        </div>
        <div class="form-col-4">
          <div class="form-group"><label class="form-label">Nomor HP / WhatsApp *</label><input type="text" id="servis-hp-pelanggan" name="no_hp" class="form-control" required></div>
        </div>
      </div>

      <div class="section-divider"><svg class="svg-icon-sm"><use href="#ico-laptop"></use></svg><span>2. Detail Perangkat &amp; Keluhan</span></div>
      <div class="form-row">
        <div class="form-col-6">
          <div class="form-group">
            <label class="form-label">Jenis Perangkat *</label>
            <select name="jenis_perangkat" class="form-control" required>
              <option value="Laptop">Laptop / Notebook</option>
              <option value="PC Desktop">PC Desktop / Rakitan</option>
              <option value="All-in-One (AIO)">All-in-One (AIO)</option>
              <option value="MacBook / iMac">MacBook / iMac</option>
            </select>
          </div>
        </div>
        <div class="form-col-6">
          <div class="form-group"><label class="form-label">Merek &amp; Tipe / Model *</label><input type="text" name="merek" class="form-control" required></div>
        </div>
      </div>
      <div class="form-group"><label class="form-label">Keluhan Kerusakan *</label><textarea name="keluhan" class="form-control" rows="3" required></textarea></div>

      <div class="section-divider"><svg class="svg-icon-sm"><use href="#ico-ticket"></use></svg><span>3. Penugasan Teknisi &amp; Biaya</span></div>
      <div class="form-row">
        <div class="form-col-4">
          <div class="form-group">
            <label class="form-label">Teknisi Penanggung Jawab</label>
            <select name="id_teknisi" class="form-control">
              <option value="">-- Pilih Teknisi --</option>
              <?php while ($t = mysqli_fetch_assoc($qTeknisi)): ?>
                <option value="<?= $t['id_teknisi'] ?>"><?= htmlspecialchars($t['nama_teknisi']) ?> - <?= htmlspecialchars($t['keahlian']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>
        </div>
        <div class="form-col-4">
          <div class="form-group">
            <label class="form-label">Gunakan Sparepart (Opsional)</label>
            <select id="servis-sparepart" name="id_sparepart" class="form-control" onchange="applySparepartPrice()">
              <option value="" data-harga="0">-- Tanpa Penggantian Part / Jasa Saja --</option>
              <?php while ($sp = mysqli_fetch_assoc($qSparepart)): ?>
                <option value="<?= $sp['id_sparepart'] ?>" data-harga="<?= $sp['harga'] ?>">
                  <?= htmlspecialchars($sp['nama_sparepart']) ?> (Stok: <?= $sp['stok'] ?> | Rp <?= number_format($sp['harga'],0,',','.') ?>)
                </option>
              <?php endwhile; ?>
            </select>
          </div>
        </div>
        <div class="form-col-4">
          <div class="form-group"><label class="form-label">Estimasi / Total Biaya (Rp) *</label><input type="number" id="servis-biaya" name="total_biaya" class="form-control" value="150000" required></div>
        </div>
      </div>

      <div class="form-row">
        <div class="form-col-4">
          <div class="form-group">
            <label class="form-label">Status Pengerjaan</label>
            <select name="status" class="form-control"><option value="Menunggu">Menunggu</option><option value="Diproses">Diproses</option><option value="Selesai">Selesai</option></select>
          </div>
        </div>
        <div class="form-col-4">
          <div class="form-group">
            <label class="form-label">Status Pembayaran</label>
            <select name="pembayaran" class="form-control"><option value="Belum Lunas">Belum Lunas</option><option value="Lunas">Lunas</option></select>
          </div>
        </div>
        <div class="form-col-4">
          <div class="form-group"><label class="form-label">Catatan / Tindakan</label><input type="text" name="tindakan" class="form-control"></div>
        </div>
      </div>
    </div>
    <div class="card-footer">
      <a href="data-servis.php" class="btn btn-light">Batal</a>
      <button type="submit" name="simpan_servis" class="btn btn-primary">Simpan Data Servis</button>
    </div>
  </form>
</div>
<?php require_once 'layout/footer.php'; ?>