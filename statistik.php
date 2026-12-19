<?php
require 'config/database.php';
wajib_login();

// Grafik batang sederhana memakai CSS
function bars($data) {
    $max = max(1, max($data));
    echo '<div class="bars">';
    foreach ($data as $label => $v) {
        $h = round($v / $max * 100);
        echo '<div class="bar-col"><span class="bar-val">' . ($v ? rp($v) : '') . '</span>'
           . '<div class="bar" style="--h:' . $h . '%"></div><span class="bar-lbl">' . e($label) . '</span></div>';
    }
    echo '</div>';
}

// 7 hari terakhir
$mingguan = [];
for ($i = 6; $i >= 0; $i--) $mingguan[date('Y-m-d', strtotime("-$i day"))] = 0;
$r = q('SELECT expense_date d, SUM(amount) t FROM expenses WHERE expense_date >= CURDATE() - INTERVAL 6 DAY GROUP BY expense_date');
while ($x = $r->fetch_assoc()) $mingguan[$x['d']] = (int)$x['t'];
$mingguanLbl = [];
foreach ($mingguan as $d => $v) $mingguanLbl[date('d/m', strtotime($d))] = $v;

// 6 bulan terakhir
$bulanan = [];
for ($i = 5; $i >= 0; $i--) $bulanan[date('Y-m', strtotime("first day of -$i month"))] = 0;
$r = q("SELECT DATE_FORMAT(expense_date,'%Y-%m') b, SUM(amount) t FROM expenses WHERE expense_date >= DATE_FORMAT(CURDATE() - INTERVAL 5 MONTH,'%Y-%m-01') GROUP BY b");
while ($x = $r->fetch_assoc()) if (isset($bulanan[$x['b']])) $bulanan[$x['b']] = (int)$x['t'];
$bulananLbl = [];
foreach ($bulanan as $b => $v) $bulananLbl[date('M y', strtotime($b . '-01'))] = $v;

// Per kategori (bulan ini)
$kat = q('SELECT c.category_name n, COALESCE(SUM(e.amount),0) t FROM categories c
          LEFT JOIN expenses e ON e.id_category = c.id_category
          AND YEAR(e.expense_date)=YEAR(CURDATE()) AND MONTH(e.expense_date)=MONTH(CURDATE())
          GROUP BY c.id_category ORDER BY t DESC');
$rows = $kat->fetch_all(MYSQLI_ASSOC);
$sum = array_sum(array_column($rows, 't'));

$judul = 'Statistik'; $aktif = 'statistik';
include 'includes/header.php';
?>
<section class="card"><h3>7 hari terakhir</h3>
  <p class="muted">Total: <?= rp(array_sum($mingguan)) ?></p><?php bars($mingguanLbl); ?></section>
<section class="card"><h3>6 bulan terakhir</h3>
  <p class="muted">Total: <?= rp(array_sum($bulanan)) ?></p><?php bars($bulananLbl); ?></section>
<section class="card"><h3>Per kategori (bulan ini)</h3>
  <?php foreach ($rows as $k): $pct = $sum ? round($k['t'] / $sum * 100) : 0; ?>
    <div class="cat">
      <div class="row-between"><span><?= e($k['n']) ?></span><span><?= rp($k['t']) ?> <small class="muted">(<?= $pct ?>%)</small></span></div>
      <div class="track"><div class="fill" style="--w:<?= $pct ?>%"></div></div>
    </div>
  <?php endforeach; ?>
</section>
<?php include 'includes/footer.php'; ?>
