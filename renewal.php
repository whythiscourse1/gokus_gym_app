<?php 
include 'db.php'; 
session_start();

// Security Check
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Get count of expired members for the sidebar badge
$expired_count_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM members WHERE membership_type = 'MONTHLY' AND expiry_date < CURDATE() AND status = 'Active'");
$expired_count_data = mysqli_fetch_assoc($expired_count_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Member Renewal - Goku's Gym</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --main-color: #ff8c00; }
        /* DARK MODAL STYLING */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.9); backdrop-filter: blur(5px); }
        .modal-content { background: #1a1a1a; margin: 10% auto; padding: 40px; border-radius: 20px; width: 500px; text-align: center; color: #fff; border: 1px solid #333; box-shadow: 0 10px 30px rgba(0,0,0,1); animation: zoomIn 0.3s ease; }
        @keyframes zoomIn { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        
        /* TABLE STYLING */
        .renewal-data-table { width: 100%; border-collapse: separate; border-spacing: 0 10px; color: #fff; }
        .renewal-data-table thead th { padding: 20px; text-align: left; color: #888; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; border-bottom: 2px solid #333; }
        .renewal-data-table tbody tr { background: #111; transition: 0.3s; }
        .renewal-data-table tbody tr:hover { background: #1a1a1a; transform: scale(1.005); }
        .renewal-data-table td { padding: 25px 20px; border-top: 1px solid #222; border-bottom: 1px solid #222; }
        .renewal-data-table td:first-child { border-left: 4px solid var(--main-color); border-radius: 12px 0 0 12px; }
        .renewal-data-table td:last-child { border-radius: 0 12px 12px 0; }

        /* STATUS & DAYS */
        .days-count { font-size: 0.85rem; font-weight: bold; padding: 6px 12px; border-radius: 8px; margin-top: 5px; display: inline-block; }
        .days-ok { background: rgba(46, 125, 50, 0.2); color: #4ade80; border: 1px solid #2e7d32; }
        .days-danger { background: rgba(198, 40, 40, 0.2); color: #f87171; border: 1px solid #c62828; }
        
        .btn-confirm { background: var(--main-color); color: #000; padding: 18px; border: none; border-radius: 12px; width: 100%; font-weight: 900; cursor: pointer; font-size: 1.1rem; margin-top: 20px; text-transform: uppercase; transition: 0.3s; }
        .btn-confirm:hover { background: #fff; transform: translateY(-3px); }
        .btn-cancel { background: transparent; color: #888; border: none; margin-top: 15px; cursor: pointer; text-decoration: underline; }

        .search-container { margin-bottom: 20px; position: relative; max-width: 400px; }
        .search-container input { width: 100%; padding: 15px 45px 15px 20px; background: #111; border: 1px solid #333; border-radius: 10px; color: #fff; font-size: 1rem; outline: none; transition: 0.3s; }
        .search-container input:focus { border-color: var(--main-color); }
        .search-container i { position: absolute; right: 20px; top: 18px; color: #555; }
    </style>
</head>
<body class="dashboard-body">

    <div class="sidebar">
        <div class="sidebar-brand"><h2>🐉 Goku's Gym</h2></div>
        <ul class="sidebar-menu">
            <li><a href="index.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="add_member.php"><i class="fas fa-user-check"></i> Approvals</a></li>
            <li><a href="renewal.php" class="active"><i class="fas fa-sync-alt"></i> Renewals 
                <?php if($expired_count_data['count'] > 0): ?>
                    <span style="background: #ff4d4d; color: #fff; padding: 2px 7px; border-radius: 50%; font-size: 0.7rem; margin-left: 5px;"><?php echo $expired_count_data['count']; ?></span>
                <?php endif; ?>
            </a></li>
            <li><a href="pos.php"><i class="fas fa-shopping-cart"></i> Shop (POS)</a></li>
            <li><a href="report.php"><i class="fas fa-file-invoice-dollar"></i> Report</a></li>
            <li><a href="logout.php" style="color: #ff4d4d;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <header style="margin-bottom: 50px;">
            <div class="header-title"><h2>MEMBER RENEWAL TRACKER</h2></div>
            <div class="breadcrumb">
                <span style="color: #888;">Home</span> <i class="fas fa-chevron-right" style="font-size: 0.8rem; margin: 0 8px;"></i> <span style="color: var(--main-color); font-weight: bold;">Renewal</span>
            </div>
        </header>

        <main>
            <?php if(isset($_GET['msg'])) { echo "<div style='background:#2ecc71; color:white; padding:15px; border-radius:10px; margin-bottom:20px; text-align:center;'>".$_GET['msg']."</div>"; } ?>

            <div class="trainee-list-container" style="max-width: 1400px; margin: 0 auto; border-radius: 20px; background: rgba(0,0,0,0.2);">
                <div class="trainee-header" style="padding: 30px 40px; border-bottom: 1px solid #333; display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="color: var(--main-color); margin: 0; font-size: 1.3rem; letter-spacing: 1px;">
                        <i class="fas fa-id-card" style="margin-right: 15px;"></i> MONTHLY MEMBERSHIP STATUS
                    </h3>

                    <div class="search-container">
                        <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Search by name...">
                        <i class="fas fa-search"></i>
                    </div>
                </div>

                <div class="renewal-wrapper" style="padding: 30px 40px;">
                    <table class="renewal-data-table" id="renewalTable">
                        <thead>
                            <tr>
                                <th>Member ID</th>
                                <th>Fullname</th>
                                <th>Expiry Date</th>
                                <th>Status</th>
                                <th style="text-align: center;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT id, first_name, middle_name, last_name, expiry_date FROM members WHERE membership_type = 'MONTHLY' AND status = 'Active' ORDER BY expiry_date ASC";
                            $result = mysqli_query($conn, $sql);

                            if(mysqli_num_rows($result) > 0) {
                                while($row = mysqli_fetch_assoc($result)) {
                                    $today = new DateTime();
                                    $expiry = new DateTime($row['expiry_date']);
                                    $diff = $today->diff($expiry);
                                    $days_left = (int)$diff->format("%r%a"); 
                                    $is_expired = ($days_left < 0);
                                    $fullName = $row['first_name'] . " " . (!empty($row['middle_name']) ? $row['middle_name'] . " " : "") . $row['last_name'];
                            ?>
                            <tr>
                                <td style="color: #ff8c00; font-family: monospace; font-size: 1.1rem;">
                                    GYM-<?php echo str_pad($row['id'], 5, '0', STR_PAD_LEFT); ?>
                                </td>
                                <td>
                                    <div style="font-weight: bold; font-size: 1.1rem;"><?php echo htmlspecialchars($fullName); ?></div>
                                    <small style="color: #666;">MONTHLY PLAN</small>
                                </td>
                                <td>
                                    <div style="font-size: 1rem;"><?php echo date('M d, Y', strtotime($row['expiry_date'])); ?></div>
                                    <span class="days-count <?php echo $is_expired ? 'days-danger' : 'days-ok'; ?>">
                                        <i class="fas <?php echo $is_expired ? 'fa-exclamation-triangle' : 'fa-check-circle'; ?>"></i>
                                        <?php echo $is_expired ? abs($days_left)." days overdue" : $days_left." days left"; ?>
                                    </span>
                                </td>
                                <td>
                                    <span style="background: <?php echo $is_expired ? '#e74c3c' : '#2ecc71'; ?>; color: #fff; padding: 8px 16px; border-radius: 8px; font-size: 0.75rem; font-weight: 900;">
                                        <?php echo $is_expired ? 'EXPIRED' : 'ACTIVE'; ?>
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <button onclick="openRenewModal(<?php echo $row['id']; ?>, '<?php echo addslashes($fullName); ?>')" 
                                            style="background: var(--main-color); color: #000; border: none; padding: 12px 25px; border-radius: 8px; font-weight: 900; cursor: pointer;">
                                        RENEW
                                    </button>
                                </td>
                            </tr>
                            <?php } 
                            } else {
                                echo "<tr><td colspan='5' style='text-align:center; padding:50px; color:#555;'>No monthly members found.</td></tr>";
                            } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <div id="renewModal" class="modal">
        <div class="modal-content">
            <i class="fas fa-sync-alt" style="font-size: 3.5rem; color: var(--main-color); margin-bottom: 20px;"></i>
            <h2 style="margin-top:0; letter-spacing: 1px;">RENEW MEMBERSHIP</h2>
            <p style="color: #888; font-size: 1rem;">Confirming renewal for:</p>
            <h3 id="displayMemberName" style="color: #fff; font-size: 1.6rem; margin: 10px 0;"></h3>
            
            <div style="background: #111; padding: 20px; border-radius: 15px; margin: 25px 0; text-align: left; border: 1px solid #333;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <p style="margin: 0; color: #888; font-size: 0.8rem; text-transform: uppercase;">Renewal Fee</p>
                        <h2 style="margin: 5px 0; color: #2ecc71;">₱600.00</h2>
                    </div>
                    <i class="fas fa-coins" style="font-size: 2rem; color: #444;"></i>
                </div>
                <hr style="border: 0; border-top: 1px solid #222; margin: 15px 0;">
                <p style="margin: 0; color: #888; font-size: 0.85rem;"><i class="fas fa-calendar-plus" style="color: var(--main-color);"></i> This will extend membership by 30 days.</p>
            </div>

            <form action="process_renewal.php" method="POST">
                <input type="hidden" name="member_id" id="modalMemberId">
                <input type="hidden" name="amount" value="600">
                <button type="submit" class="btn-confirm">Receive Payment & Extend</button>
            </form>
            <button class="btn-cancel" onclick="closeModal()">Close</button>
        </div>
    </div>

    <script>
        function searchTable() {
            var input = document.getElementById("searchInput");
            var filter = input.value.toUpperCase();
            var tr = document.getElementById("renewalTable").getElementsByTagName("tr");
            for (var i = 1; i < tr.length; i++) {
                var td = tr[i].getElementsByTagName("td")[1];
                if (td) {
                    var txtValue = td.textContent || td.innerText;
                    tr[i].style.display = (txtValue.toUpperCase().indexOf(filter) > -1) ? "" : "none";
                }
            }
        }

        function openRenewModal(id, name) {
            document.getElementById('modalMemberId').value = id;
            document.getElementById('displayMemberName').innerText = name;
            document.getElementById('renewModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('renewModal').style.display = 'none';
        }

        window.onclick = function(event) {
            if (event.target == document.getElementById('renewModal')) closeModal();
        }
    </script>
</body>
</html>