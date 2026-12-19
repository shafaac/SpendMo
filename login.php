<?php
require 'config/database.php';
if (!empty($_SESSION['uid'])) { header('Location: dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifikasi_csrf();
    $usernameInput = $_POST['username'] ?? '';
    $u = is_string($usernameInput) ? trim($usernameInput) : '';
    $p = $_POST['password'] ?? '';
    $user = strlen($u) <= 50 && is_string($p) ? q('SELECT * FROM users WHERE username = ?', 's', [$u])->fetch_assoc() : null;
    if ($user && password_verify($p, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = $user['id_user'];
        unset($_SESSION['csrf_token']);
        header('Location: dashboard.php'); exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Masuk - SpendMo</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth">
<form method="post" class="card auth-card">
  <?= csrf_field() ?>
  <h2>SpendMo</h2>
  <p class="muted">Catat pengeluaran, atur keuangan dengan mudah.</p>
  <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
  <label>Username</label>
  <input type="text" name="username" required autofocus>
  <label>Password</label>
  <div class="pw">
    <input type="password" name="password" id="pw" required>
    <button type="button" id="pwToggle">Lihat</button>
  </div>
  <button class="btn" type="submit">Masuk</button>
</form>
<script src="assets/js/script.js"></script>
</body>
</html>
