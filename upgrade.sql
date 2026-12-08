-- UPGRADE for an EXISTING portfolio_db (keeps all your data).
-- phpMyAdmin > select portfolio_db > Import this file.
-- Works on XAMPP (MariaDB). Run it only once is fine; running again is safe.

USE portfolio_db;

ALTER TABLE projects       ADD COLUMN IF NOT EXISTS problem   TEXT         DEFAULT NULL AFTER description;
ALTER TABLE certifications ADD COLUMN IF NOT EXISTS file_path VARCHAR(255) DEFAULT NULL;

CREATE TABLE IF NOT EXISTS project_files (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  project_id INT NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB;

ALTER TABLE certifications MODIFY date_issued DATE DEFAULT NULL;

CREATE TABLE IF NOT EXISTS profile_items (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  section VARCHAR(30) NOT NULL,
  title VARCHAR(150) NOT NULL,
  body TEXT DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

ALTER TABLE personal_info ADD COLUMN IF NOT EXISTS home_intro TEXT DEFAULT NULL;
ALTER TABLE profile_items ADD COLUMN IF NOT EXISTS photo VARCHAR(255) DEFAULT NULL;
