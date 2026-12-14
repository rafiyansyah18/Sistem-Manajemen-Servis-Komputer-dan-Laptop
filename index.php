<?php
$pageTitle = "Dashboard";
require_once 'config/koneksi.php';

$qAntrian = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM servis WHERE status = 'Menunggu'"))['total'];
$qProses  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM servis WHERE status = 'Diproses'"))['total'];
$qSelesai = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM servis WHERE status = 'Selesai'"))['total'];
$qOmzet   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(jumlah_bayar), 0) AS total FROM pembayaran"))['total'];

$qTerbaru = mysqli_query($conn, "SELECT s.*, p.nama_pelanggan, t.nama_teknisi 
    FROM servis s 
    JOIN pelanggan p ON s.id_pelanggan = p.id_pelanggan 
    LEFT JOIN teknisi t ON s.id_teknisi = t.id_teknisi 
    ORDER BY s.id_servis DESC LIMIT 5");

require_once 'layout/header.php';
?>
<div class="grid grid-4 mb-16">
  <div class="stat-card tone-soft">
    <div class="stat-card-body">
      <div><h3 class="stat-value"><?= $qAntrian ?></h3><p class="stat-label">Antrian Masuk</p></div>
      <div class="stat-icon-box"><svg class="svg-icon-lg"><use href="#ico-inbox"></use></svg></div>
    </div>
    <a class="stat-card-footer" href="data-servis.php?status=Menunggu"><span>Lihat Antrian</span></a>
  </div>
  <div class="stat-card">
    <div class="stat-card-body">
      <div><h3 class="stat-value"><?= $qProses ?></h3><p class="stat-label">Sedang Diproses</p></div>
      <div class="stat-icon-box"><svg class="svg-icon-lg"><use href="#ico-gear"></use></svg></div>
    </div>
    <a class="stat-card-footer" href="data-servis.php?status=Diproses"><span>Pantau Pengerjaan</span></a>
  </div>
  <div class="stat-card tone-soft">
    <div class="stat-card-body">
      <div><h3 class="stat-value"><?= $qSelesai ?></h3><p class="stat-label">Selesai / Siap Ambil</p></div>
      <div class="stat-icon-box"><svg class="svg-icon-lg"><use href="#ico-check"></use></svg></div>
    </div>
    <a class="stat-card-footer" href="data-servis.php?status=Selesai"><span>Lihat Selesai</span></a>
  </div>
  <div class="stat-card tone-dark">
    <div class="stat-card-body">
      <div><h3 class="stat-value money">Rp <?= number_format($qOmzet, 0, ',', '.') ?></h3><p class="stat-label">Total Pendapatan (Lunas)</p></div>
      <div class="stat-icon-box"><svg class="svg-icon-lg"><use href="#ico-wallet"></use></svg></div>
    </div>
    <a class="stat-card-footer" href="laporan-invoice.php"><span>Laporan Keuangan</span></a>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2 class="card-title"><svg class="svg-icon"><use href="#ico-ticket"></use></svg><span>Tiket Servis Terbaru</span></h2>
    <a href="tambah-servis.php" class="btn btn-sm btn-primary"><svg class="svg-icon-sm"><use href="#ico-plus"></use></svg><span>Servis Baru</span></a>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table>
        <thead><tr><th>Nomor Servis</th><th>Pelanggan</th><th>Perangkat</th><th>Keluhan</th><th>Teknisi</th><th>Status</th><th>Biaya Jasa</th></tr></thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($qTerbaru)): ?>
          <tr>
            <td><strong><?= htmlspecialchars($row['nomor_servis']) ?></strong></td>
            <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
            <td><span class="badge-chip outline"><?= htmlspecialchars($row['jenis_perangkat']) ?></span> <strong><?= htmlspecialchars($row['merek']) ?></strong></td>
            <td class="small"><?= htmlspecialchars($row['keluhan']) ?></td>
            <td class="small"><?= htmlspecialchars($row['nama_teknisi'] ?? 'Belum Ditugaskan') ?></td>
            <td><span class="status-pill st-menunggu"><?= htmlspecialchars($row['status']) ?></span></td>
            <td class="font-bold">Rp <?= number_format($row['biaya_jasa'], 0, ',', '.') ?></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once 'layout/footer.php'; ?>