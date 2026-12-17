<?php
// Database connection (same as lab experiment)
// Change these values after creating the database on the hosting site
$con = mysqli_connect("localhost", "root", "", "internshipdb");

// Check connection
if (mysqli_connect_errno()) {
    echo "Failed to connect to MySQL: " . mysqli_connect_error();
    exit();
}
?>
