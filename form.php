<?php
// Satu halaman untuk tambah dan edit (edit jika ada ?id=)
require 'config/database.php';
wajib_login();

$id = (int)($_GET['id'] ?? 0);
$data = ['expense_name'=>'', 'amount'=>'', 'id_category'=>'', 'expense_date'=>date('Y-m-d'), 'description'=>''];
if ($id) {
    $row = q('SELECT * FROM expenses WHERE id_expense = ?', 'i', [$id])->fetch_assoc();
    if (!$row) { header('Location: riwayat.php'); exit; }
    $data = $row;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifikasi_csrf();
    $nameInput = $_POST['expense_name'] ?? '';
    $amountInput = $_POST['amount'] ?? '';
    $dateInput = $_POST['expense_date'] ?? '';
    $descriptionInput = $_POST['description'] ?? '';
    $data['expense_name'] = is_string($nameInput) ? trim($nameInput) : '';
    $data['amount']       = is_string($amountInput) ? (int)preg_replace('/\D/', '', $amountInput) : 0;
    $data['id_category']  = filter_var($_POST['id_category'] ?? 0, FILTER_VALIDATE_INT) ?: 0;
    $data['expense_date'] = is_string($dateInput) ? $dateInput : '';
    $data['description']  = is_string($descriptionInput) ? trim($descriptionInput) : '';

    if ($data['expense_name'] === '') $errors[] = 'Nama pengeluaran wajib diisi.';
    if (strlen($data['expense_name']) > 400) $errors[] = 'Nama pengeluaran terlalu panjang.';
    if (strlen($data['description']) > 5000) $errors[] = 'Catatan terlalu panjang.';
    if ($data['amount'] <= 0)         $errors[] = 'Nominal harus lebih dari 0.';
    if (!q('SELECT 1 FROM categories WHERE id_category = ?', 'i', [$data['id_category']])->num_rows)
        $errors[] = 'Pilih kategori.';
    $d = DateTime::createFromFormat('Y-m-d', $data['expense_date']);
    if (!$d || $d->format('Y-m-d') !== $data['expense_date']) $errors[] = 'Tanggal tidak valid.';

    if (!$errors) {
        if ($id) {
            q('UPDATE expenses SET expense_name=?, amount=?, id_category=?, expense_date=?, description=? WHERE id_expense=?',
              'siissi', [$data['expense_name'], $data['amount'], $data['id_category'], $data['expense_date'], $data['description'], $id]);
            flash('Transaksi berhasil diperbarui.');
        } else {
            q('INSERT INTO expenses (expense_name, amount, id_category, expense_date, description) VALUES (?,?,?,?,?)',
              'siiss', [$data['expense_name'], $data['amount'], $data['id_category'], $data['expense_date'], $data['description']]);
            flash('Pengeluaran berhasil disimpan.');
        }
        header('Location: ' . ($id ? 'riwayat.php' : 'dashboard.php')); exit;
    }
}
$kategori = q('SELECT * FROM categories ORDER BY id_category');

$judul = $id ? 'Edit Pengeluaran' : 'Tambah Pengeluaran'; $aktif = $id ? 'riwayat' : 'tambah';
include 'includes/header.php';
?>
<form method="post" class="card form">
  <?= csrf_field() ?>
  <?php foreach ($errors as $er): ?><div class="alert"><?= e($er) ?></div><?php endforeach; ?>
  <label>Nama pengeluaran</label>
  <input type="text" name="expense_name" value="<?= e($data['expense_name']) ?>" maxlength="100" required>

  <div class="two">
    <div>
      <label>Nominal (Rp)</label>
      <input type="text" name="amount" id="amount" inputmode="numeric" value="<?= $data['amount'] ? number_format($data['amount'],0,',','.') : '' ?>" required>
    </div>
    <div>
      <label>Tanggal</label>
      <input type="date" name="expense_date" value="<?= e($data['expense_date']) ?>" required>
    </div>
  </div>

  <label>Kategori</label>
  <div class="chips">
    <?php while ($k = $kategori->fetch_assoc()): ?>
      <label class="chip">
        <input type="radio" name="id_category" value="<?= $k['id_category'] ?>" <?= $data['id_category'] == $k['id_category'] ? 'checked' : '' ?> required>
        <span><?= e($k['category_name']) ?></span>
      </label>
    <?php endwhile; ?>
  </div>

  <label>Catatan (opsional)</label>
    <textarea name="description" rows="3"><?= e($data['description']) ?></textarea>

  <div class="actions">
    <button class="btn" type="submit">Simpan</button>
    <a class="btn ghost" href="<?= $id ? 'riwayat.php' : 'dashboard.php' ?>">Batal</a>
  </div>
</form>
<?php include 'includes/footer.php'; ?>
