-- Import into a newly created, empty database named internapply. This file does not drop tables or seed demo accounts/data.
USE internapply;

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
