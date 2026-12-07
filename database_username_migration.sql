USE sprpta_correspondence;

ALTER TABLE users
 ADD COLUMN username VARCHAR(32) NULL AFTER full_name,
 ADD UNIQUE KEY uq_users_username (username);
