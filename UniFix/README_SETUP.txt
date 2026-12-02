UNIFIX - CAMPUS COMPLAINT & SERVICE MANAGEMENT SYSTEM

Technology: PHP + MySQL + HTML5 + CSS3 + Tailwind CSS + JavaScript +XAMPP

FOLDER STRUCTURE

UniFix/ 
index.php 
student.php 
staff.php 
admin.php 
    api/ 
login.php
register.php 
logout.php 
create_complaint.php 
get_complaints.php
update_status.php 
dashboard.php 
feedback.php 
    config/ 
database.php
    database/ 
unifix.sql logo.jpeg

XAMPP SETUP

1.  Copy the complete UniFix folder to: C:

2.  Open XAMPP Control Panel.

3.  Start:

    -   Apache
    -   MySQL

4.  Open phpMyAdmin from XAMPP or visit: http://localhost/phpmyadmin/

5.  In phpMyAdmin, create a database named: unifix_db

    Select unifix_db in the left sidebar, then import:
    database/unifix.sql

    IMPORTANT: The SQL file is designed to be imported after unifix_db
    is selected. Do not import it while another database (for example
    test) is selected.

6.  Open the application: http://localhost/UniFix/

LOCAL DEMONSTRATION ACCOUNTS

Admin: 
Email: admin@unifix.local 
Registered ID: ADMIN-001 
Password:password

Staff: Email: staff@unifix.local 
Registered ID: STAFF-001 
Password:password

The seeded Admin and Staff accounts above use the same verified
password: password

The password is stored in the SQL database as a PHP password_hash()
value. The application verifies it with password_verify() during login.

Students and Staff can self-register from the UniFix welcome page. Admin
accounts cannot be self-registered. The single Admin account is created
by the institution/system and is accessed only through the Admin Sign In
option using the institution-provided credentials.

IMPORTANT

Do not open index.php directly with a file:// URL. Use Apache through:
http://localhost/UniFix/

If PHP says the database connection failed, check that MySQL is running
and that database/unifix.sql has been imported.

If the browser displays an older version after replacing project files,
perform a hard refresh with Ctrl + F5.
