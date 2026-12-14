<?php
$pageTitle = "Data Pelanggan";
require_once 'config/koneksi.php';
$result = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");
require_once 'layout/header.php';

/**
 * Mengubah nomor HP lokal (misal: 0812..., +62812..., 62-812)
 * menjadi format internasional untuk WhatsApp (62812...).
 */
function formatWaNumber(?string $noHp): ?string
{
    if (empty($noHp)) {
        return null;
    }
    $clean = preg_replace('/[^0-9]/', '', $noHp);
    if ($clean === '') {
        return null;
    }
    if (str_starts_with($clean, '0')) {
        $clean = '62' . substr($clean, 1);
    } elseif (str_starts_with($clean, '8')) {
        $clean = '62' . $clean;
    }
    return $clean;
}
?>
<style>
  .contact-actions {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-left: 6px;
    vertical-align: middle;
  }
  .btn-contact {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    border-radius: 6px;
    text-decoration: none;
    transition: transform 0.15s ease, opacity 0.15s ease;
  }
  .btn-contact:hover {
    transform: translateY(-1px);
    opacity: 0.9;
  }
  .btn-wa {
    background-color: #dcfce7;
    color: #15803d;
  }
  .btn-contact svg {
    width: 14px;
    height: 14px;
    fill: currentColor;
  }
</style>

<div class="grid grid-12">
  <div class="card col-span-4">
    <div class="card-header"><h2 class="card-title"><svg class="svg-icon"><use href="#ico-users"></use></svg><span>Tambah Pelanggan</span></h2></div>
    <form action="proses/proses_pelanggan.php" method="POST">
      <div class="card-body">
        <div class="form-group"><label class="form-label">Nama Pelanggan *</label><input type="text" name="nama_pelanggan" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Nomor HP / WA *</label><input type="text" name="no_hp" class="form-control" required></div>
        <div class="form-group"><label class="form-label">Email *</label><input type="email" name="email" class="form-control"></div>
        <div class="form-group"><label class="form-label">Alamat *</label><textarea name="alamat" class="form-control" rows="3" required></textarea></div>
      </div>
      <div class="card-footer"><button type="submit" name="simpan" class="btn btn-primary btn-block">Simpan Pelanggan</button></div>
    </form>
  </div>

  <div class="card col-span-8">
    <div class="card-header"><h2 class="card-title">Daftar Pelanggan Terdaftar</h2></div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table>
          <thead><tr><th>Nama &amp; Email</th><th>No. HP</th><th>Alamat</th><th class="text-center">Aksi</th></tr></thead>
          <tbody>
            <?php while ($p = mysqli_fetch_assoc($result)): ?>
              <?php
                $waNumber = formatWaNumber($p['no_hp'] ?? '');
                $waText   = rawurlencode("Halo " . ($p['nama_pelanggan'] ?? '') . ", ");
                $waUrl    = $waNumber ? "https://wa.me/{$waNumber}?text={$waText}" : null;
              ?>
            <tr>
              <td>
                <div class="font-bold">
                  <span><?= htmlspecialchars($p['nama_pelanggan']) ?></span>
                  <?php if ($waUrl): ?>
                    <span class="contact-actions">
                      <a href="<?= htmlspecialchars($waUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn-contact btn-wa" title="Chat WhatsApp ke <?= htmlspecialchars($p['nama_pelanggan']) ?>">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                          <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91C21.95 6.45 17.5 2 12.04 2zm5.75 14.08c-.24.68-1.41 1.3-1.93 1.38-.5.08-1.13.11-1.82-.11-.42-.13-.96-.31-1.65-.61-2.9-1.25-4.79-4.18-4.94-4.37-.15-.19-1.18-1.57-1.18-3 0-1.43.75-2.13 1.01-2.42.27-.29.59-.36.79-.36.2 0 .39 0 .56.01.18.01.42-.07.66.5.24.58.82 2 .89 2.15.07.15.12.32.02.51-.1.2-.15.32-.29.49-.15.17-.31.38-.44.51-.15.15-.3.31-.13.6.17.29.76 1.25 1.63 2.02 1.12 1 2.06 1.31 2.35 1.46.29.15.46.12.63-.07.17-.2.73-.85.92-1.14.2-.29.39-.24.66-.15.27.1 1.7.8 1.99.95.29.15.49.22.56.34.07.12.07.7-.17 1.38z"/>
                        </svg>
                      </a>
                    </span>
                  <?php endif; ?>
                </div>
                <div class="small text-muted"><?= htmlspecialchars($p['email'] ?? '-') ?></div>
              </td>
              <td class="small"><?= htmlspecialchars($p['no_hp']) ?></td>
              <td class="small"><?= htmlspecialchars($p['alamat'] ?? '-') ?></td>
              <td class="text-center"><a href="proses/proses_pelanggan.php?hapus=<?= $p['id_pelanggan'] ?>" onclick="return confirm('Hapus pelanggan?')" class="btn btn-xs btn-danger-soft">Hapus</a></td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once 'layout/footer.php'; ?>