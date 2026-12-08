-- Update: Hobbies photos, Resume formal photo, Certificates showcase.
-- SAFE to import: keeps your login, projects, certificates and uploaded photos.
-- phpMyAdmin > click portfolio_db > Import > choose this file.
-- (Needs XAMPP's MariaDB. It is safe to import more than once.)
USE portfolio_db;

-- 1) Resume formal photo (separate from the other pictures)
ALTER TABLE personal_info ADD COLUMN IF NOT EXISTS resume_photo VARCHAR(255) DEFAULT NULL;
UPDATE personal_info SET resume_photo = 'assets/formal.jpg' WHERE resume_photo IS NULL OR resume_photo = '';

-- 2) Family is removed. Hobbies now has 3 photo frames with names under each picture.
DELETE FROM profile_items WHERE section = 'family';
DELETE FROM profile_items WHERE section = 'hobbies'
  AND (SELECT c FROM (SELECT COUNT(*) AS c FROM profile_items WHERE section = 'hobbies' AND title = 'Playing ML') t) = 0;
INSERT INTO profile_items (section, title, body, sort_order, photo)
SELECT 'hobbies', 'Watching Anime', '', 1, NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM profile_items WHERE section = 'hobbies' AND title = 'Watching Anime');
INSERT INTO profile_items (section, title, body, sort_order, photo)
SELECT 'hobbies', 'Listening to Music', '', 2, NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM profile_items WHERE section = 'hobbies' AND title = 'Listening to Music');
INSERT INTO profile_items (section, title, body, sort_order, photo)
SELECT 'hobbies', 'Playing ML', '', 3, NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM profile_items WHERE section = 'hobbies' AND title = 'Playing ML');

-- 3) Certificates showcase: 1 big picture
INSERT INTO profile_items (section, title, body, sort_order, photo)
SELECT 'cert_showcase', '', NULL, 1, NULL FROM DUAL WHERE (SELECT COUNT(*) FROM profile_items WHERE section = 'cert_showcase') = 0;

-- 4) Places I want to visit (Japan, Switzerland, Korea) with photo frames
INSERT INTO profile_items (section, title, body, sort_order, photo)
SELECT 'travel', 'Japan', '', 1, NULL FROM DUAL WHERE (SELECT COUNT(*) FROM profile_items WHERE section = 'travel') = 0;
INSERT INTO profile_items (section, title, body, sort_order, photo)
SELECT 'travel', 'Switzerland', '', 2, NULL FROM DUAL WHERE (SELECT COUNT(*) FROM profile_items WHERE section = 'travel') = 1;
INSERT INTO profile_items (section, title, body, sort_order, photo)
SELECT 'travel', 'Korea', '', 3, NULL FROM DUAL WHERE (SELECT COUNT(*) FROM profile_items WHERE section = 'travel') = 2;
