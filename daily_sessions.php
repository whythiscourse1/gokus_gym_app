<?php 
include 'db.php'; 
// We are only selecting members who joined or "checked in" TODAY
// We use CURDATE() to ensure the list resets every morning at midnight
$query = "SELECT id, first_name, middle_name, last_name, membership_type, fee, joined_date 
          FROM members 
          WHERE DATE(joined_date) = CURDATE() 
          ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daily Sessions - Goku's Gym</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* ... Keep your existing CSS styles ... */
        .empty-state { text-align:center; padding: 80px; color: #555; }
        .empty-state i { font-size: 3rem; margin-bottom: 20px; display: block; color: #333; }
    </style>
</head>
<body class="dashboard-body">

    <div class="sidebar">
        <div class="sidebar-brand"><h2>🐉 Goku's Gym</h2></div>
        <ul class="sidebar-menu">
            <li><a href="index.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="add_member.php"><i class="fas fa-user-plus"></i> Add Members</a></li>
            <li><a href="renewal.php"><i class="fas fa-history"></i> Renewal</a></li>
            <li><a href="daily_sessions.php" class="active"><i class="fas fa-user-clock"></i> Daily Sessions</a></li>
            <li><a href="pos.php"><i class="fas fa-shopping-cart"></i> Shop (POS)</a></li>
            <li><a href="report.php"><i class="fas fa-file-invoice-dollar"></i> Report</a></li>
            <li><a href="logout.php" style="color: #ff4d4d; font-weight: bold;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <header style="margin-bottom: 50px;">
            <div class="header-title"><h2>TODAY'S ATTENDANCE</h2></div>
            <div class="breadcrumb">
                <span>Home</span> <i class="fas fa-chevron-right"></i> <span style="color: var(--main-color);">Daily Reset List</span>
            </div>
        </header>

        <main>
            <div class="trainee-list-container">
                <div class="trainee-header" style="padding: 30px 40px; display: flex; justify-content: space-between; align-items: center;">
                    <h3>
                        <i class="fas fa-calendar-day" style="margin-right: 15px; color: var(--main-color);"></i> 
                        SESSIONS FOR <?php echo date('F d, Y'); ?>
                    </h3>

                    <div class="search-container">
                        <input type="text" id="walkInSearch" onkeyup="filterWalkIns()" placeholder="Search today's visits...">
                        <i class="fas fa-search"></i>
                    </div>
                </div>
                
                <div class="renewal-wrapper" style="padding: 0 40px 40px;">
                    <table class="session-data-table" id="walkInTable">
                        <thead>
                            <tr>
                                <th>Trainee ID</th>
                                <th>Fullname</th>
                                <th>Plan Type</th>
                                <th>Fee</th>
                                <th>Check-in Time</th>
                                <th style="text-align: center;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if(mysqli_num_rows($result) > 0) {
                                while($row = mysqli_fetch_assoc($result)) {
                                    $type = strtoupper($row['membership_type']);
                                    $type_class = ($type == 'STUDENT') ? 'type-student' : 'type-regular';
                                    $fullName = htmlspecialchars($row['first_name'] . " " . (!empty($row['middle_name']) ? $row['middle_name'] . " " : "") . $row['last_name']);
                            ?>
                            <tr>
                                <td style="color: var(--main-color); font-family: monospace;">
                                    CA-<?php echo str_pad($row['id'], 6, '0', STR_PAD_LEFT); ?>
                                </td>
                                <td>
                                    <div style="font-weight: bold; font-size: 1.1rem;"><?php echo $fullName; ?></div>
                                </td>
                                <td>
                                    <span class="badge-type <?php echo $type_class; ?>">
                                        <?php echo $type; ?>
                                    </span>
                                </td>
                                <td class="fee-glow">₱<?php echo number_format($row['fee'], 2); ?></td>
                                <td style="color: #888;">Today</td>
                                <td style="text-align: center;">
                                    <span style="color: #4ade80;"><i class="fas fa-check-circle"></i> Recorded</span>
                                </td>
                            </tr>
                            <?php } } else { ?>
                                <tr>
                                    <td colspan='6' class="empty-state">
                                        <i class="fas fa-clipboard-list"></i>
                                        No sessions recorded yet for today.<br>
                                        <small>New walk-ins or checked-in members will appear here.</small>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    
    <script>
        // Keep your filterWalkIns() function here
    </script>
</body>
</html>