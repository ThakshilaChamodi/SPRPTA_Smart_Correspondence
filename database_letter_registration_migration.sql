USE sprpta_correspondence;

ALTER TABLE letters
 ADD COLUMN recipient_name VARCHAR(180) NULL AFTER sender_organization;

CREATE TABLE letter_reference_counters (
 reference_date DATE PRIMARY KEY,
 last_number INT UNSIGNED NOT NULL
);
