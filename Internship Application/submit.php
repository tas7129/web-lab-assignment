<?php
session_start();
include "db.php";

// only a logged in student can save an application
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "student") {
    header("Location: index.php");
    exit();
}
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: apply.php");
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
// name, USN and email come from the student's account
$student_id = $_SESSION["student_id"];
$name       = $_SESSION["name"];
$usn        = $_SESSION["usn"];
$email      = $_SESSION["email"];

$phone      = test_input($_POST["phone"]);
$dob        = test_input($_POST["dob"]);
$college    = test_input($_POST["college"]);
$branch     = test_input($_POST["branch"]);
$semester   = test_input($_POST["semester"]);
$cgpa       = test_input($_POST["cgpa"]);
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

// ---------- Multiple checkboxes (skills and domains) ----------
if (isset($_POST["skills"])) {
    $skills = $_POST["skills"];        // this is an array
} else {
    $skills = array();
}
if (isset($_POST["domains"])) {
    $domains = $_POST["domains"];      // this is also an array
} else {
    $domains = array();
}
// convert each array into one string like "C, Java, PHP"
$skillList  = test_input(implode(", ", $skills));
$domainList = test_input(implode(", ", $domains));

// ---------- Server side validation ----------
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
if (sizeof($domains) < 1) {
    $errors[] = "Please select at least 1 domain.";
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
    $errors[] = "Please write at least 30 characters about yourself.";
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

$cardName = $_FILES["marks_card"]["name"];
$cardExt  = strtolower(pathinfo($cardName, PATHINFO_EXTENSION));
$allowedCard = array("pdf", "jpg", "jpeg", "png");

if ($cardName == "") {
    $errors[] = "Please upload your marks card.";
} else if (!in_array($cardExt, $allowedCard)) {
    $errors[] = "Marks card should be a PDF, JPG or PNG file.";
} else if ($_FILES["marks_card"]["size"] > 2 * 1024 * 1024) {
    $errors[] = "Marks card should be less than 2 MB.";
}

// ---------- Only one application per student ----------
$check = mysqli_query($con, "SELECT id FROM applications WHERE student_id=$student_id");
if (mysqli_num_rows($check) > 0) {
    $errors[] = "You have already saved your application.";
}

// ---------- Save files and insert into database ----------
if (sizeof($errors) == 0) {

    // create the folders if they are not there
    if (!is_dir("uploads/photos")) {
        mkdir("uploads/photos", 0777, true);
    }
    if (!is_dir("uploads/marks_cards")) {
        mkdir("uploads/marks_cards", 0777, true);
    }

    // new file names using USN and time so that files are not replaced
    $photoPath = "uploads/photos/" . $usn . "_" . time() . "." . $photoExt;
    $cardPath  = "uploads/marks_cards/" . $usn . "_" . time() . "." . $cardExt;

    move_uploaded_file($_FILES["photo"]["tmp_name"], $photoPath);
    move_uploaded_file($_FILES["marks_card"]["tmp_name"], $cardPath);

    // escape the text values before putting them in the query
    $nameSafe = mysqli_real_escape_string($con, $name);
    $college  = mysqli_real_escape_string($con, $college);
    $github   = mysqli_real_escape_string($con, $github);
    $reason   = mysqli_real_escape_string($con, $reason);

    $sql = "INSERT INTO applications
            (student_id, name, usn, email, phone, dob, gender, college, branch, semester, cgpa,
             domains, mode, duration, start_date, skills, github, reason, photo, marks_card)
            VALUES
            ($student_id, '$nameSafe', '$usn', '$email', '$phone', '$dob', '$gender', '$college', '$branch', '$semester', '$cgpa',
             '$domainList', '$mode', '$duration', '$start_date', '$skillList', '$github', '$reason', '$photoPath', '$cardPath')";

    if (mysqli_query($con, $sql)) {
        // saved - show the student their saved details
        header("Location: my_application.php?saved=1");
        exit();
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
    <title>Application not saved - InternHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css?v=2" rel="stylesheet" type="text/css" />
    <script src="js/jquery-3.7.1.min.js"></script>
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container my-5">
    <div class="alert alert-danger msg-box p-4" id="msgBox">
        <h3>Application not saved</h3>
        <p>Please correct the following errors:</p>
        <ul>
            <?php for ($i = 0; $i < sizeof($errors); $i++) { ?>
                <li><?php echo $errors[$i]; ?></li>
            <?php } ?>
        </ul>
        <a href="javascript:history.back()" class="btn btn-danger">Go Back</a>
    </div>
</div>

<footer>
    InternHub | Department of CSE | 2026-2027
</footer>

<script>
    $("#msgBox").hide().slideDown(800);
</script>
</body>
</html>
