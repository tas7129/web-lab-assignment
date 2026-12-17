<?php
session_start();
include "db.php";

// only a logged in student can open this page
if (!isset($_SESSION["role"]) || $_SESSION["role"] != "student") {
    header("Location: index.php");
    exit();
}

// a student can save only one application
$sid = $_SESSION["student_id"];
$check = mysqli_query($con, "SELECT id FROM applications WHERE student_id=$sid");
if (mysqli_num_rows($check) > 0) {
    header("Location: my_application.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internship Application - InternHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css?v=2" rel="stylesheet" type="text/css" />
    <script src="js/jquery-3.7.1.min.js"></script>
</head>
<body>

<?php include "navbar.php"; ?>

<!-- Heading -->
<header class="banner text-center">
    <h1 id="heading">Online Internship Application</h1>
    <p>Summer Internship Program 2027 | Department of CSE</p>
    <button type="button" id="btnInfo" class="btn btn-light btn-sm">Show Instructions</button>
    <div id="instructions">
        <ul>
            <li>All fields marked with <span class="star">*</span> are compulsory.</li>
            <li>Photo should be JPG or PNG and less than 1 MB.</li>
            <li>Marks card should be PDF, JPG or PNG and less than 2 MB.</li>
            <li>Select at least 2 skills and at least 1 domain.</li>
            <li>Your details are saved in your account. After saving you can download your resume.</li>
        </ul>
    </div>
</header>

<div class="container my-4">
    <form id="appForm" name="appForm" action="submit.php" method="post" enctype="multipart/form-data">

        <!-- Section 1 -->
        <div class="card form-section mb-4">
            <div class="card-header">1. Personal Details</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Full Name <span class="star">*</span></label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo $_SESSION["name"]; ?>" readonly>
                        <small class="error" id="nameError"></small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="usn" class="form-label">USN <span class="star">*</span></label>
                        <input type="text" class="form-control" id="usn" name="usn" value="<?php echo $_SESSION["usn"]; ?>" readonly>
                        <small class="error" id="usnError"></small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email <span class="star">*</span></label>
                        <input type="text" class="form-control" id="email" name="email" value="<?php echo $_SESSION["email"]; ?>" readonly>
                        <small class="error" id="emailError"></small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone" class="form-label">Phone Number <span class="star">*</span></label>
                        <input type="text" class="form-control" id="phone" name="phone" placeholder="10 digit mobile number" maxlength="10">
                        <small class="error" id="phoneError"></small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="dob" class="form-label">Date of Birth <span class="star">*</span></label>
                        <input type="date" class="form-control" id="dob" name="dob">
                        <small class="error" id="dobError"></small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Gender <span class="star">*</span></label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="male" value="Male">
                            <label class="form-check-label" for="male">Male</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="female" value="Female">
                            <label class="form-check-label" for="female">Female</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="other" value="Other">
                            <label class="form-check-label" for="other">Other</label>
                        </div>
                        <br><small class="error" id="genderError"></small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2 -->
        <div class="card form-section mb-4">
            <div class="card-header">2. Academic Details</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="college" class="form-label">College Name <span class="star">*</span></label>
                        <input type="text" class="form-control" id="college" name="college" placeholder="Enter your college name">
                        <small class="error" id="collegeError"></small>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="branch" class="form-label">Branch <span class="star">*</span></label>
                        <select class="form-select" id="branch" name="branch">
                            <option value="">-- Select Branch --</option>
                            <optgroup label="Computer Related">
                                <option>CSE</option>
                                <option>ISE</option>
                                <option>AIML</option>
                                <option>Data Science</option>
                            </optgroup>
                            <optgroup label="Other Branches">
                                <option>ECE</option>
                                <option>EEE</option>
                                <option>Mechanical</option>
                                <option>Civil</option>
                            </optgroup>
                        </select>
                        <small class="error" id="branchError"></small>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="semester" class="form-label">Semester <span class="star">*</span></label>
                        <select class="form-select" id="semester" name="semester">
                            <option value="">-- Select Semester --</option>
                            <option value="3">3</option>
                            <option value="4">4</option>
                            <option value="5">5</option>
                            <option value="6">6</option>
                            <option value="7">7</option>
                            <option value="8">8</option>
                        </select>
                        <small class="error" id="semesterError"></small>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="cgpa" class="form-label">CGPA <span class="star">*</span></label>
                        <input type="number" class="form-control" id="cgpa" name="cgpa" step="0.01" placeholder="out of 10">
                        <small class="error" id="cgpaError"></small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3 -->
        <div class="card form-section mb-4">
            <div class="card-header">3. Internship Details</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Preferred Domains <span class="star">*</span> <small>(select one or more)</small></label>
                        <div class="skills domains" id="domains">
                            <label><input type="checkbox" name="domains[]" value="Web Development"> Web Development</label>
                            <label><input type="checkbox" name="domains[]" value="App Development"> App Development</label>
                            <label><input type="checkbox" name="domains[]" value="Data Science"> Data Science</label>
                            <label><input type="checkbox" name="domains[]" value="Machine Learning"> Machine Learning</label>
                            <label><input type="checkbox" name="domains[]" value="Cyber Security"> Cyber Security</label>
                            <label><input type="checkbox" name="domains[]" value="Cloud Computing"> Cloud Computing</label>
                            <label><input type="checkbox" name="domains[]" value="UI/UX Design"> UI/UX Design</label>
                        </div>
                        <small class="error" id="domainsError"></small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Mode of Internship <span class="star">*</span></label><br>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="mode" id="online" value="Online">
                            <label class="form-check-label" for="online">Online</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="mode" id="offline" value="Offline">
                            <label class="form-check-label" for="offline">Offline</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="mode" id="hybrid" value="Hybrid">
                            <label class="form-check-label" for="hybrid">Hybrid</label>
                        </div>
                        <br><small class="error" id="modeError"></small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="duration" class="form-label">Duration <span class="star">*</span></label>
                        <select class="form-select" id="duration" name="duration">
                            <option value="">-- Select Duration --</option>
                            <option>1 Month</option>
                            <option>2 Months</option>
                            <option>3 Months</option>
                            <option>6 Months</option>
                        </select>
                        <small class="error" id="durationError"></small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="start_date" class="form-label">Available From <span class="star">*</span></label>
                        <input type="date" class="form-control" id="start_date" name="start_date">
                        <small class="error" id="start_dateError"></small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 4 : multiple checkboxes -->
        <div class="card form-section mb-4">
            <div class="card-header">4. Skills <span class="badge bg-light text-dark float-end" id="skillCount">0 selected</span></div>
            <div class="card-body">
                <p>Select the skills you know <span class="star">*</span></p>
                <div class="skills">
                    <label><input type="checkbox" name="skills[]" value="C"> C</label>
                    <label><input type="checkbox" name="skills[]" value="C++"> C++</label>
                    <label><input type="checkbox" name="skills[]" value="Java"> Java</label>
                    <label><input type="checkbox" name="skills[]" value="Python"> Python</label>
                    <label><input type="checkbox" name="skills[]" value="HTML/CSS"> HTML/CSS</label>
                    <label><input type="checkbox" name="skills[]" value="JavaScript"> JavaScript</label>
                    <label><input type="checkbox" name="skills[]" value="jQuery"> jQuery</label>
                    <label><input type="checkbox" name="skills[]" value="PHP"> PHP</label>
                    <label><input type="checkbox" name="skills[]" value="MySQL"> MySQL</label>
                    <label><input type="checkbox" name="skills[]" value="React"> React</label>
                    <label><input type="checkbox" name="skills[]" value="Git"> Git</label>
                    <label><input type="checkbox" name="skills[]" value="Figma"> Figma</label>
                </div>
                <small class="error" id="skillsError"></small>
            </div>
        </div>

        <!-- Section 5 : file upload -->
        <div class="card form-section mb-4">
            <div class="card-header">5. Documents and Other Details</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="photo" class="form-label">Upload Photo <span class="star">*</span></label>
                        <input type="file" class="form-control" id="photo" name="photo">
                        <small class="error" id="photoError"></small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="marks_card" class="form-label">Upload Latest Marks Card <span class="star">*</span></label>
                        <input type="file" class="form-control" id="marks_card" name="marks_card">
                        <small class="error" id="marks_cardError"></small>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="github" class="form-label">GitHub / LinkedIn Link (optional)</label>
                        <input type="text" class="form-control" id="github" name="github" placeholder="https://github.com/username">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label for="reason" class="form-label">About yourself / why you want this internship <span class="star">*</span></label>
                        <textarea class="form-control" id="reason" name="reason" rows="4" maxlength="500"></textarea>
                        <small class="error" id="reasonError"></small>
                        <small class="float-end" id="charCount">0 / 500</small>
                    </div>
                    <div class="col-md-12">
                        <input type="checkbox" id="agree" name="agree" value="yes">
                        <label for="agree">I declare that the above information is true. <span class="star">*</span></label>
                        <br><small class="error" id="agreeError"></small>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center">
            <input type="submit" class="btn btn-main" value="Save Application">
            <input type="reset" class="btn btn-secondary" value="Reset" id="btnReset">
        </div>
    </form>
</div>

<footer>
    InternHub | Department of CSE | 2026-2027
</footer>

<script src="js/script.js?v=2"></script>
</body>
</html>
