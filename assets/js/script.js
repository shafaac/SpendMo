// Interaksi sederhana SpendMo
document.addEventListener('DOMContentLoaded', function () {

  // Sidebar di HP
  var sb = document.getElementById('sidebar'), ov = document.getElementById('overlay'), mb = document.getElementById('menuBtn');
  if (mb) {
    mb.onclick = function () { sb.classList.toggle('open'); ov.classList.toggle('show'); };
    ov.onclick = mb.onclick;
  }

  // Notifikasi hilang otomatis
  var toast = document.querySelector('.toast');
  if (toast) setTimeout(function () { toast.classList.add('hide'); }, 3000);

  // Lihat / sembunyikan password
  var pw = document.getElementById('pw'), tg = document.getElementById('pwToggle');
  if (pw && tg) tg.onclick = function () {
    var show = pw.type === 'password';
    pw.type = show ? 'text' : 'password';
    tg.textContent = show ? 'Sembunyi' : 'Lihat';
  };

  // Format nominal dengan titik ribuan saat mengetik
  var amount = document.getElementById('amount');
  if (amount) amount.addEventListener('input', function () {
    var d = amount.value.replace(/\D/g, '');
    amount.value = d ? Number(d).toLocaleString('id-ID') : '';
  });

  // Konfirmasi hapus
  document.querySelectorAll('form[data-confirm]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      if (!confirm(f.dataset.confirm)) e.preventDefault();
    });
  });

  // Pencarian langsung pada tabel riwayat
  var live = document.getElementById('liveSearch');
  if (live) live.addEventListener('input', function () {
    var kw = live.value.toLowerCase();
    document.querySelectorAll('#tabel .item').forEach(function (tr) {
      tr.style.display = tr.textContent.toLowerCase().indexOf(kw) > -1 ? '' : 'none';
    });
  });

  // Angka naik pelan di dashboard
  document.querySelectorAll('[data-count]').forEach(function (el) {
    var target = parseInt(el.dataset.count, 10), start = null;
    if (!target) return;
    function step(ts) {
      if (!start) start = ts;
      var p = Math.min((ts - start) / 600, 1);
      el.textContent = 'Rp ' + Math.round(target * p).toLocaleString('id-ID');
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  });
});
