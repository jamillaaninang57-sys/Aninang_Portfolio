-- Dynamic Portfolio Website - Final Project
-- Import in phpMyAdmin (Import tab). This DROPS and recreates the tables.

CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;

DROP TABLE IF EXISTS profile_items;
DROP TABLE IF EXISTS resume;
DROP TABLE IF EXISTS certifications;
DROP TABLE IF EXISTS project_files;
DROP TABLE IF EXISTS projects;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS experience;
DROP TABLE IF EXISTS skills;
DROP TABLE IF EXISTS personal_info;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE personal_info (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  job_title VARCHAR(100) NOT NULL DEFAULT '',
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(30) DEFAULT NULL,
  birthdate DATE DEFAULT NULL,
  address VARCHAR(255) DEFAULT NULL,
  about_me TEXT,
  home_intro TEXT DEFAULT NULL,
  photo VARCHAR(255) DEFAULT NULL,
  about_photo VARCHAR(255) DEFAULT NULL,
  resume_photo VARCHAR(255) DEFAULT NULL,
  admin_photo VARCHAR(255) DEFAULT NULL,
  resume_summary TEXT DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE skills (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  skill_name VARCHAR(100) NOT NULL,
  category VARCHAR(50) NOT NULL DEFAULT 'General',
  proficiency INT NOT NULL DEFAULT 50
) ENGINE=InnoDB;

CREATE TABLE experience (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  entry_type ENUM('Work','Education') NOT NULL DEFAULT 'Work',
  title VARCHAR(100) NOT NULL,
  organization VARCHAR(150) NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE DEFAULT NULL,
  description TEXT
) ENGINE=InnoDB;

CREATE TABLE services (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(100) NOT NULL,
  description TEXT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE projects (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  description TEXT NOT NULL,
  problem TEXT DEFAULT NULL,
  tech_used VARCHAR(255) DEFAULT NULL,
  project_link VARCHAR(255) DEFAULT NULL,
  project_date DATE DEFAULT NULL,
  image VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE project_files (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  project_id INT NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE certifications (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  issuer VARCHAR(150) NOT NULL,
  date_issued DATE DEFAULT NULL,
  credential_url VARCHAR(255) DEFAULT NULL,
  file_path VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE profile_items (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  section VARCHAR(30) NOT NULL,
  title VARCHAR(150) NOT NULL DEFAULT '',
  body TEXT DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  photo VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE resume (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  original_name VARCHAR(255) NOT NULL,
  file_path VARCHAR(255) NOT NULL,
  uploaded_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- The ONE admin user (username: Jamilla Aninang / password: Jam12345) - the password is stored as a hash made with password_hash()
INSERT INTO users (username, password) VALUES
('Jamilla Aninang', '$2y$10$VfXX5d4xYYy22Pa9DIKyFus2XFbk3ffeFXj4/5zhCzVMXjbROI8FO');

-- Content for Jamilla (edit or delete anything from the dashboard)
INSERT INTO personal_info (full_name, job_title, email, phone, birthdate, address, about_me, home_intro, photo, about_photo, resume_photo, admin_photo, resume_summary) VALUES
('Jamilla Aninang', 'BSIT Student', 'jamillaaninang57@gmail.com', '09772807166', NULL, 'Zone 1, Guilid2x, Palsong, Bula, Camarines Sur',
'Hi, I''m Jamilla Aninang, a BSIT student at Camarines Sur Polytechnic Colleges from Palsong, Bula, Camarines Sur. I''m responsible, adaptable and always willing to learn, and I''m happy working on my own or with a team. I graduated Senior High School with Honors and passed the TESDA Computer Systems Servicing NC II assessment.

When I''m not studying, you''ll find me watching anime, listening to music or eating something good. This portfolio keeps my resume, certificates and class activities in one place, and I can build simple websites for you too.',
'Hi! I am Jamilla, a BSIT student from Bula, Camarines Sur who loves anime, good music and even better food. This website is my little corner of the internet where I keep everything about me in one place: my resume, my certificates, my skills and the class activities I have built. I can also build simple websites for you, so feel free to look around. And yes, even if coding and I are not exactly best friends, I am doing my best.',
'assets/profile.jpg', 'assets/about.jpg', 'assets/formal.jpg', 'assets/admin-profile.jpg',
'A motivated and responsible college student seeking opportunities to develop professional skills and gain valuable work experience. Willing to learn, adaptable to new environments, and capable of working independently or as part of a team. Committed to completing tasks efficiently and contributing positively to an organization.');

INSERT INTO skills (skill_name, category, proficiency) VALUES
('Computer Literacy', 'Computer', 85),
('Basic Microsoft Excel', 'Computer', 70),
('Microsoft Word and PowerPoint', 'Computer', 85),
('Computer Systems Servicing (CSS NC II)', 'Computer', 80),
('Communication Skills', 'Soft Skills', 85),
('Teamwork', 'Soft Skills', 90),
('Time Management', 'Soft Skills', 80),
('Adaptability and Willingness to Learn', 'Soft Skills', 90);

INSERT INTO experience (entry_type, title, organization, start_date, end_date, description) VALUES
('Education', 'Primary Education', 'Bula South Central School', '2016-06-01', '2017-03-31', 'Palsong, Bula, Camarines Sur'),
('Education', 'Secondary Education', 'Palsong National High School', '2022-06-01', '2023-03-31', 'Palsong, Bula, Camarines Sur'),
('Education', 'Bachelor of Science in Information Technology (BSIT)', 'Camarines Sur Polytechnic Colleges', '2024-06-01', NULL, ''),
('Work', 'Student / Academic Project Experience', 'School activities and projects', '2024-06-01', NULL, 'Completed individual and group academic projects. Collaborated with classmates on school activities. Prepared reports and presentations.');

INSERT INTO services (title, description) VALUES
('Simple Website Design', 'I build simple, clean and mobile-friendly websites, like one-page sites, small business pages and school or event pages.'),
('Personal Portfolio Website', 'A portfolio like this one: your about, skills, resume, certificates and projects in one pretty site, with a login page so you can update it yourself.'),
('Website Updates and Edits', 'Already have a simple website? I can change the text, photos, colors and pages for you.');

INSERT INTO profile_items (section, title, body, sort_order, photo) VALUES
('hobbies', 'Watching Anime', '', 1, NULL),
('hobbies', 'Listening to Music', '', 2, NULL),
('hobbies', 'Playing ML', '', 3, NULL),
('travel', 'Japan', NULL, 1, NULL),
('travel', 'Switzerland', NULL, 2, NULL),
('travel', 'Korea', NULL, 3, NULL),
('cert_showcase', '', NULL, 1, NULL),
('bag', 'Claude AI', 'My AI helper for ideas, writing and coding help.', 1, NULL),
('bag', 'DeepSeek', 'Another AI I use for quick answers and code.', 2, NULL),
('bag', 'Visual Studio Code', 'Where I write my HTML, CSS and PHP.', 3, NULL),
('bag', 'Google Drive', 'Where I keep and share my files.', 4, NULL),
('bag', 'Google Docs', 'For my reports and school papers.', 5, NULL),
('bag', 'Canva', 'For designs, posters and presentations.', 6, NULL),
('bag', 'Pinterest', 'For design and aesthetic inspiration.', 7, NULL),
('bag', 'CapCut', 'For editing videos.', 8, NULL),
('bag', 'XAMPP', 'Runs my PHP projects on my computer.', 9, NULL),
('bag', 'phpMyAdmin', 'Manages the database of my website.', 10, NULL),
('bag', 'Microsoft Word', 'For documents and school papers.', 11, NULL),
('bag', 'Microsoft PowerPoint', 'For class presentations.', 12, NULL),
('bag', 'Google Chrome', 'For testing how my pages look.', 13, NULL),
('bag', 'Balsamiq', 'For sketching website layouts before I build them.', 14, NULL),
('food', 'Anything delicious', 'Food is always the answer.', 1, NULL),
('food', 'Sweet treats', 'Dessert is never optional.', 2, NULL),
('food', 'Shared meals', 'Always better with family and friends.', 3, NULL),
('dream', 'Work abroad', NULL, 1, NULL),
('dream', 'Travel the world', NULL, 2, NULL),
('dream', 'Give my family everything they want', NULL, 3, NULL),
('fun', 'I hate coding', 'Yes, I am a BSIT student and I hate coding. Plot twist!', 1, NULL),
('fun', 'Food first', 'I cannot think straight until I have eaten. Hungry Jamilla is not a happy Jamilla.', 2, NULL),
('fun', 'Just one more episode', 'Every anime night starts with one more episode and ends at 3 AM.', 3, NULL),
('achievement', 'Graduated with Honors', 'Senior High School (2022-2023)', 1, NULL),
('achievement', 'Passed TESDA Computer Systems Servicing NC II (CSS NC II) Assessment', NULL, 2, NULL),
('reference', 'Rodolfo Magtarayo', 'Teacher II / SHS ICT Coordinator · 09063010483 · magtarayo@yahoo.com', 1, NULL);

INSERT INTO certifications (title, issuer, date_issued, credential_url, file_path) VALUES
('Computer Systems Servicing NC II (CSS NC II)', 'TESDA NC II Training - 2023 · Passed Competency Assessment', NULL, NULL, NULL),
('Certificate of Merit: With Honors (1st Semester, SY 2023-2024)', 'Palsong National High School', '2024-03-11', NULL, 'uploads/certificates/merit-1st-sem-2023-2024.jpg'),
('Academic Excellence Award: With Honors, Grade 11 CSS (1st Quarter, SY 2022-2023)', 'Palsong National High School', '2022-12-07', NULL, 'uploads/certificates/academic-excellence-grade11.jpg'),
('Certificate of Merit: Top 8, Grade 10 Sepagan (2nd Quarter, SY 2021-2022)', 'Palsong National High School', '2022-03-07', NULL, 'uploads/certificates/top8-grade10.jpg'),
('Certificate of Merit: Top 7, Grade 10 Sepagan (1st Quarter, SY 2021-2022)', 'Palsong National High School', NULL, NULL, 'uploads/certificates/top7-grade10.jpg'),
('Certificate of Merit: With Honors (1st Quarter Recognition)', 'Palsong National High School', NULL, NULL, 'uploads/certificates/merit-1st-quarter.jpg'),
('Certificate of Merit: Outstanding Academic Performance (3rd Quarter)', 'Palsong National High School', NULL, NULL, 'uploads/certificates/merit-3rd-quarter.jpg'),
('Certificate of Merit: Outstanding Academic Performance, With Honors', 'Palsong National High School', NULL, NULL, 'uploads/certificates/merit-with-honors.jpg'),
('Outstanding Academic Excellence Award: With Honors', 'Palsong National High School', NULL, NULL, 'uploads/certificates/outstanding-academic-excellence.jpg'),
('Certificate of Recognition: 9th Class Honor, Grade 8 (4th Quarter, SY 2019-2020)', 'Balaogan National High School', '2020-04-20', NULL, 'uploads/certificates/recognition-9th-apr-2020.jpg'),
('Certificate of Recognition: 10th Class Honor (3rd Quarter, SY 2019-2020)', 'Balaogan National High School', NULL, NULL, 'uploads/certificates/recognition-10th-class-honor.jpg'),
('Certificate of Recognition: 9th Class Honor, Grade 8 (Nov 2019)', 'Balaogan National High School', '2019-11-14', NULL, 'uploads/certificates/recognition-9th-nov-2019.jpg'),
('Certificate of Recognition: 7th Class Honor (1st Quarter, SY 2019-2020)', 'Balaogan National High School', NULL, NULL, 'uploads/certificates/recognition-7th-class-honor.jpg');

INSERT INTO resume (original_name, file_path) VALUES
('Aninang_Resume.pdf', 'uploads/resume/Aninang_Resume.pdf');
