-- Optional: only if you prefer phpMyAdmin (the site also does this by itself on first load).
ALTER TABLE personal_info ADD COLUMN IF NOT EXISTS admin_photo VARCHAR(255) DEFAULT NULL;
UPDATE personal_info SET admin_photo = 'assets/admin-profile.jpg';
UPDATE personal_info SET home_intro = 'Hi! I am Jamilla, a BSIT student from Bula, Camarines Sur who loves anime, good music and even better food. This website is my little corner of the internet where I keep everything about me in one place: my resume, my certificates, my skills and the class activities I have built. I can also build simple websites for you, so feel free to look around. And yes, even if coding and I are not exactly best friends, I am doing my best.';
