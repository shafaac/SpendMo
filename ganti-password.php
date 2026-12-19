<?php
// Halaman ganti password. Buka lewat: http://localhost/SpendMo/ganti-password.php
require 'config/database.php';
wajib_login();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifikasi_csrf();
    $lama = is_string($_POST['lama'] ?? null) ? $_POST['lama'] : '';
    $baru = is_string($_POST['baru'] ?? null) ? $_POST['baru'] : '';
    $ulang = is_string($_POST['ulang'] ?? null) ? $_POST['ulang'] : '';
    $user = q('SELECT * FROM users WHERE id_user = ?', 'i', [$_SESSION['uid']])->fetch_assoc();

    if (!$user || !password_verify($lama, $user['password'])) $error = 'Password lama salah.';
    elseif (strlen($baru) < 12) $error = 'Password baru minimal 12 karakter.';
    elseif ($baru !== $ulang) $error = 'Konfirmasi password tidak sama.';
    else {
        q('UPDATE users SET password = ? WHERE id_user = ?', 'si', [password_hash($baru, PASSWORD_DEFAULT), $_SESSION['uid']]);
        flash('Password berhasil diganti.');
        header('Location: dashboard.php'); exit;
    }
}

$judul = 'Ganti Password'; $aktif = '';
include 'includes/header.php';
?>
<form method="post" class="card form">
  <?= csrf_field() ?>
  <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
  <label>Password lama</label>
  <input type="password" name="lama" required>
  <label>Password baru (minimal 12 karakter)</label>
  <input type="password" name="baru" required>
  <label>Ulangi password baru</label>
  <input type="password" name="ulang" required>
  <div class="actions">
    <button class="btn" type="submit">Simpan</button>
    <a class="btn ghost" href="dashboard.php">Batal</a>
  </div>
</form>
<?php include 'includes/footer.php'; ?>
