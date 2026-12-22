# InternApply SESOC Legacy (PHP Native)

## Teknologi
- PHP biasa + HTML (tanpa Laravel)
- HTML5, CSS3, JavaScript biasa
- MySQL / MariaDB melalui PDO
- Bootstrap 5 untuk komponen UI

## Cara pasang di XAMPP
1. Extract folder projek ke `C:\\xampp\\htdocs\\InternApply-SESOC`.
2. Start Apache dan MySQL melalui XAMPP.
3. Buka `http://localhost/phpmyadmin`.
4. Import `database.sql` (pemasangan baharu sahaja; skrip ini membina semula jadual).
5. Semak tetapan database dalam `db_connection.php` (default XAMPP: user `root`, password kosong).
6. Buka `http://localhost/InternApply-SESOC/index.php`.

## Halaman PHP terus
- `index.php` - halaman utama
- `login.php` - login admin
- `apply.php` - borang permohonan
- `track.php` - semakan permohonan
- `submitted.php` - pengesahan penghantaran
- `admin/dashboard.php` - dashboard admin
- `admin/applications.php` - senarai permohonan
- `admin/application.php` - butiran permohonan
- `admin/positions.php` - pengurusan jawatan
- `admin/email-templates.php` - templat e-mel
- `student/dashboard.php`, `student/profile.php`, `student/status.php` - halaman pelajar

Semua halaman menggunakan PHP biasa bersama HTML. Tiada Laravel, Blade, Artisan atau sistem framework yang kompleks. `functions.php` hanya menyimpan fungsi PHP kecil yang dikongsi seperti escape HTML, sesi/CSRF, semakan admin dan paparan header/footer.

## Akaun admin demo
- E-mel: `admin@internapply.test`
- Kata laluan: `Admin123!`

Tukar kata laluan demo sebelum sistem digunakan secara sebenar.

## Muat naik
- Maksimum 10 fail bagi satu permohonan.
- Maksimum 10 MB setiap fail.
- Pastikan `upload_max_filesize = 10M` dan `post_max_size = 110M` dalam `php.ini`.
- Folder `storage/uploads` mesti boleh ditulis oleh PHP.

## E-mel
Penghantaran e-mel memerlukan konfigurasi SMTP sebenar. Jangan gunakan kata laluan akaun Gmail biasa; gunakan App Password atau butiran SMTP daripada penyedia hosting. Masukkan kelayakan pada konfigurasi SMTP jika fungsi penghantaran diaktifkan.
