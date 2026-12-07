CREATE DATABASE IF NOT EXISTS sprpta_correspondence CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sprpta_correspondence;

CREATE TABLE departments (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL UNIQUE,
 description VARCHAR(255) NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO departments(name,description) VALUES
('Chairman','Chairman''s office and authority-level correspondence'),
('Director General','Director General''s office and institutional correspondence'),
('Director Operations & Planning','Passenger transport operations, planning and permit matters'),
('Director Admin, Development & Finance','Administration, development, finance and procurement matters');

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(150) NOT NULL,
 username VARCHAR(32) NULL UNIQUE,
 email VARCHAR(150) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('admin','department_head','officer','customer','sender') NOT NULL DEFAULT 'officer',
 sender_position VARCHAR(100) NULL,
 department_id INT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(department_id) REFERENCES departments(id) ON DELETE SET NULL
);

-- Default admin password: password (change immediately after first login)
INSERT INTO users(full_name,email,password_hash,role) VALUES
('System Administrator','admin@sprpta.lk','$2y$12$DITnISlLZsWsswpx/0jUcuPj.ExHYd4wPJpfoTW0/VxWNFMSp.qBW','admin');

CREATE TABLE letters (
 id INT AUTO_INCREMENT PRIMARY KEY,
 reference_no VARCHAR(40) NOT NULL UNIQUE,
 subject VARCHAR(255) NOT NULL,
 sender_name VARCHAR(180) NOT NULL,
 sender_position VARCHAR(100) NULL,
 sender_organization VARCHAR(180) NULL,
 recipient_name VARCHAR(180) NULL,
 sender_address TEXT NULL,
 received_date DATE NOT NULL,
 received_time TIME NULL,
 letter_date DATE NULL,
 category VARCHAR(100) NOT NULL DEFAULT 'General',
 priority ENUM('Low','Normal','High','Urgent') NOT NULL DEFAULT 'Normal',
 status ENUM('Received','Routed','In Progress','Pending Reply','Completed','Archived') NOT NULL DEFAULT 'Received',
 department_id INT NULL,
 assigned_user_id INT NULL,
 customer_user_id INT NULL,
 due_date DATE NULL,
 description TEXT NULL,
 file_path VARCHAR(255) NULL,
 created_by INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(department_id) REFERENCES departments(id) ON DELETE SET NULL,
 FOREIGN KEY(assigned_user_id) REFERENCES users(id) ON DELETE SET NULL,
 CONSTRAINT fk_letters_customer_user FOREIGN KEY(customer_user_id) REFERENCES users(id) ON DELETE SET NULL,
 FOREIGN KEY(created_by) REFERENCES users(id)
);

CREATE TABLE letter_reference_counters (
 reference_date DATE PRIMARY KEY,
 last_number INT UNSIGNED NOT NULL
);

CREATE TABLE letter_history (
 id INT AUTO_INCREMENT PRIMARY KEY,
 letter_id INT NOT NULL,
 user_id INT NOT NULL,
 event_type VARCHAR(80) NOT NULL,
 note TEXT NULL,
 from_department_id INT NULL,
 to_department_id INT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(letter_id) REFERENCES letters(id) ON DELETE CASCADE,
 FOREIGN KEY(user_id) REFERENCES users(id),
 FOREIGN KEY(from_department_id) REFERENCES departments(id) ON DELETE SET NULL,
 FOREIGN KEY(to_department_id) REFERENCES departments(id) ON DELETE SET NULL
);

CREATE TABLE replies (
 id INT AUTO_INCREMENT PRIMARY KEY,
 letter_id INT NOT NULL,
 reply_reference VARCHAR(80) NULL,
 reply_date DATE NULL,
 reply_method VARCHAR(80) DEFAULT 'Official Letter',
 notes TEXT NULL,
 file_path VARCHAR(255) NULL,
 recorded_by INT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(letter_id) REFERENCES letters(id) ON DELETE CASCADE,
 FOREIGN KEY(recorded_by) REFERENCES users(id)
);

CREATE TABLE activity_logs (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 action VARCHAR(120) NOT NULL,
 details TEXT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id)
);
