# Online Internship Application Form

Web Technology Lab - Programming Assignment 2
Topic: Education and Academic Applications - Online Internship Application Form

**Hosted link:** http://internhub-tasmai.free.nf
**GitHub:** https://github.com/tas7129/web-lab-assignment

## Technologies used
- HTML, CSS, JavaScript
- Bootstrap 5
- jQuery (animations and form validation)
- PHP
- MySQL

## Files
| File | Use |
|---|---|
| index.html | Internship application form |
| submit.php | Validates the form, uploads files, inserts data into the database and displays the submitted details |
| applications.php | Fetches all applications from the database and shows them in a table (with domain filter) |
| db.php | Database connection |
| internshipdb.sql | Table structure (import in phpMyAdmin) |
| css/style.css | Styles |
| js/script.js | jQuery animations and validation |
| uploads/ | Uploaded photos and resumes are stored here |

## Features
- Form with text fields, date, radio buttons, dropdowns, checkboxes, file upload and textarea
- Client side validation using jQuery and server side validation using PHP
- Photo and resume are uploaded to the `uploads` folder and the file path is stored in the database
- Multiple skills (checkboxes) are stored as one comma separated value using `implode()` and shown again using `explode()`
- After submitting, the record is fetched back from the database and displayed
- All applications page with a filter by domain
- jQuery animations: fadeIn, slideDown, slideToggle, animate, fadeToggle

## How to run (XAMPP)
1. Copy the project folder into `C:\xampp\htdocs\`
2. Start Apache and MySQL
3. Open phpMyAdmin, create a database called `internshipdb` and import `internshipdb.sql`
4. Open `http://localhost/web-lab-assignment/`
