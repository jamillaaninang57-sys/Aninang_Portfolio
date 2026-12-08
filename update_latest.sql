-- Latest update (safe): keeps your admin login, projects and uploaded photos.
-- phpMyAdmin > click portfolio_db > Import > choose this file.
USE portfolio_db;

-- New About description
UPDATE personal_info SET about_me = 'Hi, I''m Jamilla Aninang, a BSIT student at Camarines Sur Polytechnic Colleges from Palsong, Bula, Camarines Sur. I''m responsible, adaptable and always willing to learn, and I''m happy working on my own or with a team. I graduated Senior High School with Honors and passed the TESDA Computer Systems Servicing NC II assessment.

When I''m not studying, you''ll find me watching anime, listening to music or eating something good. This portfolio keeps my resume, certificates and class activities in one place, and I can build simple websites for you too.';

-- Remove "My school journey" (your education is already in the Resume page)
DELETE FROM profile_items WHERE section = 'journey';

-- Skills: 2 more under Computer so Computer and Soft Skills both have 4
INSERT INTO skills (skill_name, category, proficiency)
SELECT 'Microsoft Word and PowerPoint', 'Computer', 85 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM skills WHERE skill_name = 'Microsoft Word and PowerPoint');
INSERT INTO skills (skill_name, category, proficiency)
SELECT 'Computer Systems Servicing (CSS NC II)', 'Computer', 80 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM skills WHERE skill_name = 'Computer Systems Servicing (CSS NC II)');

-- Favorite food box (edit the words anytime: Dashboard > About details)
INSERT INTO profile_items (section, title, body, sort_order, photo)
SELECT 'food', 'Anything delicious', 'Food is always the answer.', 1, NULL FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM profile_items WHERE section = 'food');
INSERT INTO profile_items (section, title, body, sort_order, photo)
SELECT 'food', 'Sweet treats', 'Dessert is never optional.', 2, NULL FROM DUAL WHERE (SELECT COUNT(*) FROM profile_items WHERE section = 'food') = 1;
INSERT INTO profile_items (section, title, body, sort_order, photo)
SELECT 'food', 'Shared meals', 'Always better with family and friends.', 3, NULL FROM DUAL WHERE (SELECT COUNT(*) FROM profile_items WHERE section = 'food') = 2;
