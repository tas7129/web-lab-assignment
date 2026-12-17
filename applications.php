<?php
session_start();
include "db.php";

// only the admin can see all the applications
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: index.php");
    exit();
}

// show dates and times in Indian time
mysqli_query($con, "SET time_zone = '+05:30'");

// filter by domain (optional)
if (isset($_GET["domain"]) && $_GET["domain"] != "") {
    $domain = mysqli_real_escape_string($con, $_GET["domain"]);
    // domains are stored like "Web Development, Data Science" so LIKE is used
    $query = mysqli_query($con, "SELECT * FROM applications WHERE domains LIKE '%$domain%' ORDER BY id DESC");
} else {
    $domain = "";
    $query = mysqli_query($con, "SELECT * FROM applications ORDER BY id DESC");
}
$apps = mysqli_fetch_all($query, MYSQLI_ASSOC);

// number of registered students
$countQuery = mysqli_query($con, "SELECT COUNT(*) AS total FROM students");
$studentCount = mysqli_fetch_assoc($countQuery)["total"];

// list of domains for the dropdown
$domains = array("Web Development", "App Development", "Data Science", "Machine Learning",
                 "Cyber Security", "Cloud Computing", "UI/UX Design");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Applications - InternHub Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css?v=2" rel="stylesheet" type="text/css" />
    <script src="js/jquery-3.7.1.min.js"></script>
</head>
<body>

<?php include "navbar.php"; ?>

<header class="banner text-center">
    <h1>Internship Applications</h1>
    <p>Admin view - records fetched from the database</p>
</header>

<div class="container my-4">

    <!-- Filter -->
    <form method="get" action="applications.php" class="row g-2 mb-3">
        <div class="col-md-4">
            <select name="domain" class="form-select">
                <option value="">All Domains</option>
                <?php for ($i = 0; $i < sizeof($domains); $i++) { ?>
                    <option <?php if ($domain == $domains[$i]) echo "selected"; ?>><?php echo $domains[$i]; ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="col-md-2">
            <input type="submit" value="Filter" class="btn btn-main w-100">
        </div>
        <div class="col-md-6 text-md-end pt-2">
            Registered Students: <b><?php echo $studentCount; ?></b> &nbsp;|&nbsp;
            Applications: <b><?php echo sizeof($apps); ?></b>
        </div>
    </form>

    <?php if (sizeof($apps) == 0) { ?>
        <div class="alert alert-info text-center">No applications found.</div>
    <?php } else { ?>

    <div class="table-responsive">
        <table class="table table-hover align-middle bg-white">
            <thead>
                <tr>
                    <th>Sl. No.</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>USN</th>
                    <th>Branch</th>
                    <th>Domains</th>
                    <th>Mode</th>
                    <th>CGPA</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
            <?php for ($i = 0; $i < sizeof($apps); $i++) { ?>
                <tr class="app-row">
                    <td><?php echo $i + 1; ?></td>
                    <td><img src="<?php echo $apps[$i]["photo"]; ?>" class="thumb" alt="photo"></td>
                    <td><?php echo $apps[$i]["name"]; ?><br><small class="text-muted"><?php echo $apps[$i]["email"]; ?></small></td>
                    <td><?php echo $apps[$i]["usn"]; ?></td>
                    <td><?php echo $apps[$i]["branch"]; ?> - Sem <?php echo $apps[$i]["semester"]; ?></td>
                    <td><small><?php echo $apps[$i]["domains"]; ?></small></td>
                    <td><?php echo $apps[$i]["mode"]; ?></td>
                    <td><?php echo $apps[$i]["cgpa"]; ?></td>
                    <td><button class="btn btn-sm btn-main btnMore">View</button></td>
                </tr>
                <tr class="more-info">
                    <td colspan="9">
                        <b>College:</b> <?php echo $apps[$i]["college"]; ?> &nbsp;|&nbsp;
                        <b>Phone:</b> <?php echo $apps[$i]["phone"]; ?> &nbsp;|&nbsp;
                        <b>Duration:</b> <?php echo $apps[$i]["duration"]; ?> &nbsp;|&nbsp;
                        <b>From:</b> <?php echo date("d-m-Y", strtotime($apps[$i]["start_date"])); ?>
                        <br>
                        <b>Skills:</b>
                        <?php
                        $skillArray = explode(", ", $apps[$i]["skills"]);
                        for ($j = 0; $j < sizeof($skillArray); $j++) {
                            echo "<span class='skill-tag'>" . $skillArray[$j] . "</span>";
                        }
                        ?>
                        <br>
                        <b>About:</b> <?php echo $apps[$i]["reason"]; ?>
                        <br>
                        <a href="resume.php?id=<?php echo $apps[$i]["id"]; ?>" target="_blank">View Resume</a>
                        &nbsp;|&nbsp; <a href="<?php echo $apps[$i]["marks_card"]; ?>" target="_blank">Marks Card</a>
                        <?php if ($apps[$i]["github"] != "") { ?>
                            &nbsp;|&nbsp; <a href="<?php echo $apps[$i]["github"]; ?>" target="_blank">GitHub / LinkedIn</a>
                        <?php } ?>
                        &nbsp;|&nbsp; Saved on <?php echo date("d-m-Y", strtotime($apps[$i]["applied_on"])); ?>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>

    <?php } ?>
</div>

<footer>
    InternHub | Department of CSE | 2026-2027
</footer>

<script>
    // rows fade in one by one
    $(".app-row").hide();
    $(".app-row").each(function (i) {
        $(this).delay(150 * i).fadeIn(500);
    });

    // show / hide more details of an application
    $(".btnMore").click(function () {
        $(this).closest("tr").next(".more-info").fadeToggle(400);
        if ($(this).text() == "View") {
            $(this).text("Hide");
        } else {
            $(this).text("View");
        }
    });
</script>
</body>
</html>
