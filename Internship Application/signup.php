<?php
session_start();
include "db.php";

$errors = array();
$name = "";
$usn = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = htmlspecialchars(trim($_POST["name"]));
    $usn      = strtoupper(htmlspecialchars(trim($_POST["usn"])));
    $email    = htmlspecialchars(trim($_POST["email"]));
    $password = $_POST["password"];
    $confirm  = $_POST["confirm"];

    // validation
    if ($name == "" || !preg_match("/^[a-zA-Z ]+$/", $name)) {
        $errors[] = "Please enter a valid name (only letters).";
    }
    if (strlen($usn) != 10 || !ctype_alnum($usn)) {
        $errors[] = "USN should be 10 characters (letters and numbers only).";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password should have at least 6 characters.";
    }
    if ($password != $confirm) {
        $errors[] = "Passwords do not match.";
    }

    // check if the USN already has an account
    if (sizeof($errors) == 0) {
        $check = mysqli_query($con, "SELECT id FROM students WHERE usn='$usn'");
        if (mysqli_num_rows($check) > 0) {
            $errors[] = "An account with USN $usn already exists. Please log in.";
        }
    }

    // save the student (password is stored as a hash, not as plain text)
    if (sizeof($errors) == 0) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $nameSafe  = mysqli_real_escape_string($con, $name);
        $emailSafe = mysqli_real_escape_string($con, $email);
        $sql = "INSERT INTO students (name, usn, email, password) VALUES ('$nameSafe', '$usn', '$emailSafe', '$hash')";

        if (mysqli_query($con, $sql)) {
            header("Location: index.php?registered=1");
            exit();
        } else {
            $errors[] = "Error while creating account: " . mysqli_error($con);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - InternHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css?v=2" rel="stylesheet" type="text/css" />
    <script src="js/jquery-3.7.1.min.js"></script>
</head>
<body>

<?php include "navbar.php"; ?>

<header class="banner text-center">
    <h1 id="heading">Student Sign Up</h1>
    <p>Create an account to fill your internship application</p>
</header>

<div class="container my-5">
    <div class="login-box" id="loginBox">
        <h3 class="text-center mb-3">Create Account</h3>

        <?php if (sizeof($errors) > 0) { ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php for ($i = 0; $i < sizeof($errors); $i++) { ?>
                        <li><?php echo $errors[$i]; ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>

        <form id="signupForm" method="post" action="signup.php">
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo $name; ?>" placeholder="Enter your full name">
                <small class="error" id="nameError"></small>
            </div>
            <div class="mb-3">
                <label for="usn" class="form-label">USN</label>
                <input type="text" class="form-control" id="usn" name="usn" value="<?php echo $usn; ?>" placeholder="eg. 1CR23CS001" maxlength="10">
                <small class="error" id="usnError"></small>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="text" class="form-control" id="email" name="email" value="<?php echo $email; ?>" placeholder="example@gmail.com">
                <small class="error" id="emailError"></small>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="At least 6 characters">
                <small class="error" id="passwordError"></small>
            </div>
            <div class="mb-3">
                <label for="confirm" class="form-label">Confirm Password</label>
                <input type="password" class="form-control" id="confirm" name="confirm" placeholder="Enter the password again">
                <small class="error" id="confirmError"></small>
            </div>

            <input type="submit" class="btn btn-main w-100" value="Sign Up">
        </form>

        <p class="text-center mt-3 mb-0">Already have an account? <a href="index.php">Log in</a></p>
    </div>
</div>

<footer>
    InternHub | Department of CSE | 2026-2027
</footer>

<script src="js/script.js?v=2"></script>
</body>
</html>
