<?php 
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include 'db.php'; 

// --- FILTER LOGIC ---
$selected_month = isset($_GET['filter_month']) ? $_GET['filter_month'] : date('m');
$selected_year = isset($_GET['filter_year']) ? $_GET['filter_year'] : date('Y');

// Filter by the date the SALE was recorded
$sales_filter = " WHERE MONTH(sale_date) = '$selected_month' AND YEAR(sale_date) = '$selected_year'";

// 1. Total Revenue (Approvals + POS + Renewals)
$rev_query = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM sales $sales_filter"));
$grand_total = $rev_query['total'] ?? 0;

// 2. Breakdown: Membership Revenue (Matches 'Membership' or 'Approval')
$mem_rev_query = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM sales $sales_filter AND (description LIKE 'Membership%' OR description LIKE 'Approval%')"));
$mem_total = $mem_rev_query['total'] ?? 0;

// 3. Breakdown: POS/Shop Revenue (Anything that is NOT membership/approval)
$shop_rev_query = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM sales $sales_filter AND description NOT LIKE 'Membership%' AND description NOT LIKE 'Approval%'"));
$shop_total = $shop_rev_query['total'] ?? 0;

// 4. Counts: Active Members
$active_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM members WHERE status = 'Active'"));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Revenue Report - Goku's Gym</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --main-color: #ff8c00; }
        .filter-pill { background: #111; padding: 10px 20px; border-radius: 50px; border: 1px solid #333; display: flex; align-items: center; gap: 10px; }
        .filter-select { background: none; border: none; color: #fff; font-weight: bold; outline: none; cursor: pointer; }
        .filter-btn { background: var(--main-color); border: none; color: #000; padding: 5px 12px; border-radius: 20px; cursor: pointer; font-size: 0.8rem; }
        
        .report-card { transition: 0.3s; cursor: default; }
        .report-card:hover { transform: translateY(-5px); background: #1a1a1a !important; }
        
        .history-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .history-table th { color: #888; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; padding: 15px; border-bottom: 2px solid #333; }
        .history-table td { padding: 15px; border-bottom: 1px solid #222; }
        
        .empty-state { text-align: center; padding: 50px; color: #555; }

        /* --- FIX: PRINT STYLES FOR EXPORT --- */
        @media print {
            .sidebar, .filter-pill, button, .fas.fa-print, .header-title small { display: none !important; }
            .main-content { margin-left: 0 !important; padding: 0 !important; width: 100% !important; background: #fff !important; }
            body { background: #fff !important; color: #000 !important; }
            .report-card, .trainee-list-container { 
                background: #fff !important; 
                border: 1px solid #ddd !important; 
                color: #000 !important;
                box-shadow: none !important;
            }
            .history-table th { color: #000 !important; border-bottom: 2px solid #000 !important; }
            .history-table td { color: #000 !important; border-bottom: 1px solid #ddd !important; }
            h1, h2, h3, p, small, span { color: #000 !important; }
            .total-collected-box { border: 2px solid #000 !important; }
        }
    </style>
</head>
<body class="dashboard-body">

    <div class="sidebar">
        <div class="sidebar-brand"><h2>🐉 Goku's Gym</h2></div>
        <ul class="sidebar-menu">
            <li><a href="index.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="add_member.php"><i class="fas fa-user-check"></i> Approvals</a></li>
            <li><a href="renewal.php"><i class="fas fa-sync-alt"></i> Renewals</a></li>
            <li><a href="pos.php"><i class="fas fa-shopping-cart"></i> Shop (POS)</a></li>
            <li><a href="report.php" class="active"><i class="fas fa-file-invoice-dollar"></i> Report</a></li>
            <li><a href="logout.php" style="color: #ff4d4d;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px;">
            <div class="header-title">
                <h2 style="margin:0;">REVENUE MONITORING</h2>
                <small style="color:#666;">Revenue For This Month</small>
            </div>
            
            <form method="GET" action="report.php" class="filter-pill">
                <i class="fas fa-calendar-alt" style="color: var(--main-color);"></i>
                <select name="filter_month" class="filter-select">
                    <?php
                    for ($m = 1; $m <= 12; $m++) {
                        $mVal = str_pad($m, 2, '0', STR_PAD_LEFT);
                        $selected = ($mVal == $selected_month) ? 'selected' : '';
                        echo "<option value='$mVal' $selected>".date('F', mktime(0,0,0,$m,1))."</option>";
                    }
                    ?>
                </select>
                <select name="filter_year" class="filter-select">
                    <option value="2026" <?php if($selected_year == '2026') echo 'selected'; ?>>2026</option>
                    <option value="2025" <?php if($selected_year == '2025') echo 'selected'; ?>>2025</option>
                </select>
                <button type="submit" class="filter-btn">Apply</button>
            </form>
        </header>

        <main>
            
            <div class="total-collected-box" style="background: #111; padding: 50px; border-radius: 20px; text-align: center; border: 1px solid #333; position: relative; overflow: hidden; margin-bottom: 30px;">
                <div style="position: absolute; top: -20px; right: -20px; font-size: 10rem; color: rgba(255,255,255,0.02); pointer-events: none;">₱</div>
                <small style="color: var(--main-color); letter-spacing: 4px; font-weight: bold; text-transform: uppercase;">Total Collected Revenue</small>
                <h1 style="font-size: 5rem; color: #fff; margin: 15px 0; font-weight: 900;">₱<?php echo number_format($grand_total, 2); ?></h1>
                <div style="display: inline-block; background: rgba(39, 174, 96, 0.1); color: #2ecc71; padding: 8px 20px; border-radius: 50px; font-size: 0.9rem;">
                    <i class="fas fa-trending-up"></i> Collected via System
                </div>
            </div>

            <div class="report-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                <div class="report-card" style="background: #111; padding: 30px; border-radius: 15px; border-bottom: 4px solid #ff8c00;">
                    <i class="fas fa-id-card-alt" style="color: #ff8c00; font-size: 1.5rem; margin-bottom: 15px;"></i>
                    <h3 style="color: #888; margin: 0; font-size: 0.9rem;">MEMBERSHIPS</h3>
                    <h2 style="color: #fff; font-size: 2rem; margin: 10px 0;">₱<?php echo number_format($mem_total, 2); ?></h2>
                    <p style="color: #444; font-size: 0.8rem; margin: 0;">Approvals & Renewals</p>
                </div>
                
                <div class="report-card" style="background: #111; padding: 30px; border-radius: 15px; border-bottom: 4px solid #27ae60;">
                    <i class="fas fa-shopping-bag" style="color: #27ae60; font-size: 1.5rem; margin-bottom: 15px;"></i>
                    <h3 style="color: #888; margin: 0; font-size: 0.9rem;">POS SALES</h3>
                    <h2 style="color: #fff; font-size: 2rem; margin: 10px 0;">₱<?php echo number_format($shop_total, 2); ?></h2>
                    <p style="color: #444; font-size: 0.8rem; margin: 0;">Gym Shop Revenue</p>
                </div>
                
                <div class="report-card" style="background: #111; padding: 30px; border-radius: 15px; border-bottom: 4px solid #3498db;">
                    <i class="fas fa-users" style="color: #3498db; font-size: 1.5rem; margin-bottom: 15px;"></i>
                    <h3 style="color: #888; margin: 0; font-size: 0.9rem;">ACTIVE MEMBERS</h3>
                    <h2 style="color: #fff; font-size: 2rem; margin: 10px 0;"><?php echo $active_count['count']; ?></h2>
                    <p style="color: #444; font-size: 0.8rem; margin: 0;">Currently Enrolled</p>
                </div>
            </div>

            <div class="trainee-list-container" style="margin-top: 30px; background: rgba(0,0,0,0.3); border-radius: 20px; padding: 40px; border: 1px solid #222;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 style="color: var(--main-color); margin: 0; letter-spacing: 1px; text-transform: uppercase;">
                        <i class="fas fa-history" style="margin-right: 10px;"></i> Transaction Audit Log
                    </h3>
                    <button onclick="window.print()" style="background: #222; border: 1px solid #444; color: #fff; padding: 8px 15px; border-radius: 8px; cursor: pointer;">
                        <i class="fas fa-print"></i> Export to PDF
                    </button>
                </div>

                <table class="history-table">
                    <thead>
                        <tr>
                            <th style="text-align: left;">Date & Time</th>
                            <th style="text-align: left;">Description</th>
                            <th style="text-align: left;">Items Purchased</th>
                            <th style="text-align: right;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $history = mysqli_query($conn, "SELECT * FROM sales $sales_filter ORDER BY sale_date DESC");
                        if(mysqli_num_rows($history) > 0) {
                            while($item = mysqli_fetch_assoc($history)) {
                                echo "<tr>";
                                echo "<td style='color: #666;'>".date('M d, Y | h:i A', strtotime($item['sale_date']))."</td>";
                                echo "<td style='font-weight: bold;'>".$item['description']."</td>";
                                // Show specific items (Vitamilk, etc.) if available
                                echo "<td style='color: #aaa;'>".($item['item_name'] ?? '-')."</td>";
                                echo "<td style='text-align: right; color: #4ade80; font-weight:bold; font-size: 1.1rem;'>₱".number_format($item['amount'], 2)."</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' class='empty-state'>No transactions recorded for this period.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>