GCET JAMMU — PHP + MYSQL PROJECT
================================

REQUIREMENTS
- XAMPP with Apache, MySQL and PHP 8.0+ (PHP 8.1+ recommended)
- PHP extensions: PDO MySQL, Fileinfo

INSTALLATION (WINDOWS / XAMPP)
1. Extract this ZIP. Copy the folder "GCET-Jammu-PHP-MySQL" into C:\xampp\htdocs\.
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Open http://localhost/phpmyadmin/ in your browser.
4. Select Import, choose this project's database.sql file, then click Import/Go. The SQL creates gcet_jammu automatically.
5. If your MySQL root account has a password, edit config/database.php and set $dbPass.
6. Open http://localhost/GCET-Jammu-PHP-MySQL/

DEMO LOGINS (created by database.sql)
Admin:   username admin   password Admin@123
Student: ID 101            password Student@123

ADMIN
Open http://localhost/GCET-Jammu-PHP-MySQL/admin-login.php to view admission applications, examination submissions and contact messages. Uploaded admission documents can be downloaded from the dashboard.

STUDENT PORTAL
Use Student Login from the website. The seeded demo student is ID 101. Examination form submissions are tied to the logged-in student.

IMPORTANT NOTES
- Change demo passwords before any public/internet deployment. This is a classroom demonstration project, not a production college ERP.
- Admission uploads allow JPG/PNG images and PDF files up to 5 MB each. Make sure PHP upload_max_filesize and post_max_size are at least 5M and 16M respectively.
- Contact page was not present in the supplied source, so contact.php has been added to meet the requested database-backed contact form.
- Student_profile.html referenced a personal wallpaper file that was not included. Its image reference now uses the included GCET.jpg so the legacy page has no broken local image path. The supplied style.css and submit.html were also absent; the legacy page now uses the existing style2.css and the form action is not retained as a dead local link.
- Original style2.css and supplied college/faculty/gallery images are retained. Existing HTML pages have been converted to PHP and internal links corrected.
- .git is intentionally excluded from this distributable ZIP. Keep your original Git repository separately.
- For security, do not use this demo's seeded credentials on a real hosted server.
