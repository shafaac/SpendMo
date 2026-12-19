<?php
require 'config/database.php';
wajib_login();

// Hapus transaksi (lewat POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus'])) {
    verifikasi_csrf();
    q('DELETE FROM expenses WHERE id_expense = ?', 'i', [(int)$_POST['hapus']]);
    flash('Transaksi dihapus.');
    header('Location: riwayat.php'); exit;
}

// Filter
$cari   = trim($_GET['q'] ?? '');
$kat    = (int)($_GET['kategori'] ?? 0);
$dari   = $_GET['dari'] ?? '';
$sampai = $_GET['sampai'] ?? '';
$w = ['1=1']; $t = ''; $p = [];
if ($cari !== '') { $w[] = '(e.expense_name LIKE ? OR e.description LIKE ?)'; $t .= 'ss'; $p[] = "%$cari%"; $p[] = "%$cari%"; }
if ($kat)         { $w[] = 'e.id_category = ?'; $t .= 'i'; $p[] = $kat; }
if ($dari !== '')   { $w[] = 'e.expense_date >= ?'; $t .= 's'; $p[] = $dari; }
if ($sampai !== '') { $w[] = 'e.expense_date <= ?'; $t .= 's'; $p[] = $sampai; }

$list = q('SELECT e.*, c.category_name FROM expenses e JOIN categories c USING(id_category) WHERE ' . implode(' AND ', $w) . ' ORDER BY e.expense_date DESC, e.id_expense DESC', $t, $p);
$kategori = q('SELECT * FROM categories ORDER BY id_category');
$total = 0;

$judul = 'Riwayat Pengeluaran'; $aktif = 'riwayat';
include 'includes/header.php';
?>
<form method="get" class="card filters">
  <input type="search" name="q" id="liveSearch" placeholder="Cari transaksi..." value="<?= e($cari) ?>">
  <select name="kategori">
    <option value="0">Semua kategori</option>
    <?php while ($k = $kategori->fetch_assoc()): ?>
      <option value="<?= $k['id_category'] ?>" <?= $kat == $k['id_category'] ? 'selected' : '' ?>><?= e($k['category_name']) ?></option>
    <?php endwhile; ?>
  </select>
  <input type="date" name="dari" value="<?= e($dari) ?>" title="Dari tanggal">
  <input type="date" name="sampai" value="<?= e($sampai) ?>" title="Sampai tanggal">
  <button class="btn small" type="submit">Terapkan</button>
  <a class="btn small ghost" href="riwayat.php">Reset</a>
</form>

<section class="card">
  <div class="table-wrap">
  <table id="tabel">
    <tr><th>Tanggal</th><th>Nama</th><th>Kategori</th><th class="r">Nominal</th><th class="r">Aksi</th></tr>
    <?php if ($list->num_rows === 0): ?>
      <tr><td colspan="5" class="muted center">Tidak ada transaksi.</td></tr>
    <?php endif; ?>
    <?php while ($r = $list->fetch_assoc()): $total += $r['amount']; ?>
      <tr class="item">
        <td><?= date('d/m/Y', strtotime($r['expense_date'])) ?></td>
        <td><?= e($r['expense_name']) ?><?php if ($r['description']): ?><br><small class="muted"><?= e($r['description']) ?></small><?php endif; ?></td>
        <td><span class="tag"><?= e($r['category_name']) ?></span></td>
        <td class="r"><?= rp($r['amount']) ?></td>
        <td class="r nowrap">
          <a class="link" href="form.php?id=<?= $r['id_expense'] ?>">Edit</a>
          <form method="post" class="inline" data-confirm="Hapus transaksi ini?">
            <?= csrf_field() ?>
            <input type="hidden" name="hapus" value="<?= $r['id_expense'] ?>">
            <button class="link danger" type="submit">Hapus</button>
          </form>
        </td>
      </tr>
    <?php endwhile; ?>
  </table>
  </div>
  <p class="muted right">Total ditampilkan: <strong><?= rp($total) ?></strong></p>
</section>
<?php include 'includes/footer.php'; ?>
