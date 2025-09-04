<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");
include 'db.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT time_remaining FROM computers WHERE id = $id");
$row = mysqli_fetch_assoc($result);

if ($row['time_remaining'] >= 999999) {
    echo "Open Time";
} else {
    echo $row['time_remaining'];
}
?> 