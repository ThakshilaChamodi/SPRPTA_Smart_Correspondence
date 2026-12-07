USE sprpta_correspondence;

ALTER TABLE users
 MODIFY role ENUM('admin','department_head','officer','customer','sender') NOT NULL DEFAULT 'officer',
 ADD COLUMN sender_position VARCHAR(100) NULL AFTER role;

UPDATE letters
 SET sender_position='Director (Admin, Development & Financial)'
 WHERE sender_position='Director (Admin, Development & Finance)';
