<?php

function h(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function app_base_path(): string
{
    static $basePath;

    if ($basePath !== null) {
        return $basePath;
    }

    $projectDirectory = realpath(__DIR__) ?: __DIR__;
    $documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
    $projectDirectory = str_replace('\\', '/', $projectDirectory);
    $documentRoot = rtrim(str_replace('\\', '/', $documentRoot), '/');

    if ($documentRoot !== '' && stripos($projectDirectory, $documentRoot . '/') === 0) {
        $basePath = '/' . trim(substr($projectDirectory, strlen($documentRoot)), '/');
    } else {
        $basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
        $basePath = preg_replace('~/(admin|student)$~', '', $basePath) ?? $basePath;
    }

    return $basePath === '/' ? '' : $basePath;
}

function url(string $page = 'home', array $params = []): string
{
    $files = [
        'home' => 'index.php',
        'login' => 'login.php',
        'logout' => 'logout.php',
        'apply' => 'apply.php',
        'submitted' => 'submitted.php',
        'track' => 'track.php',
        'admin' => 'admin/dashboard.php',
        'applications' => 'admin/applications.php',
        'application' => 'admin/application.php',
        'positions' => 'admin/positions.php',
        'email_templates' => 'admin/email-templates.php',
        'download' => 'admin/download.php',
        'student_dashboard' => 'student/dashboard.php',
        'student_profile' => 'student/profile.php',
        'student_status' => 'student/status.php',
    ];
    $file = $files[$page] ?? 'index.php';
    $base = app_base_path();
    $target = ($base !== '' ? $base : '') . '/' . $file;
    return $params ? $target . '?' . http_build_query($params) : $target;
}

function redirect(string $page = 'home', array $params = []): never
{
    header('Location: ' . url($page, $params));
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . h(csrf_token()) . '">';
}

function verify_csrf(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        http_response_code(419);
        exit('Borang telah tamat tempoh. Kembali ke halaman dan hantar semula borang tersebut.');
    }
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function take_flash(): ?array
{
    $value = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $value;
}

function admin_user(PDO $pdo): ?array
{
    $id = filter_var($_SESSION['admin_id'] ?? null, FILTER_VALIDATE_INT);
    if (!$id) {
        return null;
    }

    $statement = $pdo->prepare("SELECT id,name,email,role FROM users WHERE id=? AND role='admin'");
    $statement->execute([$id]);
    $user = $statement->fetch();

    return $user ?: null;
}

function require_admin(PDO $pdo): array
{
    $user = admin_user($pdo);
    if (!$user) {
        unset($_SESSION['admin_id']);
        flash('error', 'Log masuk sebagai admin diperlukan.');
        redirect('login');
    }

    return $user;
}

function status_class(string $status): string
{
    return match ($status) {
        'Accepted', 'Completed', 'Uploaded' => 'success',
        'Rejected' => 'danger',
        'Shortlisted', 'In Progress' => 'info',
        'Pending', 'Under Review' => 'warning',
        default => 'muted',
    };
}

function render_header(string $title, ?array $admin = null): void
{
    $flash = take_flash();
    $assetPrefix = app_base_path();
    ?>
    <!doctype html>
    <html lang="ms">
    <head>
      <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="description" content="Portal Permohonan Latihan Industri InternApply">
      <title><?= h($title) ?> · <?= APP_NAME ?></title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
      <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
      <style>
        :root{--purple:#713bb7;--deep:#1f0d30;--paper:#170e24;--ink:#212529;--muted:#6c757d;--line:#e9e4ef}*{box-sizing:border-box}html{min-height:100%;background:#160e24}body{margin:0;min-height:100vh;background:radial-gradient(ellipse at 50% 0,#49305d 0,#231532 46%,#130d1b 100%);color:#fff;font:16px/1.55 system-ui,-apple-system,"Segoe UI",sans-serif}.top{background:rgba(31,13,48,.96);color:white;padding:14px max(20px,calc((100% - 1200px)/2));display:flex;align-items:center;justify-content:space-between;gap:18px;box-shadow:0 2px 10px #0003}.brand{color:white;text-decoration:none;font-size:1.25rem;font-weight:800;display:flex;align-items:center;gap:11px}.brand-mark{display:inline-flex;align-items:center;justify-content:center;width:48px;height:42px;border:2px solid #d8c8eb;border-radius:8px;font-size:.83rem;letter-spacing:.08em}.nav{display:flex;gap:15px;align-items:center;flex-wrap:wrap}.nav a{color:#eee8fa;text-decoration:none;font-size:.94rem}.nav a:hover{color:white;text-decoration:underline}.nav .admin-login-link{background:#fff;color:#351748;padding:8px 14px;border-radius:8px;font-weight:700;text-decoration:none}.nav .admin-login-link:hover{background:#eadff4;color:#351748}.wrap{max-width:1200px;min-height:calc(100vh - 152px);margin:30px auto;padding:0 20px}.hero{border-radius:4px;padding:52px 7%;background:linear-gradient(90deg,rgba(22,8,43,.88),rgba(22,8,43,.56)),linear-gradient(125deg,#38205b,#7947c8 68%,#9e75e8);color:white;box-shadow:0 15px 42px #09051155;min-height:380px;display:flex;flex-direction:column;justify-content:center}.hero h1{max-width:740px;font-size:clamp(2.2rem,5vw,3.6rem);line-height:1.12;margin:10px 0 15px}.hero p{max-width:700px;color:#f0eaff;font-size:1.08rem}.welcome-hero{position:relative;width:100vw;min-height:430px;height:min(78vh,650px);margin-left:calc(50% - 50vw);margin-right:calc(50% - 50vw);margin-top:-1.5rem;background:linear-gradient(90deg,rgba(22,8,43,.82),rgba(22,8,43,.32) 70%),linear-gradient(130deg,#1e1030,#60417a 52%,#180f23);color:#fff;display:flex;align-items:center}.hero-copy{width:100%;max-width:1200px;padding:28px 22px}.hero-copy h1{max-width:780px;font-size:clamp(2.5rem,6vw,5rem);line-height:1.05;font-weight:800}.hero-copy p{max-width:640px;font-size:clamp(1.05rem,2vw,1.35rem);color:rgba(255,255,255,.88)}.eyebrow{text-transform:uppercase;letter-spacing:.12em;color:var(--purple);font-size:.77rem;font-weight:800}.hero .eyebrow{color:#e7d9ff}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(245px,1fr));gap:18px;margin:20px 0}.split{display:grid;grid-template-columns:1.55fr 1fr;gap:18px}.card{background:rgba(255,255,255,.98);color:var(--ink);border:0;border-radius:14px;padding:22px;box-shadow:0 7px 24px #0b071233}.card h2,.card h3{margin-top:0}.narrow{max-width:660px;margin:0 auto}.button{display:inline-block;border:0;border-radius:6px;background:var(--purple);color:white;padding:10px 16px;font:inherit;font-weight:600;text-decoration:none;cursor:pointer}.button:hover{filter:brightness(.94);color:white}.button.light{background:white;color:#6038a9}.button.outline{background:transparent;color:var(--purple);border:1px solid #bca5d8}.button.small{padding:7px 11px;font-size:.9rem}.hero .button.outline{color:white;border-color:#ffffffaa}.actions{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-top:18px}.muted{color:var(--muted)}.field{margin:14px 0}.field label{display:block;font-weight:700;margin-bottom:5px}.field input,.field select,.field textarea,select,input[type=search]{width:100%;padding:10px 11px;border:1px solid #d7d2e1;border-radius:6px;background:#fff;font:inherit;color:inherit}.field textarea{min-height:100px;resize:vertical}.two{display:grid;grid-template-columns:1fr 1fr;gap:0 15px}.tag{display:inline-block;padding:4px 10px;border-radius:20px;background:#eee8f8;color:#5d389e;font-size:.82rem;font-weight:700}.tag.success{background:#e2f5e9;color:#197241}.tag.danger{background:#ffe6e6;color:#a23232}.tag.info{background:#e5efff;color:#285d9d}.tag.warning{background:#fff0cb;color:#886000}.tag.muted{background:#eee;color:#666}.stat{font-size:1.9rem;font-weight:800;color:var(--purple)}.toolbar{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:15px}.table-wrap{overflow:auto}table{border-collapse:collapse;width:100%;background:white;color:var(--ink)}th,td{text-align:left;padding:12px;border-bottom:1px solid #efedf3;vertical-align:top}th{font-size:.8rem;text-transform:uppercase;color:var(--muted);letter-spacing:.04em}.alert{padding:13px 16px;margin:0 0 16px;border-radius:6px;background:#e7f5eb;color:#185d31}.alert.error{background:#fde8e8;color:#8a2626}.alert.info{background:#e8efff;color:#254f91}.steps{display:flex;gap:8px;flex-wrap:wrap}.step{padding:9px 12px;border-radius:6px;background:#f0edf6;flex:1;min-width:135px}.step.active{background:#eee5ff;color:#5b31a5;font-weight:700}.step.done{background:#e3f5e9}.filebox{padding:13px;border:1px dashed #b9adc9;border-radius:6px;background:#faf9fc;margin:8px 0}.footer{text-align:center;padding:18px;color:#eee8fa;background:rgba(25,12,39,.9);font-size:.85rem;border-top:1px solid #ffffff22}.quota{display:flex;justify-content:space-between;background:#f4f0fa;padding:10px;border-radius:6px;margin:12px 0}.quota-box{display:inline-flex;align-items:center;justify-content:space-between;gap:1.25rem;min-width:145px;padding:.5rem .8rem;border:1px solid #e5e7eb;border-radius:.65rem;background:#f8f9fa}.quota-box strong{font-size:1.1rem;color:#212529}.closed-banner{background:#6c757d;color:#fff}.position-tile{transition:transform .2s ease,box-shadow .2s ease}.position-tile:hover{transform:translateY(-3px);box-shadow:0 1rem 2rem #180a2a24!important}.inline{display:inline}.subtle{font-size:.9rem}.position-card{display:flex;flex-direction:column;min-height:100%}.position-card .button{align-self:flex-start;margin-top:auto}.position-list{align-items:stretch}.required{color:#ab2d35}.page-heading{color:#fff}.page-heading p{color:#ddd}@media(max-width:700px){.top{align-items:flex-start;flex-direction:column;padding:15px 18px}.nav{gap:11px}.wrap{margin:20px auto;padding:0 13px}.hero{padding:36px 22px;min-height:340px}.welcome-hero{height:68vh;min-height:500px}.hero-copy{padding:30px}.split,.two{grid-template-columns:1fr}.card{padding:18px}th,td{padding:10px}}
      </style>
      <link rel="stylesheet" href="<?= h($assetPrefix) ?>/assets/css/style.css?v=2">
      <script src="<?= h($assetPrefix) ?>/assets/app.js" defer></script>
    </head>
    <body>
      <header class="top"><a class="brand" href="<?= h(url('home')) ?>"><span class="brand-mark">SES</span><span>InternApply</span></a><nav class="nav" aria-label="Navigasi utama">
        <a href="<?= h(url('home')) ?>">Laman Utama</a>
        <?php if ($admin): ?>
          <a href="<?= h(url('admin')) ?>">Dashboard</a><a href="<?= h(url('applications')) ?>">Permohonan</a><a href="<?= h(url('positions')) ?>">Jawatan</a><a href="<?= h(url('email_templates')) ?>">Templat E-mel</a><a href="<?= h(url('logout')) ?>">Log Keluar</a>
        <?php elseif (!empty($_SESSION['track_app_id'])): ?>
          <a href="<?= h(url('student_profile')) ?>">Profil Saya</a><a href="<?= h(url('student_status')) ?>">Status Permohonan</a><a class="admin-login-link" href="<?= h(url('login')) ?>">Login Admin</a>
        <?php else: ?>
          <a href="<?= h(url('track')) ?>">Status permohonan</a><a href="<?= h(url('login')) ?>">Log masuk Admin</a>
        <?php endif; ?>
      </nav></header>
      <main class="wrap">
      <?php if ($flash): ?><div class="alert <?= h($flash['type']) ?>"><?= h($flash['message']) ?></div><?php endif; ?>
    <?php
}


function render_footer(): void
{
    ?>
    </main>
z
    <footer>
        <div class="wave-container">
            <div class="wave wave-1"></div>
            <div class="wave wave-2"></div>
            <div class="wave wave-3"></div>
            <div class="wave wave-4"></div>
            <div class="interference interference-1"></div>
            <div class="interference interference-2"></div>
            <div class="interference interference-3"></div>
        </div>

        <div class="footer-content-new">
            <div class="footer-grid">

                <!-- Logo -->
                <div class="footer-column footer-logo-section">
                    <div class="footer-logo-row">
                        <div class="footer-logo-left">
                            <img src="assets/logo/SES LOGO RENEW.png"
                                 alt="SES Logo"
                                 class="footer-main-logo">
                        </div>

                        <div class="footer-logo-right">
                            <p class="footer-titleline">Smart Education Society</p>
                            <p class="footer-tagline">Power of Believe</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-column footer-links-column">
                    <h4>Quick Links</h4>

                    <div class="footer-list-grid">
                        <ul class="footer-list">
                            <li><a href="index.php">Home</a></li>
                            <li><a href="about.php">About</a></li>
                            <li><a href="career.php">Career</a></li>
                        </ul>

                        <ul class="footer-list">
                            <li><a href="business.php">Business</a></li>
                            <li><a href="gallery.php">Gallery</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Programs -->
                <div class="footer-column footer-programs-column">
                    <h4>Our Programs</h4>

                    <div class="footer-programs-grid">
                        <ul class="footer-list">
                            <li><a href="https://smtaa.vercel.app/">SMTAA</a></li>
                            <li><a href="https://upkb.my/">TVET</a></li>
                            <li><a href="https://iceps.uitm.edu.my/">UITM</a></li>
                            <li><a href="https://dch.edu.my/">KTEB</a></li>
                        </ul>

                        <ul class="footer-list">
                            <li><a href="https://study.umcced.edu.my/">UM</a></li>
                            <li><a href="https://space.utm.my/">UTM</a></li>
                            <li><a href="https://uic.edu.my/">UIC</a></li>
                            <li><a href="https://dch.edu.my/">KTIS</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Contact -->
                <div class="footer-column footer-contact-column">
                    <h4>Contact Us</h4>

                    <div class="footer-contact-row">
                        <ul class="footer-list footer-contact">
                            <li><i class="fas fa-phone"></i> 011 2672 5795</li>
                            <li><i class="fas fa-envelope"></i> smartsocietysolution@gmail.com</li>
                            <li><i class="fas fa-map-marker-alt"></i> Negeri Sembilan, Malaysia</li>
                        </ul>
                    </div>
                </div>

            </div>

            <!-- Copyright -->
            <div class="footer-bottom">
                <p>© 2026 Smart Education Society. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
    <?php
}


function save_uploads(PDO $pdo, int $applicationId, int $documentId, array $files, int $maxFiles = 10): int
{
    $allowed = ['pdf','doc','docx','jpg','jpeg','png'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $count = 0;
    $total = count($files['name'] ?? []);
    if ($total > $maxFiles) {
        throw new RuntimeException("Maximum {$maxFiles} files allowed.");
    }

    foreach (($files['name'] ?? []) as $index => $original) {
        if (($files['error'][$index] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        if ($files['error'][$index] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('A file could not be uploaded.');
        }
        if ($files['size'][$index] > MAX_UPLOAD_BYTES) {
            throw new RuntimeException('Each file must be 10 MB or smaller.');
        }

        $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed, true)) {
            throw new RuntimeException('Only PDF, Word, JPG, JPEG, and PNG files are allowed.');
        }

        $tmp = $files['tmp_name'][$index];
        $mime = $finfo->file($tmp) ?: 'application/octet-stream';
        $stored = bin2hex(random_bytes(18)) . '.' . $ext;
        $destination = UPLOAD_DIR . '/' . $stored;
        if (!move_uploaded_file($tmp, $destination)) {
            throw new RuntimeException('Could not store uploaded file.');
        }

        $statement = $pdo->prepare('INSERT INTO application_document_files (application_document_id,original_name,stored_name,mime_type,file_size) VALUES (?,?,?,?,?)');
        $statement->execute([$documentId, basename((string)$original), $stored, $mime, (int)$files['size'][$index]]);
        $count++;
    }

    if ($count > 0) {
        $pdo->prepare("UPDATE application_documents SET status='Uploaded',uploaded_at=NOW() WHERE id=? AND application_id=?")
            ->execute([$documentId, $applicationId]);
    }
    return $count;
}

function find_application(PDO $pdo, int $id): ?array
{
    $statement = $pdo->prepare('SELECT a.*,u.name student_name,u.email student_email,u.phone student_phone,p.title position_title,p.department,p.quota,p.display_status,p.is_active FROM internship_applications a JOIN users u ON u.id=a.user_id JOIN internship_positions p ON p.id=a.internship_position_id WHERE a.id=?');
    $statement->execute([$id]);

    return $statement->fetch() ?: null;
}

function default_acceptance_template(): string
{
    return "PERMOHONAN MENJALANI LATIHAN INDUSTRI DI SESOC LEGACY TELAH DITERIMA. TAHNIAH!\n\n" .
        "Sukacita dimaklumkan bahawa saudara/i telah disenarai pendek untuk menjalani latihan industri di organisasi kami.\n\n" .
        "NAMA PELAJAR : {student_name}\n\n" .
        "NO TEL PELAJAR : {student_phone}\n\n" .
        "TARIKH LAPOR DIRI : {report_date}\n\n" .
        "JURUSAN : {student_course}\n\n" .
        "INSTITUSI : {student_institution}\n\n" .
        "Disertakan lampiran untuk rujukan pelajar:\n" .
        "- SURAT TAWARAN LATIHAN INDUSTRI DARI SESOC LEGACY\n" .
        "- BORANG JAWAPAN PENGESAHAN PENERIMAAN MENJALANI LATIHAN INDUSTRI DI SESOC LEGACY\n" .
        "- BORANG MAKLUM BALAS DARI INSTITUSI\n\n" .
        "Sekiranya saudara/i menerima tawaran ini, saudara/i dikehendaki melengkapkan Borang Jawapan seperti yang dilampirkan dan dikembalikan kepada pihak syarikat dalam tempoh 15 hari dari surat tawaran ini dikeluarkan melalui emel careers.sesoclegacy@gmail.com.\n\n" .
        "Sila maklumkan sekiranya saudara/i memerlukan kemudahan asrama atau tidak kepada Penyelia Latihan Industri.\n\n" .
        "- Pendaftaran asrama sepanjang tempoh latihan industri (ONE-OFF PAYMENT): Asrama Perempuan RM70 / Asrama Lelaki RM50.\n" .
        "- Bil utiliti yang merangkumi bil api dan bil air adalah mengikut bil semasa dan akan dibayar bersama oleh penghuni asrama secara bulanan. Ketua asrama akan memaklumkan jumlah bayaran.\n" .
        "- Tarikh masuk asrama adalah 1 hari sebelum tarikh lapor diri. Sekiranya memerlukan asrama, WAJIB maklumkan awal untuk tempahan tempat sebelum penuh.\n\n" .
        "Saudara/i akan ditempatkan di bawah seliaan EN AMIRUL ARIF BIN A RENZI (PENOLONG PENGURUS). Sebarang pertanyaan boleh hubungi penyelia di talian +60 11 3525 1719. Harap maklum.\n\n" .
        "Sekian, terima kasih.\n\n" .
        "SMART EDUCATION SOCIETY\nSESOC LEGACY [PG0576768-A]\nUNIT PENYELARASAN LATIHAN INDUSTRI 2026\n\n" .
        "NO TEL: +60 11 2672 5795\n" .
        "LOKASI: NO 34 JALAN MPK 4, KEPAYANG COMMERCE SQUARE, 70300 SEREMBAN, NEGERI SEMBILAN\n\n" .
        "LAMAN RUJUKAN: https://www.sesoc.com.my\n" .
        "FACEBOOK: https://www.facebook.com/smarteducationsocietyofficial\n" .
        "TIKTOK: https://www.tiktok.com/@smartedusocietyofficial\n" .
        "INSTAGRAM: https://www.instagram.com/smarteducationsocietyofficial";
}

function mail_decision(PDO $pdo, array $application, string $message = '', ?array $attachment = null): bool
{
    $accepted = $application['status'] === 'Accepted';
    $settings = $pdo->query('SELECT * FROM email_template_settings WHERE id=1')->fetch() ?: [];
    $subjectTemplate = $accepted
        ? ($settings['accepted_subject'] ?? 'Permohonan Menjalani Latihan Industri di SESOC Legacy Telah Diterima. Tahniah!')
        : ($settings['rejected_subject'] ?? 'Keputusan Permohonan Latihan Industri - {position_title}');
    $bodyTemplate = $accepted
        ? ($settings['accepted_body'] ?? default_acceptance_template())
        : ($settings['rejected_body'] ?? "Assalamualaikum dan salam sejahtera {student_name},\n\nDukacita dimaklumkan bahawa permohonan anda bagi jawatan {position_title} tidak berjaya.\n\nTerima kasih atas minat anda.\nUnit Latihan Industri SESOC Legacy");

    $reportDate = !empty($application['target_start_date'])
        ? strtoupper(date('d F Y', strtotime((string)$application['target_start_date'])))
        : '-';
    $replacements = [
        '{student_name}' => (string)$application['student_name'],
        '{student_email}' => (string)$application['student_email'],
        '{student_phone}' => (string)($application['student_phone'] ?? '-'),
        '{position_title}' => (string)$application['position_title'],
        '{department}' => (string)$application['department'],
        '{report_date}' => $reportDate,
        '{student_course}' => (string)($application['student_course'] ?? '-'),
        '{student_institution}' => (string)($application['student_institution'] ?? '-'),
    ];
    $subject = strtr((string)$subjectTemplate, $replacements);
    $message = $message !== '' ? $message : strtr((string)$bodyTemplate, $replacements);

    // Attach all saved PDF documents to acceptance emails.
    $attachments = [];
    if ($accepted) {
        foreach ([
            ['offer_letter_stored', 'offer_letter_name', 'offer_letter_mime'],
            ['acceptance_form_stored', 'acceptance_form_name', 'acceptance_form_mime'],
            ['institution_feedback_stored', 'institution_feedback_name', 'institution_feedback_mime'],
        ] as [$storedKey, $nameKey, $mimeKey]) {
            if (!empty($settings[$storedKey])) {
                $storedName = basename((string)$settings[$storedKey]);
                $filePath = UPLOAD_DIR . '/' . $storedName;
                if (is_file($filePath)) {
                    $attachments[] = [
                        'path' => $filePath,
                        'name' => (string)($settings[$nameKey] ?: 'Lampiran.pdf'),
                        'mime' => (string)($settings[$mimeKey] ?: 'application/pdf'),
                    ];
                }
            }
        }
    }
    if ($attachment && !empty($attachment['stored_name'])) {
        $path = UPLOAD_DIR . '/' . basename($attachment['stored_name']);
        if (is_file($path)) $attachments[] = ['path' => $path, 'name' => $attachment['original_name'] ?? 'Lampiran.pdf', 'mime' => $attachment['mime_type'] ?? 'application/pdf'];
    }

    $headers = 'Gmail SMTP via PHPMailer';

    require_once __DIR__ . '/mail_config.php';
    $sent = sendEmail($application['student_email'], $subject, $message, $attachments);

    $log = $pdo->prepare('INSERT INTO email_logs (application_id,recipient,subject,body,sent_ok) VALUES (?,?,?,?,?)');
    $log->execute([$application['id'], $application['student_email'], $subject, $message, $sent ? 1 : 0]);
    return $sent;
}
