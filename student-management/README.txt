LABORATORY 1 - STUDENT RECORD MANAGEMENT SYSTEM (CREATE and READ)
=================================================================

Project name : Student Record Management System
Domain       : Student Record Management System
Database     : student_management   (table: students)
Stack        : PHP (PDO), MySQL, HTML5, Bootstrap 5 + custom CSS

FEATURES
--------
CREATE (create.php)
  - Form with text, email, date, dropdown, radio and textarea fields
  - Server-side validation: required fields, student number format (YYYY-NNNNN),
    names (letters only), valid email, valid birthdate (not future, at least 15 years old),
    course and year level restricted to the allowed lists
  - Duplicate student number / email detection
  - Prepared INSERT statement; redirects to the records page with a success message
READ (index.php)
  - SELECT query, newest records first
  - Responsive table (becomes stacked cards on mobile)
  - "No records found." message when the table is empty
  - All output escaped with htmlspecialchars() via the e() helper (XSS protection)

SETUP INSTRUCTIONS (XAMPP)
--------------------------
1. Install and open XAMPP. Start Apache and MySQL.
2. Copy the project folder into  C:\xampp\htdocs\  (htdocs\student-management).
3. Open http://localhost/phpmyadmin
4. Click "Import", choose  database/project.sql , then click "Go".
   This creates the database student_management, the students table and 5 sample records.
5. Check db.php. XAMPP defaults are already set (user = root, password = empty).
6. Visit  http://localhost/student-management/

NOTE: Bootstrap loads from a CDN, so an internet connection is needed for Bootstrap styling.

FILE STRUCTURE
--------------
student-management/
  index.php            READ: display saved records
  create.php           CREATE: form, validation, insertion
  db.php               PDO connection + e() escape helper
  includes/header.php  shared header / navigation
  includes/footer.php  shared footer
  assets/css/style.css custom CSS
  database/project.sql table structure + sample data
  README.txt

TABLE STRUCTURE (students)
--------------------------
id (PK, auto-increment), student_number (unique), first_name, last_name,
email (unique), birthdate, course, year_level, address (optional),
status, created_at (timestamp)

TESTING CHECKLIST
-----------------
[x] Database and table are created
[x] PHP connects without error
[x] Valid record can be submitted and saved
[x] Required fields cannot be left blank
[x] Invalid values are rejected with helpful messages
[x] Prepared statements are used for INSERT
[x] Saved records appear in the records page
[x] Message is shown when no records exist
[x] Displayed user input is escaped
[x] Layout works on desktop and mobile

SCOPE: Only CREATE and READ are implemented, as required by Laboratory 1.
       UPDATE and DELETE are left for the next laboratory.
