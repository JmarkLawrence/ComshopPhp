<?php
session_start();
if (!isset($_SESSION['user'])) {
    die('Not authorized');
}

include 'db.php';

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $result = mysqli_query($conn, "SELECT balance, time_remaining FROM computers WHERE id = '$id'");
    
    if ($row = mysqli_fetch_assoc($result)) {
        if ($row['time_remaining'] >= 999999) {
            echo "Open Time";
        } else {
            echo $row['balance'];
        }
    }
}
?> 