<?php
// Variabel: $judul (judul halaman), $aktif (nama menu aktif)
$menu = [
  'dashboard' => ['dashboard.php', 'Dashboard'],
  'tambah'    => ['form.php', 'Tambah Pengeluaran'],
  'riwayat'   => ['riwayat.php', 'Riwayat'],
  'statistik' => ['statistik.php', 'Statistik'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> - SpendMo</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<aside class="sidebar" id="sidebar">
  <div class="brand">SpendMo<small>Personal Expense Tracker</small></div>
  <nav>
    <?php foreach ($menu as $k => $m): ?>
      <a href="<?= $m[0] ?>" class="<?= $aktif === $k ? 'active' : '' ?>"><?= $m[1] ?></a>
    <?php endforeach; ?>
  </nav>
  <a href="logout.php" class="logout">Keluar</a>
</aside>
<div class="overlay" id="overlay"></div>
<main class="content">
  <header class="topbar">
    <button class="menu-btn" id="menuBtn" aria-label="Menu">Menu</button>
    <h1><?= e($judul) ?></h1>
  </header>
  <?php if (!empty($_SESSION['flash'])): ?>
    <div class="toast"><?= e($_SESSION['flash']) ?></div>
    <?php unset($_SESSION['flash']); ?>
  <?php endif; ?>
