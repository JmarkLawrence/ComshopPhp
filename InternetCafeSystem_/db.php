<?php
$conn = mysqli_connect("localhost", "root", "", "internetcafe");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
