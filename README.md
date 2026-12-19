# SpendMo - Personal Expense Tracker

Aplikasi web sederhana untuk mencatat pengeluaran pribadi.
Teknologi: HTML, CSS, JavaScript, PHP Native, MySQL (XAMPP).

## Cara menjalankan
1. Salin folder `SpendMo` ke `C:\xampp\htdocs\`.
2. Jalankan Apache dan MySQL di XAMPP.
3. Siapkan database `spendmo` dan tabel sesuai schema lokal `database/spendmo.sql` bila database belum ada. File SQL ini sengaja tidak disertakan dalam repository publik.
4. Buka `http://localhost/SpendMo`.
5. Masuk dengan akun yang sudah ada di tabel `users`. Aplikasi tidak lagi membuat akun admin dengan password bawaan.

## Konfigurasi lokal
Salin `.env.example` menjadi `.env`, lalu sesuaikan host, port, nama database, username, dan password MySQL lokal. Jangan unggah `.env`.

## Fitur
Login, dashboard, tambah dan edit pengeluaran, riwayat (cari, filter, hapus), statistik (grafik CSS).

## Catatan
Folder `database` dan `config` diblokir dari akses HTTP oleh `.htaccess`. Aktifkan `AllowOverride All` pada Apache XAMPP agar aturan ini berlaku.
