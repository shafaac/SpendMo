<?php
require 'config/database.php';
wajib_login();

$hari  = q('SELECT COALESCE(SUM(amount),0) t FROM expenses WHERE expense_date = CURDATE()')->fetch_assoc()['t'];
$bulan = q('SELECT COALESCE(SUM(amount),0) t FROM expenses WHERE YEAR(expense_date)=YEAR(CURDATE()) AND MONTH(expense_date)=MONTH(CURDATE())')->fetch_assoc()['t'];
$semua = q('SELECT COALESCE(SUM(amount),0) t FROM expenses')->fetch_assoc()['t'];
$terbaru = q('SELECT e.*, c.category_name FROM expenses e JOIN categories c USING(id_category) ORDER BY expense_date DESC, id_expense DESC LIMIT 5');

$judul = 'Dashboard'; $aktif = 'dashboard';
include 'includes/header.php';
?>
<section class="grid3">
  <div class="card stat"><span class="muted">Hari ini</span><strong data-count="<?= (int)$hari ?>"><?= rp($hari) ?></strong></div>
  <div class="card stat"><span class="muted">Bulan ini</span><strong data-count="<?= (int)$bulan ?>"><?= rp($bulan) ?></strong></div>
  <div class="card stat"><span class="muted">Total semua</span><strong data-count="<?= (int)$semua ?>"><?= rp($semua) ?></strong></div>
</section>

<section class="card">
  <div class="row-between">
    <h3>Transaksi terbaru</h3>
    <a class="btn small" href="form.php">Tambah</a>
  </div>
  <div class="table-wrap">
  <table>
    <tr><th>Tanggal</th><th>Nama</th><th>Kategori</th><th class="r">Nominal</th></tr>
    <?php if ($terbaru->num_rows === 0): ?>
      <tr><td colspan="4" class="muted center">Belum ada transaksi.</td></tr>
    <?php endif; ?>
    <?php while ($r = $terbaru->fetch_assoc()): ?>
      <tr>
        <td><?= date('d/m/Y', strtotime($r['expense_date'])) ?></td>
        <td><?= e($r['expense_name']) ?></td>
        <td><span class="tag"><?= e($r['category_name']) ?></span></td>
        <td class="r"><?= rp($r['amount']) ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
