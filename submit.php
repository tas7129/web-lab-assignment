<?php
include "db.php";

// show dates and times in Indian time
mysqli_query($con, "SET time_zone = '+05:30'");

// if someone opens this page directly, send them to the form
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.html");
    exit();
}

// clean the input (removes extra spaces and special characters)
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$errors = array();

// ---------- Read form data ----------
$name       = test_input($_POST["name"]);
$usn        = strtoupper(test_input($_POST["usn"]));
$email      = test_input($_POST["email"]);
$phone      = test_input($_POST["phone"]);
$dob        = test_input($_POST["dob"]);
$college    = test_input($_POST["college"]);
$branch     = test_input($_POST["branch"]);
$semester   = test_input($_POST["semester"]);
$cgpa       = test_input($_POST["cgpa"]);
$domain     = test_input($_POST["domain"]);
$duration   = test_input($_POST["duration"]);
$start_date = test_input($_POST["start_date"]);
$github     = test_input($_POST["github"]);
$reason     = test_input($_POST["reason"]);

// radio buttons are not sent if nothing is selected
if (isset($_POST["gender"])) {
    $gender = test_input($_POST["gender"]);
} else {
    $gender = "";
}
if (isset($_POST["mode"])) {
    $mode = test_input($_POST["mode"]);
} else {
    $mode = "";
}

// ---------- Multiple checkboxes ----------
if (isset($_POST["skills"])) {
    $skills = $_POST["skills"];        // this is an array
} else {
    $skills = array();
}
// convert the array into one string like "C, Java, PHP"
$skillList = test_input(implode(", ", $skills));

// ---------- Server side validation ----------
if ($name == "" || !preg_match("/^[a-zA-Z ]+$/", $name)) {
    $errors[] = "Please enter a valid name (only letters).";
}
if (strlen($usn) != 10 || !ctype_alnum($usn)) {
    $errors[] = "USN should be 10 characters (letters and numbers only).";
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}
if (strlen($phone) != 10 || !is_numeric($phone)) {
    $errors[] = "Phone number should have 10 digits.";
}
if ($dob == "") {
    $errors[] = "Please enter your date of birth.";
}
if ($gender == "") {
    $errors[] = "Please select your gender.";
}
if ($college == "") {
    $errors[] = "Please enter your college name.";
}
if ($branch == "") {
    $errors[] = "Please select your branch.";
}
if ($semester == "") {
    $errors[] = "Please select your semester.";
}
if ($cgpa == "" || !is_numeric($cgpa) || $cgpa < 0 || $cgpa > 10) {
    $errors[] = "CGPA should be between 0 and 10.";
}
if ($domain == "") {
    $errors[] = "Please select a domain.";
}
if ($mode == "") {
    $errors[] = "Please select the mode of internship.";
}
if ($duration == "") {
    $errors[] = "Please select the duration.";
}
if ($start_date == "") {
    $errors[] = "Please select a start date.";
}
if (sizeof($skills) < 2) {
    $errors[] = "Please select at least 2 skills.";
}
if ($github != "" && !filter_var($github, FILTER_VALIDATE_URL)) {
    $errors[] = "GitHub / LinkedIn link should be a full link starting with https://";
}
if (strlen($reason) < 30) {
    $errors[] = "Please write at least 30 characters about why you want this internship.";
}
if (!isset($_POST["agree"])) {
    $errors[] = "Please accept the declaration.";
}

// ---------- Check the uploaded files ----------
$photoName = $_FILES["photo"]["name"];
$photoExt  = strtolower(pathinfo($photoName, PATHINFO_EXTENSION));
$allowedPhoto = array("jpg", "jpeg", "png");

if ($photoName == "") {
    $errors[] = "Please upload your photo.";
} else if (!in_array($photoExt, $allowedPhoto)) {
    $errors[] = "Photo should be a JPG or PNG file.";
} else if ($_FILES["photo"]["size"] > 1024 * 1024) {
    $errors[] = "Photo should be less than 1 MB.";
}

$resumeName = $_FILES["resume"]["name"];
$resumeExt  = strtolower(pathinfo($resumeName, PATHINFO_EXTENSION));
$allowedResume = array("pdf", "doc", "docx");

if ($resumeName == "") {
    $errors[] = "Please upload your resume.";
} else if (!in_array($resumeExt, $allowedResume)) {
    $errors[] = "Resume should be a PDF, DOC or DOCX file.";
} else if ($_FILES["resume"]["size"] > 2 * 1024 * 1024) {
    $errors[] = "Resume should be less than 2 MB.";
}

// ---------- Check if already applied ----------
if (sizeof($errors) == 0) {
    $check = mysqli_query($con, "SELECT id FROM applications WHERE usn='$usn' AND domain='$domain'");
    if (mysqli_num_rows($check) > 0) {
        $errors[] = "USN $usn has already applied for $domain.";
    }
}

// ---------- Save files and insert into database ----------
if (sizeof($errors) == 0) {

    // create the folders if they are not there
    if (!is_dir("uploads/photos")) {
        mkdir("uploads/photos", 0777, true);
    }
    if (!is_dir("uploads/resumes")) {
        mkdir("uploads/resumes", 0777, true);
    }

    // new file names using USN and time so that files are not replaced
    $photoPath  = "uploads/photos/" . $usn . "_" . time() . "." . $photoExt;
    $resumePath = "uploads/resumes/" . $usn . "_" . time() . "." . $resumeExt;

    move_uploaded_file($_FILES["photo"]["tmp_name"], $photoPath);
    move_uploaded_file($_FILES["resume"]["tmp_name"], $resumePath);

    // escape the text values before putting them in the query
    $name    = mysqli_real_escape_string($con, $name);
    $college = mysqli_real_escape_string($con, $college);
    $github  = mysqli_real_escape_string($con, $github);
    $reason  = mysqli_real_escape_string($con, $reason);

    $sql = "INSERT INTO applications
            (name, usn, email, phone, dob, gender, college, branch, semester, cgpa,
             domain, mode, duration, start_date, skills, github, reason, photo, resume)
            VALUES
            ('$name', '$usn', '$email', '$phone', '$dob', '$gender', '$college', '$branch', '$semester', '$cgpa',
             '$domain', '$mode', '$duration', '$start_date', '$skillList', '$github', '$reason', '$photoPath', '$resumePath')";

    if (mysqli_query($con, $sql)) {
        // get the record we just inserted from the database
        $id = mysqli_insert_id($con);
        $query = mysqli_query($con, "SELECT * FROM applications WHERE id=$id");
        $row = mysqli_fetch_assoc($query);
    } else {
        $errors[] = "Error while saving: " . mysqli_error($con);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet" type="text/css" />
    <script src="js/jquery-3.7.1.min.js"></script>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.html">InternHub</a>
        <ul class="navbar-nav ms-auto flex-row gap-3">
            <li class="nav-item"><a class="nav-link" href="index.html">Apply</a></li>
            <li class="nav-item"><a class="nav-link" href="applications.php">All Applications</a></li>
        </ul>
    </div>
</nav>

<div class="container my-5">

<?php if (sizeof($errors) > 0) { ?>

    <!-- Errors -->
    <div class="alert alert-danger msg-box p-4" id="msgBox">
        <h3>Application not submitted</h3>
        <p>Please correct the following errors:</p>
        <ul>
            <?php for ($i = 0; $i < sizeof($errors); $i++) { ?>
                <li><?php echo $errors[$i]; ?></li>
            <?php } ?>
        </ul>
        <a href="javascript:history.back()" class="btn btn-danger">Go Back</a>
    </div>

<?php } else { ?>

    <!-- Success : display the submitted details -->
    <div class="alert alert-success text-center msg-box mb-4" id="msgBox">
        <h3>Application Submitted Successfully!</h3>
        Thank you <?php echo $row["name"]; ?>. Your Application ID is <b>INT<?php echo $row["id"]; ?></b>
    </div>

    <div class="result-box" id="details">
        <div class="result-head d-flex align-items-center gap-4">
            <img src="<?php echo $row["photo"]; ?>" alt="photo">
            <div>
                <h3><?php echo $row["name"]; ?></h3>
                <p class="mb-1"><?php echo $row["usn"]; ?> | <?php echo $row["branch"]; ?> | Semester <?php echo $row["semester"]; ?></p>
                <p class="mb-0"><?php echo $row["college"]; ?></p>
            </div>
        </div>

        <div class="p-4">
            <h5>Personal Details</h5>
            <table class="table details">
                <tr><th>Email</th><td><?php echo $row["email"]; ?></td></tr>
                <tr><th>Phone</th><td><?php echo $row["phone"]; ?></td></tr>
                <tr><th>Date of Birth</th><td><?php echo date("d-m-Y", strtotime($row["dob"])); ?></td></tr>
                <tr><th>Gender</th><td><?php echo $row["gender"]; ?></td></tr>
            </table>

            <h5>Academic Details</h5>
            <table class="table details">
                <tr><th>College</th><td><?php echo $row["college"]; ?></td></tr>
                <tr><th>Branch</th><td><?php echo $row["branch"]; ?></td></tr>
                <tr><th>Semester</th><td><?php echo $row["semester"]; ?></td></tr>
                <tr><th>CGPA</th><td><?php echo $row["cgpa"]; ?></td></tr>
            </table>

            <h5>Internship Details</h5>
            <table class="table details">
                <tr><th>Domain</th><td><?php echo $row["domain"]; ?></td></tr>
                <tr><th>Mode</th><td><?php echo $row["mode"]; ?></td></tr>
                <tr><th>Duration</th><td><?php echo $row["duration"]; ?></td></tr>
                <tr><th>Available From</th><td><?php echo date("d-m-Y", strtotime($row["start_date"])); ?></td></tr>
                <tr>
                    <th>Skills</th>
                    <td>
                        <?php
                        // split the skills string back into an array
                        $skillArray = explode(", ", $row["skills"]);
                        for ($i = 0; $i < sizeof($skillArray); $i++) {
                            echo "<span class='skill-tag'>" . $skillArray[$i] . "</span>";
                        }
                        ?>
                    </td>
                </tr>
                <tr><th>Resume</th><td><a href="<?php echo $row["resume"]; ?>" target="_blank">View Resume</a></td></tr>
                <tr>
                    <th>GitHub / LinkedIn</th>
                    <td>
                        <?php if ($row["github"] != "") { ?>
                            <a href="<?php echo $row["github"]; ?>" target="_blank"><?php echo $row["github"]; ?></a>
                        <?php } else { echo "Not given"; } ?>
                    </td>
                </tr>
                <tr><th>Reason</th><td><?php echo $row["reason"]; ?></td></tr>
                <tr><th>Applied On</th><td><?php echo date("d-m-Y h:i A", strtotime($row["applied_on"])); ?></td></tr>
            </table>

            <div class="text-center no-print">
                <button class="btn btn-secondary" onclick="window.print()">Print</button>
                <a href="index.html" class="btn btn-main">Apply Again</a>
                <a href="applications.php" class="btn btn-outline-primary">View All Applications</a>
            </div>
        </div>
    </div>

<?php } ?>

</div>

<footer>
    InternHub | Department of CSE | 2026-2027
</footer>

<script>
    // simple animation for the result
    $("#msgBox").hide().slideDown(800);
    $("#details").hide().delay(500).fadeIn(1200);
</script>
</body>
</html>
