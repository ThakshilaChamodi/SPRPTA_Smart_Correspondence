USE sprpta_correspondence;

ALTER TABLE letters
 ADD COLUMN sender_position VARCHAR(100) NULL AFTER sender_name;
