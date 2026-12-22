<?php

$page = $page ?? (string)($_GET['page'] ?? 'home');
$admin = admin_user($pdo);

if ($page === 'logout' && $method === 'GET') {
    // Keep logout form-backed and CSRF protected.
    require_admin($pdo);
    render_header('Log out', $admin);
    require __DIR__ . '/views/logout.php';
    render_footer();
    exit;
}

if ($page === 'login') {
    if ($admin) redirect('admin');
    render_header('Admin login');
    require __DIR__ . '/views/login.php';
    render_footer();
    exit;
}

if ($page === 'home') {
    $settings = $pdo->query('SELECT * FROM student_page_settings WHERE id=1')->fetch() ?: ['hero_title' => 'Start your career journey here.', 'hero_subtitle' => 'Explore current internships and apply directly. No account is needed.'];
    $positions = $pdo->query('SELECT p.*,COUNT(a.id) application_count FROM internship_positions p LEFT JOIN internship_applications a ON a.internship_position_id=p.id GROUP BY p.id ORDER BY CASE WHEN p.is_active=1 AND p.display_status=\'hot_demand\' THEN 0 WHEN p.is_active=1 AND p.display_status<>\'not_available\' THEN 1 ELSE 2 END,p.created_at DESC')->fetchAll();
    $hotPositions = array_values(array_filter($positions, fn($position) => (int)$position['is_active'] === 1 && $position['display_status'] === 'hot_demand'));
    $otherPositions = array_values(array_filter($positions, fn($position) => !((int)$position['is_active'] === 1 && $position['display_status'] === 'hot_demand')));
    render_header('Peluang Latihan Industri', $admin);
    require __DIR__ . '/views/home.php';
    render_footer();
    exit;
}

if ($page === 'apply') {
    $id = filter_var($_GET['position'] ?? null, FILTER_VALIDATE_INT);
    $statement = $pdo->prepare('SELECT p.*,COUNT(a.id) application_count FROM internship_positions p LEFT JOIN internship_applications a ON a.internship_position_id=p.id WHERE p.id=? GROUP BY p.id');
    $statement->execute([$id ?: 0]);
    $position = $statement->fetch();
    if (!$position || !(int)$position['is_active'] || $position['display_status'] === 'not_available' || (int)$position['application_count'] >= (int)$position['quota']) {
        flash('error', 'Pilih jawatan yang masih terbuka.');
        redirect('home');
    }
    render_header('Permohonan Latihan Industri', $admin);
    require __DIR__ . '/views/apply.php';
    render_footer();
    exit;
}

if ($page === 'submitted') {
    $reference = (string)($_GET['ref'] ?? '');
    render_header('Application submitted', $admin);
    require __DIR__ . '/views/submitted.php';
    render_footer();
    exit;
}

if ($page === 'track' || $page === 'student_dashboard') {
    $tracked = null;
    $applicationId = (int)($_SESSION['track_app_id'] ?? 0);
    if ($applicationId) {
        $tracked = find_application($pdo, $applicationId);
        if (!$tracked) unset($_SESSION['track_app_id']);
    }
    if ($tracked) {
        $docsQ = $pdo->prepare('SELECT * FROM application_documents WHERE application_id=? ORDER BY id');
        $docsQ->execute([$applicationId]);
        $documents = $docsQ->fetchAll();
        $progressQ = $pdo->prepare('SELECT * FROM application_progress WHERE application_id=? ORDER BY sequence_no');
        $progressQ->execute([$applicationId]);
        $progress = $progressQ->fetchAll();
        $filesQ = $pdo->prepare('SELECT f.*,d.name document_name FROM application_document_files f JOIN application_documents d ON d.id=f.application_document_id WHERE d.application_id=? ORDER BY f.uploaded_at DESC');
        $filesQ->execute([$applicationId]);
        $files = $filesQ->fetchAll();
    }
    render_header($page === 'student_dashboard' ? 'Dashboard Pelajar' : 'Jejak permohonan', $admin);
    require __DIR__ . '/views/track.php';
    render_footer();
    exit;
}

if ($page === 'student_profile') {
    $applicationId = (int)($_SESSION['track_app_id'] ?? 0);
    $student = $applicationId ? find_application($pdo, $applicationId) : null;
    if (!$student) redirect('track');
    render_header('Profil Saya', $admin);
    require __DIR__ . '/views/student-profile.php';
    render_footer();
    exit;
}

if ($page === 'student_status') {
    $applicationId = (int)($_SESSION['track_app_id'] ?? 0);
    $tracked = $applicationId ? find_application($pdo, $applicationId) : null;
    if (!$tracked) {
        render_header('Status Permohonan', $admin);
        echo '<div class="card border-0 shadow-sm p-4"><h1 class="h4 fw-bold">Status Permohonan</h1><p class="text-secondary mb-0">Maklumat e-mel anda telah dikaitkan dengan permohonan semasa dihantar. Untuk melihat status, sila gunakan pelayar dan peranti yang sama seperti semasa menghantar permohonan. Jika anda belum membuat permohonan, sila hantar permohonan terlebih dahulu.</p><a class="btn btn-primary mt-3 align-self-start" href="' . h(url('home')) . '">Kembali ke halaman utama</a></div>';
        render_footer();
        exit;
    }
    $progressQ = $pdo->prepare('SELECT * FROM application_progress WHERE application_id=? ORDER BY sequence_no');
    $progressQ->execute([$applicationId]);
    $progress = $progressQ->fetchAll();
    render_header('Status Permohonan', $admin);
    require __DIR__ . '/views/student-status.php';
    render_footer();
    exit;
}

if ($page === 'admin') {
    $admin = require_admin($pdo);
    $stats = $pdo->query("SELECT (SELECT COUNT(*) FROM users WHERE role='student') students,(SELECT COUNT(*) FROM internship_applications) applications,(SELECT COUNT(*) FROM internship_applications WHERE status IN ('Pending','Under Review')) pending,(SELECT COUNT(*) FROM internship_positions WHERE is_active=1) positions")->fetch();
    $recent = $pdo->query('SELECT a.id,a.status,a.submitted_at,u.name student_name,u.email student_email,p.title position_title FROM internship_applications a JOIN users u ON u.id=a.user_id JOIN internship_positions p ON p.id=a.internship_position_id ORDER BY a.submitted_at DESC LIMIT 6')->fetchAll();
    render_header('Admin Dashboard', $admin);
    require __DIR__ . '/views/admin-dashboard.php';
    render_footer();
    exit;
}

if ($page === 'applications') {
    $admin = require_admin($pdo);
    $status = (string)($_GET['status'] ?? '');
    $search = trim((string)($_GET['q'] ?? ''));
    $where = [];
    $values = [];
    if (in_array($status, $knownStatuses, true)) {
        $where[] = 'a.status=?';
        $values[] = $status;
    }
    if ($search !== '') {
        $where[] = '(u.name LIKE ? OR u.email LIKE ? OR p.title LIKE ?)';
        array_push($values, "%$search%", "%$search%", "%$search%");
    }
    $countSql = 'SELECT COUNT(*) FROM internship_applications a JOIN users u ON u.id=a.user_id JOIN internship_positions p ON p.id=a.internship_position_id' . ($where ? ' WHERE ' . implode(' AND ', $where) : '');
    $countStatement = $pdo->prepare($countSql);
    $countStatement->execute($values);
    $totalApplications = (int)$countStatement->fetchColumn();
    $perHalaman = 15;
    $currentHalaman = max(1, (int)($_GET['p'] ?? 1));
    $pages = max(1, (int)ceil($totalApplications / $perHalaman));
    $currentHalaman = min($currentHalaman, $pages);
    $offset = ($currentHalaman - 1) * $perHalaman;
    $sql = 'SELECT a.id,a.status,a.submitted_at,u.name student_name,u.email student_email,u.phone student_phone,p.title position_title,p.department FROM internship_applications a JOIN users u ON u.id=a.user_id JOIN internship_positions p ON p.id=a.internship_position_id' . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY a.submitted_at DESC LIMIT ' . $perHalaman . ' OFFSET ' . $offset;
    $statement = $pdo->prepare($sql);
    $statement->execute($values);
    $applications = $statement->fetchAll();
    render_header('Applications', $admin);
    require __DIR__ . '/views/applications.php';
    render_footer();
    exit;
}

if ($page === 'application') {
    $admin = require_admin($pdo);
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    $application = $id ? find_application($pdo, (int)$id) : null;
    if (!$application) {
        http_response_code(404);
        render_header('Not found', $admin);
        echo '<section class="card"><h1>Permohonan tidak ditemui.</h1><a href="' . h(url('applications')) . '">Kembali</a></section>';
        render_footer();
        exit;
    }
    $docQ = $pdo->prepare('SELECT * FROM application_documents WHERE application_id=? ORDER BY id');
    $docQ->execute([$id]);
    $documents = $docQ->fetchAll();
    $fileQ = $pdo->prepare('SELECT f.*,d.name document_name FROM application_document_files f JOIN application_documents d ON d.id=f.application_document_id WHERE d.application_id=? ORDER BY f.uploaded_at DESC');
    $fileQ->execute([$id]);
    $files = $fileQ->fetchAll();
    $emailQ = $pdo->prepare('SELECT * FROM email_logs WHERE application_id=? ORDER BY created_at DESC');
    $emailQ->execute([$id]);
    $emails = $emailQ->fetchAll();
    render_header('Maklumat permohonan', $admin);
    require __DIR__ . '/views/application-details.php';
    render_footer();
    exit;
}

if ($page === 'email_templates') {
    $admin = require_admin($pdo);
    $emailTemplates = $pdo->query('SELECT * FROM email_template_settings WHERE id=1')->fetch() ?: [
        'accepted_subject' => 'Permohonan Menjalani Latihan Industri di SESOC Legacy Telah Diterima. Tahniah!',
        'accepted_body' => default_acceptance_template(),
        'rejected_subject' => 'Keputusan Permohonan Latihan Industri - {position_title}',
        'rejected_body' => "Assalamualaikum dan salam sejahtera {student_name},\n\nDukacita dimaklumkan bahawa permohonan anda bagi jawatan {position_title} tidak berjaya.\n\nTerima kasih atas minat anda.\nUnit Latihan Industri",
        'offer_letter_name' => null,
        'acceptance_form_name' => null,
        'institution_feedback_name' => null,
        'offer_letter_stored' => null,
        'acceptance_form_stored' => null,
        'institution_feedback_stored' => null,
    ];
    render_header('Templat E-mel', $admin);
    require __DIR__ . '/views/email-templates.php';
    render_footer();
    exit;
}

if ($page === 'positions') {
    $admin = require_admin($pdo);
    $settings = $pdo->query('SELECT * FROM student_page_settings WHERE id=1')->fetch() ?: ['hero_title' => 'Start your career journey here.', 'hero_subtitle' => 'Explore current internships and apply directly. No account is needed.'];
    $positions = $pdo->query('SELECT p.*,COUNT(a.id) application_count FROM internship_positions p LEFT JOIN internship_applications a ON a.internship_position_id=p.id GROUP BY p.id ORDER BY p.id DESC')->fetchAll();
    render_header('Manage positions', $admin);
    require __DIR__ . '/views/positions.php';
    render_footer();
    exit;
}

if ($page === 'download') {
    $admin = require_admin($pdo);
    $applicationId = (int)($_GET['id'] ?? 0);
    $fileId = (int)($_GET['file'] ?? 0);
    $statement = $pdo->prepare('SELECT f.* FROM application_document_files f JOIN application_documents d ON d.id=f.application_document_id WHERE f.id=? AND d.application_id=?');
    $statement->execute([$fileId, $applicationId]);
    $file = $statement->fetch();
    $path = $file ? UPLOAD_DIR . '/' . $file['stored_name'] : '';
    if (!$file || !is_file($path)) {
        http_response_code(404);
        exit('Fail tidak ditemui.');
    }
    header('Content-Type: ' . $file['mime_type']);
    header('Content-Length: ' . filesize($path));
    header('Content-Disposition: attachment; filename="' . rawurlencode($file['original_name']) . '"');
    readfile($path);
    exit;
}

http_response_code(404);
render_header('Halaman not found', $admin);
echo '<section class="card"><h1>Halaman tidak ditemui.</h1><a class="button" href="' . h(url('home')) . '">Kembali ke utama</a></section>';
render_footer();
