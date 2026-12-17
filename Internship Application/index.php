<?php
session_start();
include "db.php";
include "admin_details.php";

// if already logged in, go to the correct page
if (isset($_SESSION["role"])) {
    if ($_SESSION["role"] == "admin") {
        header("Location: applications.php");
    } else {
        header("Location: my_application.php");
    }
    exit();
}

$error = "";
$message = "";
if (isset($_GET["registered"])) {
    $message = "Account created successfully. Please log in.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role     = $_POST["role"];
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if ($username == "" || $password == "") {
        $error = "Please enter all the details.";
    } else if ($role == "admin") {
        // admin login (details are in admin_details.php)
        if ($admin_password == "CHANGE_THIS_PASSWORD") {
            $error = "Admin password is not set yet. Change it in admin_details.php";
        } else if ($username == $admin_username && $password == $admin_password) {
            $_SESSION["role"] = "admin";
            header("Location: applications.php");
            exit();
        } else {
            $error = "Wrong admin username or password.";
        }
    } else {
        // student login using USN and password
        $usn = strtoupper(mysqli_real_escape_string($con, $username));
        $query = mysqli_query($con, "SELECT * FROM students WHERE usn='$usn'");
        $student = mysqli_fetch_assoc($query);

        if ($student && password_verify($password, $student["password"])) {
            $_SESSION["role"]       = "student";
            $_SESSION["student_id"] = $student["id"];
            $_SESSION["name"]       = $student["name"];
            $_SESSION["usn"]        = $student["usn"];
            $_SESSION["email"]      = $student["email"];
            header("Location: my_application.php");
            exit();
        } else {
            $error = "Wrong USN or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - InternHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css?v=2" rel="stylesheet" type="text/css" />
    <script src="js/jquery-3.7.1.min.js"></script>
</head>
<body>

<?php include "navbar.php"; ?>

<header class="banner text-center">
    <h1 id="heading">Online Internship Application</h1>
    <p>Summer Internship Program 2027 | Department of CSE</p>
</header>

<div class="container my-5">
    <div class="login-box" id="loginBox">
        <h3 class="text-center mb-3">Login</h3>

        <?php if ($message != "") { ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php } ?>
        <?php if ($error != "") { ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php } ?>

        <form id="loginForm" method="post" action="index.php">
            <p class="mb-2">Login as</p>
            <div class="role-options mb-3">
                <label class="role-option selected" id="studentOption">
                    <input type="radio" name="role" value="student" checked> Student
                </label>
                <label class="role-option" id="adminOption">
                    <input type="radio" name="role" value="admin"> Admin
                </label>
            </div>

            <div class="mb-3">
                <label for="username" class="form-label" id="userLabel">USN</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="eg. 1CR23CS001">
                <small class="error" id="usernameError"></small>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter password">
                <small class="error" id="passwordError"></small>
            </div>

            <input type="submit" class="btn btn-main w-100" value="Login">
        </form>

        <p class="text-center mt-3 mb-0" id="signupText">
            New student? <a href="signup.php">Create an account</a>
        </p>
    </div>
</div>

<footer>
    InternHub | Department of CSE | 2026-2027
</footer>

<script src="js/script.js?v=2"></script>
</body>
</html>
