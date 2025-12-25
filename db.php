<?php
$conn = mysqli_connect("localhost", "root", "225533", "library_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
