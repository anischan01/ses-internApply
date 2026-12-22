<?php

if ($method === 'POST') {
    verify_csrf();
    $action = (string)($_POST['action'] ?? '');
    try {
        if ($action === 'login') {
            $email = filter_var(trim((string)($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
            $password = (string)($_POST['password'] ?? '');
            $statement = $pdo->prepare("SELECT id,password,role FROM users WHERE email=? AND role='admin'");
            $statement->execute([$email ?: '']);
            $user = $statement->fetch();
            if (!$user || !$user['password'] || !password_verify($password, $user['password'])) {
                flash('error', 'Email atau kata laluan admin tidak betul.');
                redirect('login');
            }
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int)$user['id'];
            redirect('admin');
        }

        if ($action === 'logout') {
            unset($_SESSION['admin_id']);
            session_regenerate_id(true);
            flash('info', 'Anda telah log keluar.');
            redirect('home');
        }

        if ($action === 'apply') {
            $positionId = filter_var($_POST['internship_position_id'] ?? null, FILTER_VALIDATE_INT);
            $positionQuery = $pdo->prepare('SELECT p.*,COUNT(a.id) application_count FROM internship_positions p LEFT JOIN internship_applications a ON a.internship_position_id=p.id WHERE p.id=? GROUP BY p.id');
            $positionQuery->execute([$positionId ?: 0]);
            $position = $positionQuery->fetch();
            if (!$position || !(int)$position['is_active'] || $position['display_status'] === 'not_available' || (int)$position['application_count'] >= (int)$position['quota']) {
                throw new RuntimeException('Jawatan ini tidak lagi menerima permohonan.');
            }
            $name = trim((string)($_POST['name'] ?? ''));
            $email = filter_var(trim((string)($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
            $phone = trim((string)($_POST['phone'] ?? ''));
            $course = trim((string)($_POST['course'] ?? ''));
            $institution = trim((string)($_POST['institution'] ?? ''));
            if ($name === '' || mb_strlen($name) > 255 || !$email || $phone === '' || mb_strlen($phone) > 30 || $course === '' || mb_strlen($course) > 255 || $institution === '' || mb_strlen($institution) > 255) {
                throw new RuntimeException('Sila lengkapkan nama, e-mel, nombor telefon, jurusan dan institusi.');
            }
            $start = trim((string)($_POST['target_start_date'] ?? ''));
            $end = trim((string)($_POST['target_end_date'] ?? '')) ?: null;
            $today = date('Y-m-d');
            if (!$start || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $start) || $start < $today || !checkdate((int)substr($start, 5, 2), (int)substr($start, 8, 2), (int)substr($start, 0, 4))) throw new RuntimeException('Sila pilih tarikh mula latihan industri yang sah.');
            if ($end && (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $end) || !$start || $end <= $start)) throw new RuntimeException('Tarikh tamat mesti selepas tarikh mula.');
            $existing = $pdo->prepare('SELECT id,role FROM users WHERE email=?');
            $existing->execute([$email]);
            $student = $existing->fetch();
            if ($student && $student['role'] !== 'student') throw new RuntimeException('E-mel ini telah digunakan oleh akaun admin.');

            $pdo->beginTransaction();
            if ($student) {
                $studentId = (int)$student['id'];
                $pdo->prepare('UPDATE users SET name=?,phone=? WHERE id=?')->execute([$name, $phone, $studentId]);
            } else {
                $pdo->prepare("INSERT INTO users (name,email,phone,role,password) VALUES (?,?,?,'student',NULL)")->execute([$name, $email, $phone]);
                $studentId = (int)$pdo->lastInsertId();
            }
            $pdo->prepare("INSERT INTO internship_applications (user_id,internship_position_id,status,target_start_date,target_end_date,student_course,student_institution) VALUES (?,?,'Pending',?,?,?,?)")
                ->execute([$studentId, (int)$position['id'], $start, $end, $course, $institution]);
            $applicationId = (int)$pdo->lastInsertId();
            $pdo->prepare("INSERT INTO application_documents (application_id,name,status) VALUES (?,'Application Documents','Pending')")->execute([$applicationId]);
            $documentId = (int)$pdo->lastInsertId();
            $pdo->prepare("INSERT INTO application_progress (application_id,title,sequence_no,status,completed_at) VALUES (?, 'Application Submitted',1,'Completed',NOW()),(?, 'Application Review',2,'In Progress',NULL)")
                ->execute([$applicationId, $applicationId]);
            if (!empty($_FILES['documents'])) save_uploads($pdo, $applicationId, $documentId, $_FILES['documents']);
            $pdo->commit();
            // Keep the applicant identified in this browser session for status checks.
            session_regenerate_id(true);
            $_SESSION['track_app_id'] = $applicationId;
            $_SESSION['student_user_id'] = $studentId;
            redirect('submitted');
        }

        if ($action === 'track') {
            throw new RuntimeException('Sila gunakan butang Status Permohonan pada pelayar yang sama selepas menghantar permohonan.');
        }

        if ($action === 'track_upload') {
            $applicationId = (int)($_SESSION['track_app_id'] ?? 0);
            $documentId = filter_var($_POST['document_id'] ?? null, FILTER_VALIDATE_INT);
            $documentCheck = $pdo->prepare('SELECT id FROM application_documents WHERE id=? AND application_id=?');
            $documentCheck->execute([$documentId ?: 0, $applicationId]);
            if (!$applicationId || !$documentCheck->fetchColumn()) throw new RuntimeException('Sesi semakan tidak sah. Sila buka semula status permohonan.');
            save_uploads($pdo, $applicationId, (int)$documentId, $_FILES['files'] ?? []);
            flash('success', 'Dokumen berjaya dimuat naik.');
            redirect('track');
        }

        if ($action === 'track_delete_file') {
            $applicationId = (int)($_SESSION['track_app_id'] ?? 0);
            $fileId = filter_var($_POST['file_id'] ?? null, FILTER_VALIDATE_INT);
            $statement = $pdo->prepare('SELECT f.id,f.stored_name,f.application_document_id FROM application_document_files f JOIN application_documents d ON d.id=f.application_document_id WHERE f.id=? AND d.application_id=?');
            $statement->execute([$fileId ?: 0, $applicationId]);
            $file = $statement->fetch();
            if (!$applicationId || !$file) throw new RuntimeException('Fail tidak ditemui untuk permohonan ini.');
            $pdo->prepare('DELETE FROM application_document_files WHERE id=?')->execute([$fileId]);
            $path = UPLOAD_DIR . '/' . basename($file['stored_name']);
            if (is_file($path)) unlink($path);
            $remaining = $pdo->prepare('SELECT COUNT(*) FROM application_document_files WHERE application_document_id=?');
            $remaining->execute([$file['application_document_id']]);
            $count = (int)$remaining->fetchColumn();
            $pdo->prepare('UPDATE application_documents SET status=?,uploaded_at=? WHERE id=?')->execute([$count ? 'Uploaded' : 'Pending', $count ? date('Y-m-d H:i:s') : null, $file['application_document_id']]);
            flash('success', 'Fail berjaya dipadam.');
            redirect('track');
        }

        if ($action === 'track_forget') {
            unset($_SESSION['track_app_id'], $_SESSION['student_user_id']);
            redirect('track');
        }

        if ($action === 'profile_update') {
            $applicationId = (int)($_SESSION['track_app_id'] ?? 0);
            $application = $applicationId ? find_application($pdo, $applicationId) : null;
            if (!$application) throw new RuntimeException('Sahkan permohonan dahulu sebelum mengemas kini profil.');
            $name = trim((string)($_POST['name'] ?? ''));
            $email = filter_var(trim((string)($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL);
            $phone = trim((string)($_POST['phone'] ?? ''));
            if ($name === '' || mb_strlen($name) > 255 || !$email || mb_strlen($phone) > 30) throw new
                RuntimeException('Nama, e-mel atau telefon tidak sah.');
            $check = $pdo->prepare('SELECT id FROM users WHERE email=? AND id<>?');
            $check->execute([$email, $application['user_id']]);
            if ($check->fetch()) throw new RuntimeException('E-mel ini sudah digunakan oleh akaun lain.');
            $pdo->prepare("UPDATE users SET name=?,email=?,phone=? WHERE id=? AND role='student'")->execute([$name, $email, $phone, $application['user_id']]);
            flash('success', 'Profil pemohon berjaya dikemas kini.');
            redirect('student_profile');
        }

        if ($action === 'admin_status') {
            require_admin($pdo);
            $id = (int)($_POST['application_id'] ?? 0);
            $status = (string)($_POST['status'] ?? '');
            if (!in_array($status, $knownStatuses, true)) throw new RuntimeException('Status permohonan tidak sah.');
            $pdo->prepare('UPDATE internship_applications SET status=? WHERE id=?')->execute([$status, $id]);
            if (in_array($status, ['Accepted', 'Rejected'], true)) {
                $pdo->prepare("UPDATE application_progress SET status='Completed',completed_at=NOW() WHERE application_id=? AND title IN ('Application Review','Final Decision')")->execute([$id]);
                $pdo->prepare("INSERT INTO application_progress (application_id,title,sequence_no,status,completed_at) SELECT ?, 'Final Decision', COALESCE(MAX(sequence_no),0)+1, 'Completed', NOW() FROM application_progress WHERE application_id=? AND NOT EXISTS (SELECT 1 FROM application_progress WHERE application_id=? AND title='Final Decision')")
                    ->execute([$id, $id, $id]);
            }
            flash('success', 'Status permohonan dikemas kini.');
            redirect('application', ['id' => $id]);
        }

        if ($action === 'admin_upload') {
            require_admin($pdo);
            $id = (int)($_POST['application_id'] ?? 0);
            $name = trim((string)($_POST['document_name'] ?? 'Additional Manager Documents')) ?: 'Additional Manager Documents';
            $document = $pdo->prepare('INSERT INTO application_documents (application_id,name,status) VALUES (?,? ,\'Pending\')');
            $document->execute([$id, mb_substr($name, 0, 255)]);
            $documentId = (int)$pdo->lastInsertId();
            save_uploads($pdo, $id, $documentId, $_FILES['documents'] ?? []);
            flash('success', 'Dokumen admin berjaya dimuat naik.');
            redirect('application', ['id' => $id]);
        }

        if ($action === 'admin_email') {
            require_admin($pdo);
            $id = (int)($_POST['application_id'] ?? 0);
            $application = find_application($pdo, $id);
            if (!$application || !in_array($application['status'], ['Accepted', 'Rejected'], true)) {
                throw new RuntimeException('E-mel keputusan hanya boleh dihantar selepas permohonan diterima atau ditolak.');
            }
            if ($application['status'] === 'Accepted') {
                $templateFiles = $pdo->query('SELECT offer_letter_stored,acceptance_form_stored,institution_feedback_stored FROM email_template_settings WHERE id=1')->fetch() ?: [];
                foreach (['offer_letter_stored' => 'Surat tawaran', 'acceptance_form_stored' => 'Borang jawapan pengesahan', 'institution_feedback_stored' => 'Borang maklum balas institusi'] as $key => $label) {
                    $storedName = $templateFiles[$key] ?? '';
                    if (!$storedName || !is_file(UPLOAD_DIR . '/' . basename((string)$storedName))) {
                        throw new RuntimeException('Sila muat naik dan simpan ketiga-tiga lampiran PDF. Fail belum lengkap: ' . $label . '.');
                    }
                }
            }
            if (mail_decision($pdo, $application)) flash('success', 'E-mel keputusan berjaya dihantar!.');
            else flash('error', 'E-mel tidak dapat dihantar. Semak konfigurasi e-mel pelayan. Percubaan disimpan dalam log.');
            redirect('application', ['id' => $id]);
        }

        if ($action === 'save_email_templates') {
            require_admin($pdo);
            $acceptedSubject = trim((string)($_POST['accepted_subject'] ?? ''));
            $acceptedBody = trim((string)($_POST['accepted_body'] ?? ''));
            $rejectedSubject = trim((string)($_POST['rejected_subject'] ?? ''));
            $rejectedBody = trim((string)($_POST['rejected_body'] ?? ''));
            if ($acceptedSubject === '' || $acceptedBody === '' || $rejectedSubject === '' || $rejectedBody === '') {
                throw new RuntimeException('Sila lengkapkan subjek dan kandungan untuk kedua-dua templat e-mel.');
            }
            if (mb_strlen($acceptedSubject) > 255 || mb_strlen($rejectedSubject) > 255 || mb_strlen($acceptedBody) > 20000 || mb_strlen($rejectedBody) > 10000) {
                throw new RuntimeException('Subjek maksimum 255 aksara. Kandungan penerimaan maksimum 20,000 aksara dan penolakan 10,000 aksara.');
            }

            $current = $pdo->query('SELECT * FROM email_template_settings WHERE id=1')->fetch() ?: [];
            $attachmentFields = [
                'offer_letter' => ['offer_letter_name', 'offer_letter_stored', 'offer_letter_mime'],
                'acceptance_form' => ['acceptance_form_name', 'acceptance_form_stored', 'acceptance_form_mime'],
                'institution_feedback' => ['institution_feedback_name', 'institution_feedback_stored', 'institution_feedback_mime'],
            ];
            $savedFiles = [];
            foreach ($attachmentFields as $inputName => $columns) {
                [$nameColumn, $storedColumn, $mimeColumn] = $columns;
                $original = $current[$nameColumn] ?? null;
                $stored = $current[$storedColumn] ?? null;
                $mime = $current[$mimeColumn] ?? null;

                if (!empty($_POST['remove_' . $inputName])) {
                    if ($stored && is_file(UPLOAD_DIR . '/' . basename($stored))) unlink(UPLOAD_DIR . '/' . basename($stored));
                    $original = $stored = $mime = null;
                }

                if (!empty($_FILES[$inputName]['name'])) {
                    $file = $_FILES[$inputName];
                    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                    $detectedMime = $file['error'] === UPLOAD_ERR_OK && is_uploaded_file($file['tmp_name'])
                        ? (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name'])
                        : false;
                    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > MAX_UPLOAD_BYTES || $ext !== 'pdf' || $detectedMime !== 'application/pdf') {
                        throw new RuntimeException('Semua lampiran mestilah PDF yang sah dan maksimum 10 MB setiap satu.');
                    }
                    $newStored = 'template-' . $inputName . '-' . bin2hex(random_bytes(16)) . '.pdf';
                    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $newStored)) {
                        throw new RuntimeException('Lampiran tidak dapat disimpan.');
                    }
                    if ($stored && is_file(UPLOAD_DIR . '/' . basename($stored))) unlink(UPLOAD_DIR . '/' . basename($stored));
                    $stored = $newStored;
                    $original = basename($file['name']);
                    $mime = 'application/pdf';
                }
                $savedFiles[$inputName] = [$original, $stored, $mime];
            }

            $save = $pdo->prepare('INSERT INTO email_template_settings (id,accepted_subject,accepted_body,rejected_subject,rejected_body,offer_letter_name,offer_letter_stored,offer_letter_mime,acceptance_form_name,acceptance_form_stored,acceptance_form_mime,institution_feedback_name,institution_feedback_stored,institution_feedback_mime) VALUES (1,?,?,?,?,?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE accepted_subject=VALUES(accepted_subject),accepted_body=VALUES(accepted_body),rejected_subject=VALUES(rejected_subject),rejected_body=VALUES(rejected_body),offer_letter_name=VALUES(offer_letter_name),offer_letter_stored=VALUES(offer_letter_stored),offer_letter_mime=VALUES(offer_letter_mime),acceptance_form_name=VALUES(acceptance_form_name),acceptance_form_stored=VALUES(acceptance_form_stored),acceptance_form_mime=VALUES(acceptance_form_mime),institution_feedback_name=VALUES(institution_feedback_name),institution_feedback_stored=VALUES(institution_feedback_stored),institution_feedback_mime=VALUES(institution_feedback_mime)');
            $save->execute([
                $acceptedSubject,
                $acceptedBody,
                $rejectedSubject,
                $rejectedBody,
                ...$savedFiles['offer_letter'],
                ...$savedFiles['acceptance_form'],
                ...$savedFiles['institution_feedback']
            ]);
            flash('success', 'Templat e-mel dan semua lampiran berjaya disimpan.');
            redirect('email_templates');
        }

        if ($action === 'page_settings') {
            require_admin($pdo);
            $title = trim((string)($_POST['hero_title'] ?? ''));
            $subtitle = trim((string)($_POST['hero_subtitle'] ?? ''));
            if ($title === '' || mb_strlen($title) > 255 || mb_strlen($subtitle) > 2000) throw new RuntimeException('Tajuk wajib diisi (maksimum 255 aksara); intro maksimum 2,000 aksara.');
            $pdo->prepare('INSERT INTO student_page_settings (id,hero_title,hero_subtitle) VALUES (1,?,?) ON DUPLICATE KEY UPDATE hero_title=VALUES(hero_title),hero_subtitle=VALUES(hero_subtitle)')->execute([$title, $subtitle]);
            flash('success', 'Teks halaman utama dikemas kini.');
            redirect('positions');
        }


        if ($action === 'position_delete') {

            require_admin($pdo);

            $id = (int)($_POST['position_id'] ?? 0);

            if ($id <= 0) {
                throw new RuntimeException('ID jawatan tidak sah.');
            }

            // Check existing applications
            $check = $pdo->prepare(
                'SELECT COUNT(*) FROM internship_applications
        WHERE internship_position_id = ?'
            );

            $check->execute([$id]);

            if ((int)$check->fetchColumn() > 0) {
                throw new RuntimeException(
                    'Jawatan ini mempunyai rekod permohonan. Tidak boleh dipadam.'
                );
            }

            // Delete position
            $delete = $pdo->prepare(
                'DELETE FROM internship_positions WHERE id = ?'
            );

            $delete->execute([$id]);

            if ($delete->rowCount() === 0) {
                throw new RuntimeException('Jawatan tidak ditemui.');
            }

            flash('success', 'Jawatan berjaya dipadam.');
            redirect('positions');
        }


        // UPDATE OR CREATE POSITION
        if ($action === 'position_update' || $action === 'position_create') {

            require_admin($pdo);

            $title = trim((string)($_POST['title'] ?? ''));
            $department = trim((string)($_POST['department'] ?? ''));
            $description = trim((string)($_POST['description'] ?? ''));

            $quota = filter_var(
                $_POST['quota'] ?? null,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 0, 'max_range' => 10000]]
            );

            $display = (string)($_POST['display_status'] ?? 'available');

            if (
                $title === '' ||
                $department === '' ||
                mb_strlen($title) > 255 ||
                mb_strlen($department) > 255 ||
                $quota === false ||
                !in_array($display, ['hot_demand', 'available', 'not_available'], true)
            ) {
                throw new RuntimeException(
                    'Semak nama jawatan, jabatan, kuota dan status.'
                );
            }

            $active = isset($_POST['is_active']) ? 1 : 0;

            if ($action === 'position_create') {

                $pdo->prepare(
                    'INSERT INTO internship_positions
            (title, department, description, is_active, quota, display_status)
            VALUES (?, ?, ?, ?, ?, ?)'
                )->execute([
                    $title,
                    $department,
                    $description,
                    $active,
                    $quota,
                    $display
                ]);
            } else {

                $id = (int)($_POST['position_id'] ?? 0);

                $pdo->prepare(
                    'UPDATE internship_positions
            SET title=?, department=?, description=?,
            is_active=?, quota=?, display_status=?
            WHERE id=?'
                )->execute([
                    $title,
                    $department,
                    $description,
                    $active,
                    $quota,
                    $display,
                    $id
                ]);
            }

            flash('success', 'Jawatan berjaya disimpan.');
            redirect('positions');
        }

        


        throw new RuntimeException('Permintaan tidak dikenali.');
    } catch (Throwable $exception) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        flash('error', $exception instanceof PDOException
            ? 'Operasi database gagal. Sila semak data dan cuba semula.'
            : $exception->getMessage());
        $returnHalaman = (string)($_POST['return_page'] ?? $page);
        $returnId = filter_var($_POST['application_id'] ?? $_POST['position_id'] ?? null, FILTER_VALIDATE_INT);
        redirect($returnHalaman, $returnId ? ['id' => $returnId] : []);
    }
}
