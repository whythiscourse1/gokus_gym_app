<?php
session_start();
// Security check
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include 'db.php'; 

// 1. Stats for Active Members (Only approved ones)
$active_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM members WHERE status = 'Active'"));

// 2. Expired Plans (Monthly plans past their date)
$expired_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as expired FROM members WHERE membership_type = 'MONTHLY' AND expiry_date < CURDATE() AND status = 'Active'"));

// 3. Revenue Calculation (Pulling from Sales Table for Integration)
$sales_rev = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM sales"));
$grand_total = $sales_rev['total'] ?? 0;

// 4. Expiring Soon (Next 7 days)
$soon_query = "SELECT COUNT(*) as soon FROM members WHERE membership_type = 'MONTHLY' AND expiry_date >= CURDATE() AND expiry_date <= DATE_ADD(CURDATE(), INTERVAL 7 DAY) AND status = 'Active'";
$soon_data = mysqli_fetch_assoc(mysqli_query($conn, $soon_query));

// 5. Count Pending Approvals for the Notification badge
$pending_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as pending FROM members WHERE status = 'Pending'"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Goku's Gym | Dashboard</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="dashboard-body">

    <div class="sidebar">
        <div class="sidebar-brand">
            <h2>🐉 Goku's Gym</h2>
        </div>
        <ul class="sidebar-menu">
            <li><a href="index.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
            
            <li>
                <a href="add_member.php"><i class="fas fa-user-check"></i> Approvals 
                <?php if($pending_data['pending'] > 0): ?>
                    <span style="background: #ff4d4d; color: #fff; padding: 2px 8px; border-radius: 50px; font-size: 0.7rem; margin-left: 5px;">
                        <?php echo $pending_data['pending']; ?>
                    </span>
                <?php endif; ?>
                </a>
            </li>
            
            <li><a href="renewal.php"><i class="fas fa-sync-alt"></i> Renewals</a></li>
            <li><a href="pos.php"><i class="fas fa-shopping-cart"></i> Shop (POS)</a></li>
            <li><a href="report.php"><i class="fas fa-file-invoice-dollar"></i> Report</a></li>
            <li><a href="logout.php" style="color: #ff4d4d;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <header>
            <div class="header-title">
                <h2>Admin Overview</h2>
            </div>
            <div class="breadcrumb">
                <span>Home</span> <i class="fas fa-chevron-right"></i> <span class="active-crumb">Dashboard</span>
            </div>
        </header>

        <main>
            
            <div class="cards-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
                <div class="card-single-box">
                    <div class="icon-box" style="background: #07da5f; color: #000; width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; border-radius: 8px; margin-bottom: 15px;">
                        <i class="fas fa-users"></i>
                    </div>
                    <small style="color: #666; font-weight: bold;">ACTIVE MEMBERS</small>
                    <h2 style="margin: 10px 0 0; font-size: 2rem;"><?php echo $active_data['total']; ?></h2>
                </div>
                
                <div class="card-single-box">
                    <div class="icon-box" style="background: #ff4d4d; color: #fff; width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; border-radius: 8px; margin-bottom: 15px;">
                        <i class="fas fa-user-times"></i>
                    </div>
                    <small style="color: #666; font-weight: bold;">EXPIRED PLANS</small>
                    <h2 style="margin: 10px 0 0; font-size: 2rem;"><?php echo $expired_data['expired']; ?></h2>
                </div>

                <div class="card-single-box" onclick="location.href='report.php'" style="cursor: pointer;">
                    <div class="icon-box" style="background: #174dff; color: #fff; width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; border-radius: 8px; margin-bottom: 15px;">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <small style="color: #666; font-weight: bold;">TOTAL REVENUE</small>
                    <h2 style="margin: 10px 0 0; font-size: 2rem;">₱<?php echo number_format($grand_total, 2); ?></h2>
                </div>

                <div class="card-single-box">
                    <div class="icon-box" style="background: var(--main-color); color: #000; width: 45px; height: 45px; display: flex; align-items: center; justify-content: center; border-radius: 8px; margin-bottom: 15px;">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <small style="color: #666; font-weight: bold;">EXPIRING SOON</small>
                    <h2 style="margin: 10px 0 0; font-size: 2rem;"><?php echo $soon_data['soon']; ?></h2>
                </div>
            </div>

            <div class="trainee-list-container" style="margin-top: 30px;">
                <div class="trainee-header">
                    <h3><i class="fas fa-user-clock" style="margin-right: 10px;"></i> Recently Approved Trainees</h3>
                </div>
                <div class="trainee-list">
                    <?php
                    // Only show APPROVED members here to match the Revenue logic
                    $list_result = mysqli_query($conn, "SELECT id, first_name, last_name, membership_type FROM members WHERE status = 'Active' ORDER BY id DESC LIMIT 5");
                    
                    if(mysqli_num_rows($list_result) > 0) {
                        while($row = mysqli_fetch_assoc($list_result)) { 
                            $display_name = $row['first_name'] . " " . $row['last_name'];
                            ?>
                            <div class="trainee-row" style="display: flex; justify-content: space-between; align-items: center; padding: 15px; border-bottom: 1px solid #eee;">
                                <div>
                                    <h4 style="margin: 0;"><?php echo htmlspecialchars($display_name); ?></h4>
                                    <small style="color: #999;">UUID: GYM-<?php echo str_pad($row['id'], 5, '0', STR_PAD_LEFT); ?></small>
                                </div>
                                <div>
                                    <span class="badge" style="color: var(--main-color); font-weight: bold; border: 1px solid var(--main-color); padding: 5px 10px; border-radius: 4px; font-size: 0.7rem;">
                                        <?php echo $row['membership_type']; ?>
                                    </span>
                                </div>
                            </div>
                        <?php } 
                    } else {
                        echo "<div style='padding:60px; text-align:center; color:#999;'>No active members yet. Go to 'Approvals' to add some!</div>";
                    } ?>
                </div>
            </div>
        </main>
    </div>
</body>
</html>