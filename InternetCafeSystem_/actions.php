<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");
include 'db.php';

$id = $_POST['id'];
$username = $_SESSION['user'];

// Get computer name for the log
$computer_query = mysqli_query($conn, "SELECT computer_name FROM computers WHERE id = $id");
$computer = mysqli_fetch_assoc($computer_query);
$computer_name = $computer['computer_name'];

if (isset($_POST['add'])) {
    mysqli_query($conn, "UPDATE computers SET time_remaining = time_remaining + 60 WHERE id = $id");
    mysqli_query($conn, "INSERT INTO audit_logs (username, computer_name, action, timestamp) 
                        VALUES ('$username', '$computer_name', 'Added 1 hour', NOW())");
} elseif (isset($_POST['remove'])) {
    mysqli_query($conn, "UPDATE computers SET time_remaining = GREATEST(time_remaining - 60, 0) WHERE id = $id");
    mysqli_query($conn, "INSERT INTO audit_logs (username, computer_name, action, timestamp) 
                        VALUES ('$username', '$computer_name', 'Removed 1 hour', NOW())");
} elseif (isset($_POST['open'])) {
    mysqli_query($conn, "UPDATE computers SET time_remaining = 999999 WHERE id = $id");
    mysqli_query($conn, "INSERT INTO audit_logs (username, computer_name, action, timestamp) 
                        VALUES ('$username', '$computer_name', 'Set to Open Time', NOW())");
} elseif (isset($_POST['reset'])) {
    mysqli_query($conn, "UPDATE computers SET time_remaining = 0, balance = 0 WHERE id = $id");
    mysqli_query($conn, "INSERT INTO audit_logs (username, computer_name, action, timestamp) 
                        VALUES ('$username', '$computer_name', 'Reset computer', NOW())");
} elseif (isset($_POST['update_minute'])) {
    mysqli_query($conn, "UPDATE computers SET time_remaining = GREATEST(time_remaining - 1, 0) WHERE id = $id");
}
header("Location: index.php");
