<?php
session_start();
require_once 'config/koneksi.php';

// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['id_user'])) {
    header("Location: index.php");
    exit;
}

$error = '';
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = trim($_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username' LIMIT 1");
    if ($user = mysqli_fetch_assoc($query)) {
        // Cocokkan password (mendukung teks biasa dari seeder maupun password_hash)
        if ($password === $user['password'] || password_verify($password, $user['password'])) {
            $_SESSION['id_user']      = $user['id_user'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['role']         = $user['role'];
            header("Location: index.php");
            exit;
        }
    }
    $error = "Username atau password salah!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — ServisKomp Pro</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    .login-wrapper {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      background-color: var(--bg-app);
    }
    .login-card {
      width: 100%;
      max-width: 390px;
      background-color: var(--bg-surface);
      border: 1px solid var(--border-color);
      border-radius: var(--radius-md);
      box-shadow: var(--shadow-md);
      overflow: hidden;
    }
    .login-head {
      background-color: var(--bg-sidebar);
      color: var(--text-inverse);
      padding: 24px 20px;
      text-align: center;
      border-bottom: 1px solid #2b3036;
    }
    .login-logo {
      width: 44px;
      height: 44px;
      margin: 0 auto 10px;
      border-radius: var(--radius-sm);
      background-color: #374151;
      border: 1px solid #4b5563;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-title {
      margin: 0;
      font-size: 18px;
      font-weight: 600;
    }
    .login-title span {
      color: #d1d5db;
      font-weight: 400;
    }
    .login-subtitle {
      margin: 4px 0 0;
      font-size: 12.5px;
      color: var(--text-sidebar-muted);
    }
    .alert-login {
      background-color: #f3f4f6;
      border: 1px solid #9ca3af;
      border-left: 4px solid #1f2937;
      color: #1f2937;
      padding: 10px 12px;
      border-radius: var(--radius-sm);
      font-size: 13px;
      margin-bottom: 14px;
    }
  </style>
</head>
<body>

<div class="login-wrapper">
  <div class="login-card">
    <div class="login-head">
      <div class="login-logo">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="3" y="4" width="18" height="12" rx="2"/><line x1="2" y1="20" x2="22" y2="20"/>
        </svg>
      </div>
      <h1 class="login-title">ServisKomp <span>Pro</span></h1>
      <p class="login-subtitle">Silakan masuk untuk mengelola workshop</p>
    </div>

    <form method="POST" class="card-body">
      <?php if ($error !== ''): ?>
        <div class="alert-login"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <div class="form-group">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
      </div>

      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
      </div>

      <button type="submit" name="login" class="btn btn-primary btn-block" style="padding: 9px 14px; margin-top: 6px;">
        Masuk ke Sistem
      </button>
    </form>

    <div class="card-footer" style="justify-content: center; font-size: 12px; color: var(--text-muted);">
      Default akun: <strong style="margin: 0 4px;">admin</strong> / <strong>admin123</strong>
    </div>
  </div>
</div>

</body>
</html>