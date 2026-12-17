<?php
session_start();
include "db.php";

// only a logged in student can open this page
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "student") {
    header("Location: index.php");
    exit();
}

// show dates and times in Indian time
mysqli_query($con, "SET time_zone = '+05:30'");

// fetch this student's saved application
$sid = $_SESSION["student_id"];
$query = mysqli_query($con, "SELECT * FROM applications WHERE student_id=$sid");
$row = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Application - InternHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css?v=2" rel="stylesheet" type="text/css" />
    <script src="js/jquery-3.7.1.min.js"></script>
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container my-5">

<?php if (!$row) { ?>

    <!-- no application saved yet -->
    <div class="result-box p-5 text-center" id="details">
        <h3>Welcome, <?php echo $_SESSION["name"]; ?>!</h3>
        <p>You have not filled your internship application yet.</p>
        <a href="apply.php" class="btn btn-main">Fill Application</a>
    </div>

<?php } else { ?>

    <?php if (isset($_GET["saved"])) { ?>
        <div class="alert alert-success text-center msg-box mb-4" id="msgBox">
            <h3>Application Saved Successfully!</h3>
            Your details are stored in your account. You can come back any time to see them or download your resume.
        </div>
    <?php } ?>

    <!-- resume buttons -->
    <div class="resume-actions text-center mb-4 no-print" id="resumeActions">
        <h5>Your Resume</h5>
        <a href="resume.php" class="btn btn-main" target="_blank">View Resume</a>
        <a href="resume.php?type=doc" class="btn btn-outline-primary">Download Word (.doc)</a>
        <a href="resume.php?type=pdf" class="btn btn-outline-danger" target="_blank">Download PDF</a>
    </div>

    <div class="result-box" id="details">
        <div class="result-head d-flex align-items-center gap-4">
            <img src="<?php echo $row["photo"]; ?>" alt="photo">
            <div>
                <h3><?php echo $row["name"]; ?></h3>
                <p class="mb-1"><?php echo $row["usn"]; ?> | <?php echo $row["branch"]; ?> | Semester <?php echo $row["semester"]; ?></p>
                <p class="mb-0"><?php echo $row["college"]; ?></p>
            </div>
            <div class="ms-auto text-center app-id">
                Application ID<br><b>INT<?php echo $row["id"]; ?></b>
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
                <tr><th>Marks Card</th><td><a href="<?php echo $row["marks_card"]; ?>" target="_blank">View Marks Card</a></td></tr>
            </table>

            <h5>Internship Details</h5>
            <table class="table details">
                <tr>
                    <th>Domains</th>
                    <td>
                        <?php
                        // split the domains string back into an array
                        $domainArray = explode(", ", $row["domains"]);
                        for ($i = 0; $i < sizeof($domainArray); $i++) {
                            echo "<span class='skill-tag domain-tag'>" . $domainArray[$i] . "</span>";
                        }
                        ?>
                    </td>
                </tr>
                <tr><th>Mode</th><td><?php echo $row["mode"]; ?></td></tr>
                <tr><th>Duration</th><td><?php echo $row["duration"]; ?></td></tr>
                <tr><th>Available From</th><td><?php echo date("d-m-Y", strtotime($row["start_date"])); ?></td></tr>
                <tr>
                    <th>Skills</th>
                    <td>
                        <?php
                        $skillArray = explode(", ", $row["skills"]);
                        for ($i = 0; $i < sizeof($skillArray); $i++) {
                            echo "<span class='skill-tag'>" . $skillArray[$i] . "</span>";
                        }
                        ?>
                    </td>
                </tr>
                <tr>
                    <th>GitHub / LinkedIn</th>
                    <td>
                        <?php if ($row["github"] != "") { ?>
                            <a href="<?php echo $row["github"]; ?>" target="_blank"><?php echo $row["github"]; ?></a>
                        <?php } else { echo "Not given"; } ?>
                    </td>
                </tr>
                <tr><th>About</th><td><?php echo $row["reason"]; ?></td></tr>
                <tr><th>Saved On</th><td><?php echo date("d-m-Y h:i A", strtotime($row["applied_on"])); ?></td></tr>
            </table>
        </div>
    </div>

<?php } ?>

</div>

<footer>
    InternHub | Department of CSE | 2026-2027
</footer>

<script>
    // simple animations
    $("#msgBox").hide().slideDown(800);
    $("#details").hide().delay(400).fadeIn(1200);
    $("#resumeActions").hide().delay(800).slideDown(600);
</script>
</body>
</html>
