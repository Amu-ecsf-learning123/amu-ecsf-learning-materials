AMU-ECSF LEARNING MATERIAL COLLECTION SYSTEM
=============================================

የሚያስፈልጉት:
- XAMPP (Apache + MySQL)
- PHP 8.1+ (PDO, fileinfo)
- MySQL / MariaDB
- Modern browser

INSTALLATION (Windows / XAMPP)
1. Extract amu_ecsf_learning_materials.zip to:
   C:\xampp\htdocs\amu_ecsf_learning_materials

2. Start Apache and MySQL from XAMPP Control Panel.

3. Open phpMyAdmin:
   http://localhost/phpmyadmin
   Import database.sql

4. Open config/config.php:
   DB_USER = root
   DB_PASS = '' (if your local MySQL root has no password)
   BASE_URL = '/amu_ecsf_learning_materials'

5. Make sure this folder exists and is writable:
   storage/uploads

6. Open:
   http://localhost/amu_ecsf_learning_materials/setup_admin.php
   Create the first administrator with a strong password.

7. IMPORTANT: Delete setup_admin.php immediately after creating the admin.

8. Sign in:
   http://localhost/amu_ecsf_learning_materials/login.php

9. Students can register, sign in and upload material.
   Uploads remain pending until an administrator approves them.
   Only approved materials appear in the library and can be downloaded.

PWA NOTES
- Service workers require HTTPS, except localhost.
- On localhost, open the site in Chrome/Edge and use the browser's
  Install app option if available.
- For public hosting, use HTTPS and ensure BASE_URL matches the hosted path.
- PWA offline mode caches only static shell files. It does not cache private
  student data, login pages, uploads or downloaded materials.

SECURITY / PRODUCTION
- Change the MySQL password and update config/config.php.
- Use HTTPS.
- Keep storage/uploads outside the public web root if possible. This starter
  blocks direct web access to storage/uploads with .htaccess (Apache).
- Configure PHP upload_max_filesize and post_max_size to at least 100M
  if you want to accept files up to the app's 100 MB limit.
- Back up the database and uploaded files.
- Review copyright and permission before approving books, notes and videos.
- For large videos, consider dedicated storage or a streaming service.

SUPPORTED MATERIAL CATEGORIES
Lecture Notes, PDF Books, Assignments, Past Exams, PowerPoint, Lab Manuals,
Reference Materials, Tutorial Videos, Research Papers, Other Documents.

This is a working starter implementation. Test locally before public deployment.
