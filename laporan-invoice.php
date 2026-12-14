<?php
$pageTitle = "Laporan & Invoice";
require_once 'config/koneksi.php';

$sql = "SELECT s.*, p.nama_pelanggan, p.no_hp, sp.nama_sparepart, ds.harga_satuan AS harga_part,
        (s.biaya_jasa + IFNULL(ds.jumlah * ds.harga_satuan, 0)) AS total_biaya,
        IF(pb.id_pembayaran IS NOT NULL, 'Lunas', 'Belum Lunas') AS status_bayar
        FROM servis s
        JOIN pelanggan p ON s.id_pelanggan = p.id_pelanggan
        LEFT JOIN detail_servis ds ON s.id_servis = ds.id_servis
        LEFT JOIN sparepart sp ON ds.id_sparepart = sp.id_sparepart
        LEFT JOIN pembayaran pb ON s.id_servis = pb.id_servis
        ORDER BY s.id_servis DESC";
$result = mysqli_query($conn, $sql);

$semuaServis = [];
$totalLunas = 0;
$totalBelum = 0;
while ($r = mysqli_fetch_assoc($result)) {
    $semuaServis[] = $r;
    if ($r['status_bayar'] === 'Lunas') $totalLunas += $r['total_biaya'];
    else $totalBelum += $r['total_biaya'];
}

$cetakItem = null;
if (!empty($_GET['cetak'])) {
    foreach ($semuaServis as $item) {
        if ($item['id_servis'] == $_GET['cetak']) { $cetakItem = $item; break; }
    }
}

require_once 'layout/header.php';
?>
<div class="grid grid-3 mb-16 no-print">
  <div class="info-box featured">
    <div class="info-box-icon"><svg class="svg-icon-lg"><use href="#ico-check"></use></svg></div>
    <div><div class="small" style="color:#d1d5db;">Total Pendapatan Lunas</div><div class="font-bold" style="font-size:17px;">Rp <?= number_format($totalLunas,0,',','.') ?></div></div>
  </div>
  <div class="info-box">
    <div class="info-box-icon"><svg class="svg-icon-lg"><use href="#ico-inbox"></use></svg></div>
    <div><div class="small text-muted">Piutang / Belum Lunas</div><div class="font-bold" style="font-size:17px;">Rp <?= number_format($totalBelum,0,',','.') ?></div></div>
  </div>
  <div class="info-box">
    <div class="info-box-icon"><svg class="svg-icon-lg"><use href="#ico-invoice"></use></svg></div>
    <div><div class="small text-muted">Total Estimasi Transaksi</div><div class="font-bold" style="font-size:17px;">Rp <?= number_format($totalLunas + $totalBelum,0,',','.') ?></div></div>
  </div>
</div>

<?php if ($cetakItem): ?>
<div class="card mb-16">
  <div class="card-header no-print">
    <h2 class="card-title">Preview Nota: <?= htmlspecialchars($cetakItem['nomor_servis']) ?></h2>
    <div class="btn-group">
      <?php if ($cetakItem['status_bayar'] !== 'Lunas'): ?>
        <a href="proses/proses_servis.php?lunas=<?= $cetakItem['id_servis'] ?>&jml=<?= $cetakItem['total_biaya'] ?>" class="btn btn-sm btn-outline">Tandai Lunas</a>
      <?php endif; ?>
      <button type="button" class="btn btn-sm btn-primary" onclick="window.print()">Cetak Nota</button>
      <a href="laporan-invoice.php" class="btn btn-sm btn-light">Tutup</a>
    </div>
  </div>
  <div class="card-body">
    <div class="invoice-sheet" id="printable-invoice-area">
      <h4>ServisKomp Pro Workshop — Nota Servis</h4>
      <p><strong>No. Tiket:</strong> <?= htmlspecialchars($cetakItem['nomor_servis']) ?> | <strong>Pelanggan:</strong> <?= htmlspecialchars($cetakItem['nama_pelanggan']) ?> (<?= htmlspecialchars($cetakItem['no_hp']) ?>)</p>
      <p><strong>Perangkat:</strong> <?= htmlspecialchars($cetakItem['jenis_perangkat'] . ' - ' . $cetakItem['merek']) ?> | <strong>Keluhan:</strong> <?= htmlspecialchars($cetakItem['keluhan']) ?></p>
      <table>
        <thead><tr><th>Deskripsi</th><th class="text-right">Biaya</th></tr></thead>
        <tbody>
          <?php if ($cetakItem['nama_sparepart']): ?>
            <tr><td>Sparepart: <?= htmlspecialchars($cetakItem['nama_sparepart']) ?></td><td class="text-right">Rp <?= number_format($cetakItem['harga_part'],0,',','.') ?></td></tr>
          <?php endif; ?>
          <tr><td>Jasa Servis</td><td class="text-right">Rp <?= number_format($cetakItem['biaya_jasa'],0,',','.') ?></td></tr>
          <tr><th>Total Tagihan (<?= $cetakItem['status_bayar'] ?>)</th><th class="text-right">Rp <?= number_format($cetakItem['total_biaya'],0,',','.') ?></th></tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php endif; ?>

<div class="card no-print">
  <div class="card-header"><h2 class="card-title">Rekapitulasi Transaksi &amp; Invoice</h2></div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table>
        <thead><tr><th>Nomor Servis</th><th>Tanggal</th><th>Pelanggan</th><th>Perangkat</th><th>Pembayaran</th><th>Total Biaya</th><th class="text-center">Aksi</th></tr></thead>
        <tbody>
          <?php foreach ($semuaServis as $s): ?>
          <tr>
            <td class="font-bold"><?= htmlspecialchars($s['nomor_servis']) ?></td>
            <td class="small"><?= date('d M Y', strtotime($s['tanggal_masuk'])) ?></td>
            <td><?= htmlspecialchars($s['nama_pelanggan']) ?></td>
            <td><?= htmlspecialchars($s['jenis_perangkat'] . ' - ' . $s['merek']) ?></td>
            <td><span class="status-pill <?= $s['status_bayar'] === 'Lunas' ? 'pay-lunas' : 'pay-belum' ?>"><?= $s['status_bayar'] ?></span></td>
            <td class="font-bold">Rp <?= number_format($s['total_biaya'],0,',','.') ?></td>
            <td class="text-center"><a href="laporan-invoice.php?cetak=<?= $s['id_servis'] ?>" class="btn btn-xs btn-primary">Preview &amp; Print</a></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once 'layout/footer.php'; ?>