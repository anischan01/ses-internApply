# InternApply

## Technologies
- PHP and HTML
- MySQL / MariaDB using PDO
- Bootstrap 5 and PHPMailer

## Install on a new server

1. Create a **new, empty** MySQL database named `internapply` and a dedicated database user with access only to it. Import `database.sql`. This file creates tables only: it does not drop tables or add demo users, applicants, or positions. Do not import it over an existing database.
2. Copy `.env.example` to `.env` on the server (keep `.env` out of ZIPs and source control). Replace the database placeholder and fill in SMTP settings. Use a newly rotated SMTP password because credentials were present in the old archive.
3. Create your first admin password hash on the server with PHP CLI. In PowerShell: `php -r '$p = trim(fgets(STDIN)); echo password_hash($p, PASSWORD_DEFAULT), PHP_EOL;'` then type a unique password and press Enter. In MySQL, run this query with your own name, email, and generated hash: `INSERT INTO users (name,email,password,role) VALUES ('Your Name','you@your-domain.example','PASTE_HASH_HERE','admin');`.
4. Enable HTTPS. Set production PHP `display_errors=Off`. Ensure PHP can write to `storage/uploads` and the server upload/request limits accommodate the allowed file sizes. DOCX validation requires the PHP ZipArchive extension.
5. On Apache 2.4+, enable `.htaccess` overrides; the provided rules block access to private files and the uploads directory. Nginx ignores `.htaccess`: configure explicit denial for `/.env`, `/database.sql`, `/composer.*`, and `/storage/uploads/`. Prefer storing uploads outside the public document root.
6. Add internship positions after signing in as admin. Keep real applicant files and personal data out of source control and deployment archives.

The old ZIP included a `.env` with SMTP settings and a seeded demo admin account. Treat the SMTP password as exposed and rotate it before production use. This deployment package omits `.env`, removes demo account and applicant data, and does not seed a default admin.

## PHP Pages
- `index.php` - Homepage
- `login.php` - Admin login page
- `apply.php` - Application form
- `track.php` - Application tracking page
- `submitted.php` - Submission confirmation page
- `admin/dashboard.php` - Admin dashboard
- `admin/applications.php` - Application listing
- `admin/application.php` - Application details
- `admin/positions.php` - Position management
- `admin/email-templates.php` - Email templates
- `student/dashboard.php`, `student/profile.php`, `student/status.php` - Student pages

