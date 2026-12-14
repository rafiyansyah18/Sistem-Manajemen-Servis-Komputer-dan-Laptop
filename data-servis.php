<?php
$pageTitle = "Data Servis & Tiket";
require_once 'config/koneksi.php';

$q      = mysqli_real_escape_string($conn, $_GET['q'] ?? '');
$status = mysqli_real_escape_string($conn, $_GET['status'] ?? '');

$where = "WHERE 1=1";
if ($q !== '')      $where .= " AND (s.nomor_servis LIKE '%$q%' OR p.nama_pelanggan LIKE '%$q%' OR s.merek LIKE '%$q%')";
if ($status !== '') $where .= " AND s.status = '$status'";

$sql = "SELECT s.*, p.nama_pelanggan, p.no_hp, t.nama_teknisi,
        (s.biaya_jasa + IFNULL(ds.jumlah * ds.harga_satuan, 0)) AS total_biaya,
        IF(pb.id_pembayaran IS NOT NULL, 'Lunas', 'Belum Lunas') AS status_bayar
        FROM servis s
        JOIN pelanggan p ON s.id_pelanggan = p.id_pelanggan
        LEFT JOIN teknisi t ON s.id_teknisi = t.id_teknisi
        LEFT JOIN detail_servis ds ON s.id_servis = ds.id_servis
        LEFT JOIN pembayaran pb ON s.id_servis = pb.id_servis
        $where ORDER BY s.id_servis DESC";
$result = mysqli_query($conn, $sql);

require_once 'layout/header.php';
?>
<div class="card">
  <div class="card-header">
    <h2 class="card-title"><svg class="svg-icon"><use href="#ico-ticket"></use></svg><span>Manajemen Data Servis &amp; Tiket</span></h2>
    <a href="tambah-servis.php" class="btn btn-sm btn-primary"><svg class="svg-icon-sm"><use href="#ico-plus"></use></svg><span>Tambah Servis Baru</span></a>
  </div>
  <div class="card-body">
    <form method="GET" class="form-row mb-16">
      <div class="form-col-6"><input type="text" name="q" class="form-control" placeholder="Cari nomor tiket, nama, atau merk..." value="<?= htmlspecialchars($q) ?>"></div>
      <div class="form-col-6" style="display:flex; gap:8px;">
        <select name="status" class="form-control" onchange="this.form.submit()">
          <option value="">-- Semua Status --</option>
          <?php foreach (['Menunggu','Diproses','Selesai','Diambil','Dibatalkan'] as $st): ?>
            <option value="<?= $st ?>" <?= $status === $st ? 'selected' : '' ?>><?= $st ?></option>
          <?php endforeach; ?>
        </select>
        <a href="data-servis.php" class="btn btn-light">Reset</a>
      </div>
    </form>

    <div class="table-responsive">
      <table>
        <thead><tr><th>Nomor Servis</th><th>Pelanggan</th><th>Perangkat</th><th>Keluhan &amp; Teknisi</th><th>Status</th><th>Biaya &amp; Bayar</th><th class="text-center">Aksi</th></tr></thead>
        <tbody>
          <?php while ($s = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><div class="font-bold"><?= htmlspecialchars($s['nomor_servis']) ?></div><div class="small text-muted"><?= date('d M Y', strtotime($s['tanggal_masuk'])) ?></div></td>
            <td><div class="font-bold"><?= htmlspecialchars($s['nama_pelanggan']) ?></div><div class="small text-muted"><?= htmlspecialchars($s['no_hp']) ?></div></td>
            <td><span class="badge-chip outline"><?= htmlspecialchars($s['jenis_perangkat']) ?></span> <strong><?= htmlspecialchars($s['merek']) ?></strong></td>
            <td><div class="small"><?= htmlspecialchars($s['keluhan']) ?></div><div class="small text-muted">Teknisi: <?= htmlspecialchars($s['nama_teknisi'] ?? '-') ?></div></td>
            <td>
              <form action="proses/proses_servis.php" method="POST">
                <input type="hidden" name="id_servis" value="<?= $s['id_servis'] ?>">
                <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                  <?php foreach (['Menunggu','Diproses','Selesai','Diambil','Dibatalkan'] as $opt): ?>
                    <option value="<?= $opt ?>" <?= $s['status'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                  <?php endforeach; ?>
                </select>
              </form>
            </td>
            <td>
              <div class="font-bold">Rp <?= number_format($s['total_biaya'],0,',','.') ?></div>
              <span class="status-pill <?= $s['status_bayar'] === 'Lunas' ? 'pay-lunas' : 'pay-belum' ?>"><?= $s['status_bayar'] ?></span>
            </td>
            <td class="text-center">
              <div class="btn-group">
                <a href="laporan-invoice.php?cetak=<?= $s['id_servis'] ?>" class="btn btn-xs btn-outline">Nota</a>
                <a href="proses/proses_servis.php?hapus=<?= $s['id_servis'] ?>" onclick="return confirm('Hapus tiket ini?')" class="btn btn-xs btn-danger-soft">Hapus</a>
              </div>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php require_once 'layout/footer.php'; ?>