<?php
// The resume layout. It is used by resume.php for the web / PDF version
// and for the Word (.doc) version, so it only uses tables and inline styles.

// full names of the branches
$branchNames = array(
    "CSE" => "Computer Science and Engineering",
    "ISE" => "Information Science and Engineering",
    "AIML" => "Artificial Intelligence and Machine Learning",
    "Data Science" => "Computer Science and Engineering (Data Science)",
    "ECE" => "Electronics and Communication Engineering",
    "EEE" => "Electrical and Electronics Engineering",
    "Mechanical" => "Mechanical Engineering",
    "Civil" => "Civil Engineering"
);
$branchFull = $row["branch"];
if (isset($branchNames[$row["branch"]])) {
    $branchFull = $branchNames[$row["branch"]];
}

$skillArray  = explode(", ", $row["skills"]);
$domainArray = explode(", ", $row["domains"]);

$blue = "#0F4C75";
$heading = "color:$blue; font-size:15px; font-weight:bold; border-bottom:2px solid $blue; padding-bottom:3px; margin:18px 0 8px 0; text-transform:uppercase; letter-spacing:1px;";
$cell = "padding:4px 8px; font-size:13px; vertical-align:top;";
?>
<div style="font-family: Calibri, Arial, sans-serif; color:#1B262C; max-width:780px; margin:auto;">

    <!-- Name and contact -->
    <table style="width:100%; border-collapse:collapse;">
        <tr>
            <?php if (!$forWord) { ?>
            <td style="width:110px; vertical-align:top;">
                <img src="<?php echo $row["photo"]; ?>" alt="photo" style="width:95px; height:115px; object-fit:cover; border:2px solid <?php echo $blue; ?>;">
            </td>
            <?php } ?>
            <td style="vertical-align:top;">
                <div style="font-size:28px; font-weight:bold; color:<?php echo $blue; ?>;"><?php echo strtoupper($row["name"]); ?></div>
                <div style="font-size:14px; margin-top:4px;"><?php echo $branchFull; ?> Student</div>
                <div style="font-size:13px; margin-top:6px;">
                    Email: <?php echo $row["email"]; ?> &nbsp;|&nbsp; Phone: +91 <?php echo $row["phone"]; ?>
                </div>
                <?php if ($row["github"] != "") { ?>
                    <div style="font-size:13px;">Profile: <?php echo $row["github"]; ?></div>
                <?php } ?>
            </td>
        </tr>
    </table>

    <!-- Objective -->
    <div style="<?php echo $heading; ?>">Career Objective</div>
    <p style="font-size:13px; margin:0; text-align:justify;">
        Seeking an internship in <?php echo implode(", ", $domainArray); ?> where I can apply my skills in
        <?php echo implode(", ", array_slice($skillArray, 0, 3)); ?>, learn from experienced professionals and
        contribute to real-world projects.
    </p>

    <!-- About -->
    <div style="<?php echo $heading; ?>">About Me</div>
    <p style="font-size:13px; margin:0; text-align:justify;"><?php echo $row["reason"]; ?></p>

    <!-- Education -->
    <div style="<?php echo $heading; ?>">Education</div>
    <table style="width:100%; border-collapse:collapse;" border="1" cellpadding="5">
        <tr style="background-color:#BBE1FA;">
            <th style="<?php echo $cell; ?> text-align:left;">Course</th>
            <th style="<?php echo $cell; ?> text-align:left;">Institution</th>
            <th style="<?php echo $cell; ?> text-align:left;">Semester</th>
            <th style="<?php echo $cell; ?> text-align:left;">CGPA</th>
        </tr>
        <tr>
            <td style="<?php echo $cell; ?>">B.E. in <?php echo $branchFull; ?></td>
            <td style="<?php echo $cell; ?>"><?php echo $row["college"]; ?></td>
            <td style="<?php echo $cell; ?>"><?php echo $row["semester"]; ?> (pursuing)</td>
            <td style="<?php echo $cell; ?>"><?php echo $row["cgpa"]; ?> / 10</td>
        </tr>
    </table>

    <!-- Skills -->
    <div style="<?php echo $heading; ?>">Technical Skills</div>
    <ul style="font-size:13px; margin:0; padding-left:20px;">
        <?php for ($i = 0; $i < sizeof($skillArray); $i++) { ?>
            <li><?php echo $skillArray[$i]; ?></li>
        <?php } ?>
    </ul>

    <!-- Interests -->
    <div style="<?php echo $heading; ?>">Areas of Interest</div>
    <p style="font-size:13px; margin:0;"><?php echo implode(" &bull; ", $domainArray); ?></p>

    <!-- Internship preference -->
    <div style="<?php echo $heading; ?>">Internship Preference</div>
    <table style="border-collapse:collapse;">
        <tr><td style="<?php echo $cell; ?> width:160px;"><b>Mode</b></td><td style="<?php echo $cell; ?>"><?php echo $row["mode"]; ?></td></tr>
        <tr><td style="<?php echo $cell; ?>"><b>Duration</b></td><td style="<?php echo $cell; ?>"><?php echo $row["duration"]; ?></td></tr>
        <tr><td style="<?php echo $cell; ?>"><b>Available From</b></td><td style="<?php echo $cell; ?>"><?php echo date("d F Y", strtotime($row["start_date"])); ?></td></tr>
    </table>

    <!-- Personal details -->
    <div style="<?php echo $heading; ?>">Personal Details</div>
    <table style="border-collapse:collapse;">
        <tr><td style="<?php echo $cell; ?> width:160px;"><b>Date of Birth</b></td><td style="<?php echo $cell; ?>"><?php echo date("d F Y", strtotime($row["dob"])); ?></td></tr>
        <tr><td style="<?php echo $cell; ?>"><b>Gender</b></td><td style="<?php echo $cell; ?>"><?php echo $row["gender"]; ?></td></tr>
        <tr><td style="<?php echo $cell; ?>"><b>USN</b></td><td style="<?php echo $cell; ?>"><?php echo $row["usn"]; ?></td></tr>
    </table>

    <!-- Declaration -->
    <div style="<?php echo $heading; ?>">Declaration</div>
    <p style="font-size:13px; margin:0;">I hereby declare that the information given above is true to the best of my knowledge.</p>
    <table style="width:100%; margin-top:25px;">
        <tr>
            <td style="font-size:13px;">Date: <?php echo date("d-m-Y"); ?></td>
            <td style="font-size:13px; text-align:right;"><b>(<?php echo $row["name"]; ?>)</b></td>
        </tr>
    </table>
</div>
