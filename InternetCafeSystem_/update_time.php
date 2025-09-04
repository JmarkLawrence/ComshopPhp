<?php
include 'db.php';

// Log the update
$log_file = 'time_updates.log';
$timestamp = date('Y-m-d H:i:s');
file_put_contents($log_file, "[$timestamp] Time update running\n", FILE_APPEND);

// Update time for all computers that are not in Open Time mode
$result = mysqli_query($conn, "UPDATE computers 
                    SET time_remaining = GREATEST(time_remaining - 1, 0) 
                    WHERE time_remaining < 999999 AND time_remaining > 0");

// Log the number of computers updated
$affected = mysqli_affected_rows($conn);
file_put_contents($log_file, "[$timestamp] Updated $affected computers\n", FILE_APPEND);
?> 