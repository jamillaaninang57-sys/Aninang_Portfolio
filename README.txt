DYNAMIC PORTFOLIO WEBSITE - FINAL PROJECT
=========================================

ADMIN LOGIN
-----------
URL:      http://localhost/<your-folder>/admin/login.php
Username: Jamilla Aninang
Password: Jam12345

(This is the only admin user in database.sql. The password is stored as a hash made with password_hash().)

WHAT'S NEW (pink redesign)
--------------------------
- Pink theme on the public site, admin and login (login form is on the right side).
- Separate pages: Home, About, Skills, Resume, Projects, Certificates (each opens alone, no long scrolling).
- Projects are FOLDERS: each has "The problem", "What I did" and any number of files
  (screenshots, PDF, ZIP, Word, PowerPoint, Excel, TXT, SQL). Put PHP source code inside a ZIP.
- Certificates can have a picture or PDF. Click a picture to see it bigger.
- Resume page is built from your About, Experience, Skills, Projects and Certifications,
  with Download PDF (if you uploaded one) and Print.
- Animations: page transitions, typing text, floating shapes, opening folders, animated skill bars.
- A pink "Log in" button is in the top menu of every page (it becomes Dashboard + Log out after you sign in).
- Services page (simple website building) and the content of Jamilla's resume and certificates are already included.

HOW TO RUN (XAMPP)
------------------
1. Copy this whole folder to  C:\xampp\htdocs\portfolio  (or your htdocs folder).
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin, go to the "Import" tab, choose database.sql, then click Import.
   (It DROPS and recreates the tables, so export your data first if you already added projects.)
   This creates the database "portfolio_db" with the tables:
   users, personal_info, skills, experience, services, projects,
   certifications, resume.
4. Open http://localhost/portfolio/index.php for the public portfolio.
5. Click "Log in" in the top menu (or go to /admin/login.php) and log in with the credentials above.

If your MySQL root user has a password, edit it in config.php.

FILES
-----
index.php, about.php, skills.php, resume.php, projects.php, project.php, certificates.php,
style.css, js/site.js, inc/ (shared header, footer, helpers), config.php, database.sql
admin/login.php, logout.php, dashboard.php, auth.php (session check)
admin/manage_personal_info.php + process_personal_info.php
admin/manage_skills.php + skill_form.php + process_skill.php
admin/manage_experience.php + experience_form.php + process_experience.php
admin/manage_services.php + service_form.php + process_service.php
admin/manage_projects.php + project_form.php + process_project.php
admin/manage_certifications.php + certification_form.php + process_certification.php
admin/manage_resume.php + process_resume.php
assets/  (your two starter photos: profile.jpg and about.jpg - change them anytime in Dashboard > About)
uploads/  (project images and resume PDF are saved here - keep this folder)
admin/header.php, footer.php, admin_style.css

SECURITY NOTES
--------------
- All insert/update/delete/select-by-input queries use PHP prepared statements.
- Every admin page checks the session first and redirects to login.php if not logged in.
- Passwords are verified with password_verify().
- Uploads are checked (type, size), renamed randomly, and scripts cannot run in uploads/.
- Forms and delete links use a CSRF token; all output is escaped with htmlspecialchars().


JAMILLA'S CONTENT
-----------------
database.sql is the fresh, final database (all tables, the latest columns, Jamilla's content and the one admin user).
Nothing else needs to be imported. Add hobbies, favorite food, achievements and references in Dashboard > About details.
