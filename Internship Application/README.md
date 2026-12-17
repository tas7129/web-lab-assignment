# Online Internship Application Form

Web Technology Lab - Programming Assignment 2
Topic: Education and Academic Applications - Online Internship Application Form

**Hosted link:** http://internhub-tasmai.free.nf
**GitHub:** https://github.com/tas7129/web-lab-assignment

## Technologies used
- HTML, CSS, JavaScript
- Bootstrap 5
- jQuery (animations and form validation)
- PHP (sessions for login)
- MySQL

## How it works
1. The site opens with a **login page** where you choose **Student** or **Admin**.
2. A new student first **signs up** (name, USN, email, password). The password is stored as a hash.
3. After logging in, the student fills the **internship application** once. They can pick **more than one domain** and upload a photo and marks card.
4. The application is **saved** in the database. The student can log in any time to see it on **My Application**.
5. From there the student can **view their resume**, made from the details they entered, and download it as **Word (.doc)** or **PDF** (using the browser's "Save as PDF").
6. The **admin** sees all the applications, can filter them by domain and open any student's resume. Students cannot open this page.

## Files
| File | Use |
|---|---|
| index.php | Login page (Student / Admin) |
| signup.php | Student sign up |
| logout.php | Logs out |
| apply.php | Internship application form (students) |
| submit.php | Validates the form, uploads files and inserts the application into the database |
| my_application.php | Shows the student's saved application and resume buttons |
| resume.php, resume_body.php | Resume made from the saved details (web view, PDF, Word) |
| applications.php | All applications with domain filter (admin only) |
| navbar.php | Navigation bar (changes for student / admin) |
| db.php | Database connection |
| admin_details.php | Admin username and password |
| internshipdb.sql | Tables: `students` and `applications` |
| css/style.css | Styles |
| js/script.js | jQuery animations and validation |
| uploads/ | Uploaded photos and marks cards are stored here |

## Features
- Login with PHP sessions; each page checks who is logged in
- Form with text fields, date, radio buttons, dropdowns, checkboxes, file upload and textarea
- Client side validation using jQuery and server side validation using PHP
- Photo and marks card are uploaded to the `uploads` folder and the file path is stored in the database
- Multiple checkboxes (skills and domains) are stored as comma separated values using `implode()` and shown again using `explode()`
- One saved application per student
- Resume generated from the saved data (Word download and PDF through the browser)
- jQuery animations: fadeIn, slideDown, slideUp, slideToggle, animate, fadeToggle

## How to run (XAMPP)
1. Copy the `Internship Application` folder into `C:\xampp\htdocs\`
2. Start Apache and MySQL
3. Open phpMyAdmin, create a database called `internshipdb` and import `internshipdb.sql`
4. Open `admin_details.php` and set the admin password
5. Open `http://localhost/Internship%20Application/`
