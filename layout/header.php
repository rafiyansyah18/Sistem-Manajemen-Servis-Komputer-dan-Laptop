<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?> — ServisKomp Pro</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

<svg xmlns="http://www.w3.org/2000/svg" style="display:none;">
  <symbol id="ico-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></symbol>
  <symbol id="ico-laptop" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="12" rx="2"/><line x1="2" y1="20" x2="22" y2="20"/></symbol>
  <symbol id="ico-dashboard" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="9" rx="1"/><rect x="14" y="3" width="7" height="5" rx="1"/><rect x="14" y="12" width="7" height="9" rx="1"/><rect x="3" y="16" width="7" height="5" rx="1"/></symbol>
  <symbol id="ico-ticket" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></symbol>
  <symbol id="ico-plus" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></symbol>
  <symbol id="ico-users" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></symbol>
  <symbol id="ico-chip" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="6" width="12" height="12" rx="2"/><rect x="9" y="9" width="6" height="6"/><line x1="9" y1="2" x2="9" y2="6"/><line x1="15" y1="2" x2="15" y2="6"/><line x1="9" y1="18" x2="9" y2="22"/><line x1="15" y1="18" x2="15" y2="22"/><line x1="2" y1="9" x2="6" y2="9"/><line x1="2" y1="15" x2="6" y2="15"/><line x1="18" y1="9" x2="22" y2="9"/><line x1="18" y1="15" x2="22" y2="15"/></symbol>
  <symbol id="ico-tech" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
  <symbol id="ico-invoice" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></symbol>
  <symbol id="ico-inbox" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 16 12 14 15 10 15 8 12 2 12"/><path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/></symbol>
  <symbol id="ico-gear" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></symbol>
  <symbol id="ico-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></symbol>
  <symbol id="ico-wallet" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></symbol>
</svg>

<div class="app-shell">
  <aside class="sidebar">
    <a href="index.php" class="brand-box" style="text-decoration:none;">
      <div class="brand-mark"><svg class="svg-icon"><use href="#ico-laptop"></use></svg></div>
      <div class="brand-title">ServisKomp <span>Pro</span></div>
    </a>

    <div class="sidebar-user">
      <div class="user-avatar"><?= strtoupper(substr($_SESSION['nama_lengkap'] ?? 'AD', 0, 2)) ?></div>
      <div>
        <span class="user-name"><?= htmlspecialchars($_SESSION['nama_lengkap'] ?? 'Admin Workshop') ?></span>
        <span class="user-status"><span class="status-dot"></span> Online - <?= ucfirst($_SESSION['role'] ?? 'admin') ?></span>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-group-label">Menu Utama</div>
      <a href="index.php" class="nav-item-btn <?= $currentPage == 'index.php' ? 'active' : '' ?>" style="text-decoration:none;">
        <span class="nav-item-left"><svg class="svg-icon"><use href="#ico-dashboard"></use></svg><span>Dashboard</span></span>
      </a>
      <a href="data-servis.php" class="nav-item-btn <?= $currentPage == 'data-servis.php' ? 'active' : '' ?>" style="text-decoration:none;">
        <span class="nav-item-left"><svg class="svg-icon"><use href="#ico-ticket"></use></svg><span>Data Servis &amp; Tiket</span></span>
      </a>
      <a href="tambah-servis.php" class="nav-item-btn <?= $currentPage == 'tambah-servis.php' ? 'active' : '' ?>" style="text-decoration:none;">
        <span class="nav-item-left"><svg class="svg-icon"><use href="#ico-plus"></use></svg><span>Input Servis Baru</span></span>
      </a>

      <div class="nav-group-label">Master Data</div>
      <a href="data-pelanggan.php" class="nav-item-btn <?= $currentPage == 'data-pelanggan.php' ? 'active' : '' ?>" style="text-decoration:none;">
        <span class="nav-item-left"><svg class="svg-icon"><use href="#ico-users"></use></svg><span>Data Pelanggan</span></span>
      </a>
      <a href="stok-sparepart.php" class="nav-item-btn <?= $currentPage == 'stok-sparepart.php' ? 'active' : '' ?>" style="text-decoration:none;">
        <span class="nav-item-left"><svg class="svg-icon"><use href="#ico-chip"></use></svg><span>Stok Sparepart</span></span>
      </a>
      <a href="data-teknisi.php" class="nav-item-btn <?= $currentPage == 'data-teknisi.php' ? 'active' : '' ?>" style="text-decoration:none;">
        <span class="nav-item-left"><svg class="svg-icon"><use href="#ico-tech"></use></svg><span>Data Teknisi</span></span>
      </a>

      <div class="nav-group-label">Keuangan</div>
      <a href="laporan-invoice.php" class="nav-item-btn <?= $currentPage == 'laporan-invoice.php' ? 'active' : '' ?>" style="text-decoration:none;">
        <span class="nav-item-left"><svg class="svg-icon"><use href="#ico-invoice"></use></svg><span>Laporan &amp; Invoice</span></span>
      </a>
    </nav>
  </aside>

  <div class="main-wrapper">
    <header class="topbar no-print">
      <div class="topbar-left">
        <button type="button" class="icon-btn" onclick="toggleSidebar()"><svg class="svg-icon"><use href="#ico-menu"></use></svg></button>
        <a href="index.php" class="topbar-link">Home</a>
        <a href="tambah-servis.php" class="topbar-link primary-action"><svg class="svg-icon-sm"><use href="#ico-plus"></use></svg><span>Servis Baru</span></a>
      </div>
      <div class="topbar-right">
        <a href="logout.php" onclick="return confirm('Keluar dari sistem?')" class="btn btn-sm btn-outline">Keluar</a>
      </div>
    </header>

    <div class="page-header no-print">
      <h1 class="page-title"><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></h1>
      <div class="breadcrumb"><a href="index.php">Home</a> <span>/</span> <span><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></span></div>
    </div>

    <main class="content-area">