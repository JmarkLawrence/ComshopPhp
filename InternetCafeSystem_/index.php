<?php
session_start();
if (!isset($_SESSION['user'])) header("Location: login.php");
include 'db.php';
$computers = mysqli_query($conn, "SELECT * FROM computers");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Internet Cafe System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="dashboard-body">
    <div class="sidebar">
        <h2>Welcome, <?php echo $_SESSION['user']; ?></h2>
        <a href="audit.php">View Audit Logs</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main-content">
        <div class="computer-grid">
        <?php while ($row = mysqli_fetch_assoc($computers)) { ?>
            <div class="computer-card">
                <h3><?php echo $row['computer_name']; ?></h3>
                <p>Status: <span class="status <?php echo ($row['time_remaining'] == 0 && $row['balance'] == 0) ? 'offline' : 'online'; ?>">
                    <?php echo ($row['time_remaining'] == 0 && $row['balance'] == 0) ? 'Offline' : 'Online'; ?>
                </span></p>
                <p>Time: <span class="timer" id="timer-<?php echo $row['id']; ?>">
                    <?php echo ($row['time_remaining'] >= 999999) ? 'Open Time' : $row['time_remaining'] . ' mins'; ?>
                </span><span class="seconds" id="seconds-<?php echo $row['id']; ?>"></span></p>
                <p>Balance: <span class="balance" id="balance-<?php echo $row['id']; ?>">
                    <?php echo ($row['time_remaining'] >= 999999) ? 'Open Time' : '₱' . number_format($row['balance'], 2); ?>
                </span></p>
                <form method="POST" action="actions.php">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <button name="add">+1 hour</button>
                    <button name="remove">-1 hour</button>
                    <button name="open">Open Time</button>
                    <button name="reset">Reset</button>
                </form>
            </div>
        <?php } ?>
        </div>
    </div>

    <script>
    // Store intervals for each computer
    const intervals = {};
    // Store current minutes for each computer
    const currentMinutes = {};
    // Store current balance for each computer
    const currentBalance = {};

    function updateTimers() {
        const timers = document.querySelectorAll('.timer');
        timers.forEach(timer => {
            const computerId = timer.id.split('-')[1];
            if (!timer.classList.contains('open-time')) {
                fetch('get_time.php?id=' + computerId)
                    .then(response => response.text())
                    .then(data => {
                        if (data === 'Open Time') {
                            timer.textContent = 'Open Time';
                            timer.classList.add('open-time');
                            document.getElementById('seconds-' + computerId).textContent = '';
                            document.getElementById('balance-' + computerId).textContent = 'Open Time';
                            // Clear interval if exists
                            if (intervals[computerId]) {
                                clearInterval(intervals[computerId]);
                                delete intervals[computerId];
                            }
                            delete currentMinutes[computerId];
                            delete currentBalance[computerId];
                        } else {
                            const minutes = parseInt(data);
                            currentMinutes[computerId] = minutes;
                            if (minutes > 0) {
                                timer.textContent = minutes + ' mins';
                                timer.classList.remove('open-time');
                                // Start seconds countdown if not already running
                                if (!intervals[computerId]) {
                                    startSecondsCountdown(computerId);
                                }
                            } else {
                                timer.textContent = '0 mins';
                                timer.classList.remove('open-time');
                                document.getElementById('seconds-' + computerId).textContent = '';
                                // Clear interval if exists
                                if (intervals[computerId]) {
                                    clearInterval(intervals[computerId]);
                                    delete intervals[computerId];
                                }
                                delete currentMinutes[computerId];
                                delete currentBalance[computerId];
                            }
                        }
                    });
            }
        });
    }

    function startSecondsCountdown(computerId) {
        const secondsElement = document.getElementById('seconds-' + computerId);
        const timerElement = document.getElementById('timer-' + computerId);
        const balanceElement = document.getElementById('balance-' + computerId);
        
        // Calculate seconds based on the last update
        const now = new Date();
        let seconds = 60 - (now.getSeconds() % 60);
        secondsElement.textContent = ' : ' + seconds + 's';

        // Clear any existing interval
        if (intervals[computerId]) {
            clearInterval(intervals[computerId]);
        }

        // Start new interval
        intervals[computerId] = setInterval(() => {
            if (seconds > 1) {
                seconds--;
                secondsElement.textContent = ' : ' + seconds + 's';
            } else {
                // When seconds reach 0, reduce minutes
                if (currentMinutes[computerId] > 0) {
                    currentMinutes[computerId]--;
                    timerElement.textContent = currentMinutes[computerId] + ' mins';
                    seconds = 60;
                    secondsElement.textContent = ' : ' + seconds + 's';
                    
                    // Update server and get new balance
                    fetch('actions.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: 'id=' + computerId + '&update_minute=1'
                    })
                    .then(() => {
                        // Get updated balance
                        return fetch('get_balance.php?id=' + computerId);
                    })
                    .then(response => response.text())
                    .then(balance => {
                        if (balance !== 'Open Time') {
                            balanceElement.textContent = '₱' + parseFloat(balance).toFixed(2);
                        }
                    });
                } else {
                    secondsElement.textContent = '';
                    clearInterval(intervals[computerId]);
                    delete intervals[computerId];
                    updateTimers();
                }
            }
        }, 1000);
    }

    // Update timers every 10 seconds for testing (change back to 60000 for production)
    setInterval(updateTimers, 10000);
    // Initial update
    updateTimers();
    </script>
</body>
</html>
