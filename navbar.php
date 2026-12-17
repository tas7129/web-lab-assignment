<?php
// navigation bar - links change depending on who is logged in
$page = basename($_SERVER["PHP_SELF"]);
?>
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">InternHub</a>
        <ul class="navbar-nav ms-auto flex-row gap-3">
        <?php if (isset($_SESSION["role"]) && $_SESSION["role"] == "student") { ?>
            <li class="nav-item"><a class="nav-link <?php if ($page == "my_application.php") echo "active"; ?>" href="my_application.php">My Application</a></li>
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout (<?php echo $_SESSION["usn"]; ?>)</a></li>
        <?php } else if (isset($_SESSION["role"]) && $_SESSION["role"] == "admin") { ?>
            <li class="nav-item"><a class="nav-link <?php if ($page == "applications.php") echo "active"; ?>" href="applications.php">All Applications</a></li>
            <li class="nav-item"><a class="nav-link" href="logout.php">Logout (Admin)</a></li>
        <?php } else { ?>
            <li class="nav-item"><a class="nav-link <?php if ($page == "index.php") echo "active"; ?>" href="index.php">Login</a></li>
            <li class="nav-item"><a class="nav-link <?php if ($page == "signup.php") echo "active"; ?>" href="signup.php">Sign Up</a></li>
        <?php } ?>
        </ul>
    </div>
</nav>
