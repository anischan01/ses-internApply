CREATE DATABASE IF NOT EXISTS internapply CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE internapply;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS email_template_settings;
DROP TABLE IF EXISTS email_logs;
DROP TABLE IF EXISTS application_document_files;
DROP TABLE IF EXISTS application_documents;
DROP TABLE IF EXISTS application_progress;
DROP TABLE IF EXISTS internship_applications;
DROP TABLE IF EXISTS internship_positions;
DROP TABLE IF EXISTS student_page_settings;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  phone VARCHAR(30) NULL,
  password VARCHAR(255) NULL,
  role ENUM('admin','student') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE internship_positions (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  department VARCHAR(255) NOT NULL,
  description TEXT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  quota INT UNSIGNED NOT NULL DEFAULT 1,
  display_status ENUM('hot_demand','available','not_available') NOT NULL DEFAULT 'available',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE internship_applications (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  internship_position_id BIGINT UNSIGNED NOT NULL,
  status ENUM('Pending','Accepted','Rejected') NOT NULL DEFAULT 'Pending',
  submitted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  target_start_date DATE NULL,
  target_end_date DATE NULL,
  student_course VARCHAR(255) NOT NULL DEFAULT '',
  student_institution VARCHAR(255) NOT NULL DEFAULT '',
  CONSTRAINT fk_application_user FOREIGN KEY (user_id) REFERENCES users(id),
  CONSTRAINT fk_application_position FOREIGN KEY (internship_position_id) REFERENCES internship_positions(id)
) ENGINE=InnoDB;

CREATE TABLE application_documents (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  application_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(255) NOT NULL,
  status ENUM('Pending','Uploaded') NOT NULL DEFAULT 'Pending',
  uploaded_at TIMESTAMP NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_document_application FOREIGN KEY (application_id) REFERENCES internship_applications(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE application_document_files (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  application_document_id BIGINT UNSIGNED NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  stored_name VARCHAR(255) NOT NULL,
  mime_type VARCHAR(150) NOT NULL,
  file_size INT UNSIGNED NOT NULL,
  uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_file_document FOREIGN KEY (application_document_id) REFERENCES application_documents(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE application_progress (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  application_id BIGINT UNSIGNED NOT NULL,
  title VARCHAR(255) NOT NULL,
  sequence_no INT NOT NULL,
  status ENUM('Pending','In Progress','Completed') NOT NULL DEFAULT 'Pending',
  completed_at TIMESTAMP NULL,
  CONSTRAINT fk_progress_application FOREIGN KEY (application_id) REFERENCES internship_applications(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE student_page_settings (
  id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  hero_title VARCHAR(255) NOT NULL,
  hero_subtitle TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE email_logs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  application_id BIGINT UNSIGNED NOT NULL,
  recipient VARCHAR(255) NOT NULL,
  subject VARCHAR(255) NOT NULL,
  body TEXT NOT NULL,
  sent_ok TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_email_application FOREIGN KEY (application_id) REFERENCES internship_applications(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Test admin account: admin@internapply.test / Admin123!
INSERT INTO users (id, name, email, phone, password, role) VALUES
(1, 'InternApply Admin', 'admin@internapply.test', NULL, '$2y$10$MZjONLIb.4f3dGB/4pe2vu0FP91azrUNPA9CU2Edypx.3cP6zj67i', 'admin'),
(2, 'Aina Binti Rahman', 'aina@example.edu.my', '+60123456789', NULL, 'student'),
(3, 'Daniel Lim', 'daniel@example.edu.my', '+60139876543', NULL, 'student');

INSERT INTO internship_positions (id, title, department, description, is_active, quota, display_status) VALUES
(1, 'Software Engineering Intern', 'Product & Engineering', 'Help build and test web features that improve student services. Work with an experienced product team.', 1, 4, 'hot_demand'),
(2, 'UX Design Intern', 'Product Design', 'Support user research, wireframes, and responsive interface design for student-facing services.', 1, 2, 'available'),
(3, 'Data Analyst Intern', 'Operations', 'Prepare reports, explore service data, and help teams make evidence-based improvements.', 1, 3, 'available'),
(4, 'IT Support Intern', 'Technology Services', 'Assist with user support, device setup, and documenting common technical issues.', 0, 2, 'not_available');

INSERT INTO student_page_settings (id, hero_title, hero_subtitle) VALUES
(1, 'Start your career journey here.', 'Explore current internships and apply directly. No account is needed.');

INSERT INTO internship_applications (id, user_id, internship_position_id, status, submitted_at, target_start_date, target_end_date) VALUES
(1, 2, 1, 'Pending', NOW() - INTERVAL 2 DAY, '2027-01-05', '2027-04-05'),
(2, 3, 2, 'Shortlisted', NOW() - INTERVAL 4 DAY, '2027-02-01', '2027-04-15');

INSERT INTO application_documents (application_id, name, status) VALUES
(1, 'Application Documents', 'Pending'),
(2, 'Application Documents', 'Pending');

INSERT INTO application_progress (application_id, title, sequence_no, status, completed_at) VALUES
(1, 'Application Submitted', 1, 'Completed', NOW() - INTERVAL 2 DAY),
(1, 'Application Review', 2, 'In Progress', NULL),
(2, 'Application Submitted', 1, 'Completed', NOW() - INTERVAL 4 DAY),
(2, 'Application Review', 2, 'Completed', NOW() - INTERVAL 3 DAY),
(2, 'Interview', 3, 'In Progress', NULL),
(2, 'Final Decision', 4, 'Pending', NULL);


CREATE TABLE email_template_settings (
  id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
  accepted_subject VARCHAR(255) NOT NULL,
  accepted_body TEXT NOT NULL,
  rejected_subject VARCHAR(255) NOT NULL,
  rejected_body TEXT NOT NULL,
  offer_letter_name VARCHAR(255) NULL,
  offer_letter_stored VARCHAR(255) NULL,
  offer_letter_mime VARCHAR(150) NULL,
  acceptance_form_name VARCHAR(255) NULL,
  acceptance_form_stored VARCHAR(255) NULL,
  acceptance_form_mime VARCHAR(150) NULL,
  institution_feedback_name VARCHAR(255) NULL,
  institution_feedback_stored VARCHAR(255) NULL,
  institution_feedback_mime VARCHAR(150) NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO email_template_settings
(id,accepted_subject,accepted_body,rejected_subject,rejected_body)
VALUES
(1,
'Permohonan Menjalani Latihan Industri di SESOC Legacy Telah Diterima. Tahniah!',
'PERMOHONAN MENJALANI LATIHAN INDUSTRI DI SESOC LEGACY TELAH DITERIMA. TAHNIAH!\n\nSukacita dimaklumkan bahawa saudara/i telah disenarai pendek untuk menjalani latihan industri di organisasi kami.\n\nNAMA PELAJAR : {student_name}\n\nNO TEL PELAJAR : {student_phone}\n\nTARIKH LAPOR DIRI : {report_date}\n\nJURUSAN : {student_course}\n\nINSTITUSI : {student_institution}\n\nDisertakan lampiran untuk rujukan pelajar:\n- SURAT TAWARAN LATIHAN INDUSTRI DARI SESOC LEGACY\n- BORANG JAWAPAN PENGESAHAN PENERIMAAN MENJALANI LATIHAN INDUSTRI DI SESOC LEGACY\n- BORANG MAKLUM BALAS DARI INSTITUSI\n\nSekiranya saudara/i menerima tawaran ini, saudara/i dikehendaki melengkapkan Borang Jawapan seperti yang dilampirkan dan dikembalikan kepada pihak syarikat dalam tempoh 15 hari dari surat tawaran ini dikeluarkan melalui emel careers.sesoclegacy@gmail.com.\n\nSila maklumkan sekiranya saudara/i memerlukan kemudahan asrama atau tidak kepada Penyelia Latihan Industri.\n\n- Pendaftaran asrama sepanjang tempoh latihan industri (ONE-OFF PAYMENT): Asrama Perempuan RM70 / Asrama Lelaki RM50.\n- Bil utiliti yang merangkumi bil api dan bil air adalah mengikut bil semasa dan akan dibayar bersama oleh penghuni asrama secara bulanan. Ketua asrama akan maklumkan.\n- Tarikh masuk asrama adalah 1 HARI sebelum tarikh lapor diri. Sekiranya memerlukan asrama WAJIB maklumkan awal untuk tempahan tempat sebelum penuh.\n\nSaudara/i akan ditempatkan di bawah seliaan EN AMIRUL ARIF BIN A RENZI (PENOLONG PENGURUS). Sebarang pertanyaan boleh hubungi penyelia di talian +60 11 3525 1719. Harap maklum.\n\nSekian, terima kasih.\n\nSMART EDUCATION SOCIETY\nSESOC LEGACY [PG0576768-A]\nUNIT PENYELARASAN LATIHAN INDUSTRI 2026\n\nNO TEL: +60 11 2672 5795\nLOKASI: NO 34 JALAN MPK 4, KEPAYANG COMMERCE SQUARE, 70300 SEREMBAN, NEGERI SEMBILAN\n\nLAMAN RUJUKAN: https://www.sesoc.com.my\nFACEBOOK: https://www.facebook.com/smarteducationsocietyofficial\nTIKTOK: https://www.tiktok.com/@smartedusocietyofficial\nINSTAGRAM: https://www.instagram.com/smarteducationsocietyofficial',
'Keputusan Permohonan Latihan Industri - {position_title}',
'Assalamualaikum dan salam sejahtera {student_name},\n\nDukacita dimaklumkan bahawa permohonan anda bagi jawatan {position_title} tidak berjaya.\n\nTerima kasih atas minat anda.\nUnit Latihan Industri')
ON DUPLICATE KEY UPDATE id=id;
