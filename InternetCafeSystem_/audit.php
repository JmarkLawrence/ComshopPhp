<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");
include 'db.php';

$logs = mysqli_query($conn, "SELECT * FROM audit_logs ORDER BY timestamp DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Audit Logs - Internet Cafe System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="dashboard-body">
    <div class="sidebar">
        <h2>Welcome, <?php echo $_SESSION['user']; ?></h2>
        <a href="index.php">Back to Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main-content">
        <div class="audit-container">
            <h2>Audit Logs</h2>
            <table class="audit-table">
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>Computer</th>
                        <th>Action</th>
                        <th>User</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($logs)) { ?>
                        <tr>
                            <td><?php echo date('Y-m-d H:i:s', strtotime($row['timestamp'])); ?></td>
                            <td><?php echo $row['computer_name']; ?></td>
                            <td><?php echo $row['action']; ?></td>
                            <td><?php echo $row['username']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html> 