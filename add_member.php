<?php 
include 'db.php'; 
session_start();

// Security: Only Admin can access
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Member Approvals - Goku's Gym</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --main-color: #ff8c00; }
        .approval-table { width: 100%; border-collapse: separate; border-spacing: 0 15px; color: #fff; }
        .approval-table th { padding: 20px; text-align: left; color: #888; text-transform: uppercase; font-size: 0.9rem; }
        .approval-table tr { background: #111; transition: 0.3s; }
        .approval-table tr:hover { background: #1a1a1a; }
        .approval-table td { padding: 25px 20px; border-top: 1px solid #333; border-bottom: 1px solid #333; }
        .approval-table td:first-child { border-left: 4px solid var(--main-color); border-radius: 12px 0 0 12px; }
        .approval-table td:last-child { border-radius: 0 12px 12px 0; }
        
        .btn-approve { background: var(--main-color); color: #000; padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: 900; text-transform: uppercase; font-size: 0.75rem; transition: 0.2s; }
        .btn-approve:hover { background: #fff; transform: translateY(-2px); }
        
        .btn-reject { background: #ff4d4d; color: #fff; padding: 12px 25px; border-radius: 8px; text-decoration: none; font-weight: bold; margin-left: 10px; font-size: 0.75rem; transition: 0.2s; }
        .btn-reject:hover { background: #b30000; }

        .msg-alert { background: #27ae60; color: #fff; padding: 15px; border-radius: 10px; margin-bottom: 25px; text-align: center; font-weight: bold; border-left: 5px solid #1e8449; }
    </style>
</head>
<body class="dashboard-body">

    <div class="sidebar">
        <div class="sidebar-brand"><h2>🐉 Goku's Gym</h2></div>
        <ul class="sidebar-menu">
            <li><a href="index.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="add_member.php" class="active"><i class="fas fa-user-check"></i> Pending Approvals</a></li>
            <li><a href="renewal.php"><i class="fas fa-sync-alt"></i> Renewals</a></li>
            <li><a href="pos.php"><i class="fas fa-shopping-cart"></i> Shop (POS)</a></li>
            <li><a href="report.php"><i class="fas fa-file-invoice-dollar"></i> Report</a></li>
            <li><a href="logout.php" style="color: #ff4d4d;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <header style="margin-bottom: 50px;">
            <div class="header-title"><h2>MEMBER APPROVALS</h2></div>
            <div class="breadcrumb">
                <span style="color: #888;">Admin</span> <i class="fas fa-chevron-right" style="font-size: 0.8rem; margin: 0 8px;"></i> <span style="color: var(--main-color); font-weight: bold;">Verify Registrations</span>
            </div>
        </header>

        <main>
            <?php if(isset($_GET['msg'])) { echo "<div class='msg-alert'><i class='fas fa-check-circle'></i> ".$_GET['msg']."</div>"; } ?>
            
            <div class="trainee-list-container" style="max-width: 1400px; margin: 0 auto; border-radius: 20px; background: rgba(0,0,0,0.3); backdrop-filter: blur(10px);">
                <div class="trainee-header" style="padding: 35px 50px;">
                    <h3 style="color: var(--main-color); margin: 0; text-transform: uppercase; letter-spacing: 1px;">
                        <i class="fas fa-user-clock" style="margin-right: 20px;"></i> Pending Registration Queue
                    </h3>
                </div>

                <div style="padding: 0 50px 50px 50px;">
                    <table class="approval-table">
                        <thead>
                            <tr>
                                <th>Trainee Name</th>
                                <th>Plan Type</th>
                                <th>Fee Amount</th>
                                <th>Username</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Fetching only 'Pending' members
                            $sql = "SELECT id, first_name, last_name, membership_type, membership_fee, username FROM members WHERE status = 'Pending' ORDER BY id DESC";
                            $result = mysqli_query($conn, $sql);

                            if (mysqli_num_rows($result) > 0) {
                                while($row = mysqli_fetch_assoc($result)) {
                                    echo "<tr>";
                                    echo "<td style='font-weight: bold; font-size: 1.1rem;'>" . $row['first_name'] . " " . $row['last_name'] . "</td>";
                                    echo "<td><span style='background: #333; padding: 5px 12px; border-radius: 5px; font-size: 0.8rem;'>" . $row['membership_type'] . "</span></td>";
                                    echo "<td style='color: var(--main-color); font-weight: 900; font-size: 1.1rem;'>₱" . number_format($row['membership_fee'], 2) . "</td>";
                                    echo "<td style='color: #666;'>@" . $row['username'] . "</td>";
                                    echo "<td style='text-align: right;'>
                                            <a href='approve_process.php?id=" . $row['id'] . "' class='btn-approve' onclick='return confirm(\"Confirm Payment & Activate Member?\")'>
                                                <i class='fas fa-check'></i> Approve
                                            </a>
                                            <a href='reject_process.php?id=" . $row['id'] . "' class='btn-reject' onclick='return confirm(\"Are you sure you want to reject this registration?\")'>
                                                <i class='fas fa-times'></i> Reject
                                            </a>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' style='text-align:center; padding: 80px; color: #555; font-size: 1.2rem;'>
                                        <i class='fas fa-inbox' style='display:block; font-size: 3rem; margin-bottom: 20px;'></i>
                                        Queue is empty. No pending registrations found.
                                      </td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>