USE sprpta_correspondence;

ALTER TABLE users
 MODIFY role ENUM('admin','department_head','officer','customer') NOT NULL DEFAULT 'officer';

ALTER TABLE letters
 ADD COLUMN customer_user_id INT NULL AFTER assigned_user_id,
 ADD INDEX idx_letters_customer_user_id (customer_user_id),
 ADD CONSTRAINT fk_letters_customer_user
   FOREIGN KEY (customer_user_id) REFERENCES users(id) ON DELETE SET NULL;
