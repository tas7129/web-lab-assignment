<?php
session_start();
include "db.php";

// students see their own resume, admin can see any resume using ?id=
if (isset($_SESSION["role"]) && $_SESSION["role"] == "student") {
    $sid = $_SESSION["student_id"];
    $query = mysqli_query($con, "SELECT * FROM applications WHERE student_id=$sid");
} else if (isset($_SESSION["role"]) && $_SESSION["role"] == "admin" && isset($_GET["id"])) {
    $id = (int)$_GET["id"];
    $query = mysqli_query($con, "SELECT * FROM applications WHERE id=$id");
} else {
    header("Location: index.php");
    exit();
}
$row = mysqli_fetch_assoc($query);

if (!$row) {
    echo "No application found. <a href='index.php'>Go back</a>";
    exit();
}

if (isset($_GET["type"])) {
    $type = $_GET["type"];
} else {
    $type = "view";
}

// ---------- Word (.doc) download ----------
// Word can open an HTML page, so we send the resume as HTML
// with a .doc file name and the Word content type.
if ($type == "doc") {
    $fileName = "Resume_" . $row["usn"] . ".doc";
    header("Content-Type: application/msword");
    header("Content-Disposition: attachment; filename=\"$fileName\"");

    $forWord = true;
    echo "<html><head><meta charset='UTF-8'><title>Resume</title>";
    echo "<style>body, p, td, th, li, div { font-family: Calibri, Arial, sans-serif; }</style>";
    echo "</head><body>";
    include "resume_body.php";
    echo "</body></html>";
    exit();
}

// ---------- Web view / PDF ----------
$forWord = false;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resume_<?php echo $row["usn"]; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css?v=2" rel="stylesheet" type="text/css" />
    <script src="js/jquery-3.7.1.min.js"></script>
</head>
<body class="resume-page">

<div class="resume-toolbar no-print text-center">
    <button class="btn btn-main" id="btnPdf">Download PDF</button>
    <a href="resume.php?type=doc<?php if (isset($_GET["id"])) echo "&id=" . $row["id"]; ?>" class="btn btn-light">Download Word (.doc)</a>
    <?php if ($_SESSION["role"] == "student") { ?>
        <a href="my_application.php" class="btn btn-outline-light">Back</a>
    <?php } else { ?>
        <a href="applications.php" class="btn btn-outline-light">Back</a>
    <?php } ?>
    <p class="mt-2 mb-0 small" id="pdfTip">Tip: in the print window choose <b>"Save as PDF"</b> as the destination.</p>
</div>

<div class="resume-sheet" id="resume">
    <?php include "resume_body.php"; ?>
</div>

<script>
    $("#resume").hide().fadeIn(1000);
    $("#pdfTip").hide();

    // the browser's print window can save the page as a PDF file
    $("#btnPdf").click(function () {
        $("#pdfTip").slideDown();
        window.print();
    });

    <?php if ($type == "pdf") { ?>
    // opened from the "Download PDF" button
    $(window).on("load", function () {
        $("#pdfTip").slideDown();
        setTimeout(function () { window.print(); }, 800);
    });
    <?php } ?>
</script>
</body>
</html>
