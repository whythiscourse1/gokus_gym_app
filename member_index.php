<?php
session_start();
include 'db.php';

// Security: Redirect if not logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];
$query = mysqli_query($conn, "SELECT * FROM members WHERE id = '$member_id'");
$user = mysqli_fetch_assoc($query);

// Use the null coalescing operator to avoid "Undefined Index" errors
$diff = $user['difficulty'] ?? 'Beginner'; 
$goal = $user['fitness_goal'] ?? 'Build Muscle';
$gender = $user['gender'] ?? 'Male';
$username = $user['username'] ?? $user['first_name'] ?? 'Warrior';

// 1. Logic for progress calculation (Based on join date)
$join_date = new DateTime($user['date_joined']);
$today = new DateTime();
$interval = $join_date->diff($today);
$current_day = (int)$interval->format("%a") + 1; 
$progress_percent = min(($current_day / 30) * 100, 100); 

// 2. Fetch Actual Training History from member_progress table
$history_query = mysqli_query($conn, "SELECT * FROM member_progress WHERE member_id = '$member_id' ORDER BY day_number DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mission Control | Goku's Gym</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --main-orange: #ff8c00;
            --bg-body: #f4f7f6;
            --text-dark: #1a1a1a;
            --card-shadow: 0 10px 30px rgba(0,0,0,0.05);
            --sidebar-width: 280px;
        }

        body { margin: 0; font-family: 'Poppins', sans-serif; background-color: var(--bg-body); color: var(--text-dark); display: flex; }

        /* --- SIDEBAR STYLE --- */
        .sidebar { width: var(--sidebar-width); height: 100vh; background: #fff; border-right: 1px solid #eee; position: fixed; display: flex; flex-direction: column; padding: 40px 20px; box-sizing: border-box; z-index: 100; }
        .sidebar-brand h2 { color: var(--main-orange); margin: 0 0 40px 0; font-weight: 900; text-align: center; }
        .nav-menu { list-style: none; padding: 0; margin: 0; flex-grow: 1; }
        .nav-item { margin-bottom: 10px; }
        .nav-link { display: flex; align-items: center; gap: 15px; padding: 15px 20px; text-decoration: none; color: #666; font-weight: 600; border-radius: 12px; transition: 0.3s; }
        .nav-link:hover { background: #f8f9fa; color: var(--main-orange); }
        .nav-link.active { background: #fff4e6; color: var(--main-orange); }
        .logout-btn { display: flex; align-items: center; gap: 15px; padding: 15px 20px; text-decoration: none; color: #ff4d4d; font-weight: 700; border: 1.5px solid #ff4d4d; border-radius: 12px; justify-content: center; transition: 0.3s; }
        .logout-btn:hover { background: #ff4d4d; color: #fff; }

        /* --- MAIN CONTENT STYLE --- */
        .main-container { margin-left: var(--sidebar-width); flex-grow: 1; padding: 60px; max-width: 1200px; }
        .header-section { margin-bottom: 40px; }
        .header-section h1 { font-size: 3rem; margin: 0; font-weight: 900; }
        .header-section h1 span { color: var(--main-orange); }

        /* --- SUCCESS ALERT --- */
        .alert { background: #e1ffed; color: #27ae60; padding: 20px; border-radius: 15px; margin-bottom: 30px; border: 1px solid #27ae60; font-weight: bold; display: flex; align-items: center; gap: 10px; }

        .card { background: #fff; border-radius: 20px; padding: 40px; box-shadow: var(--card-shadow); border: 1px solid #efefef; margin-bottom: 30px; }
        .card-top { display: flex; justify-content: space-between; margin-bottom: 25px; text-transform: uppercase; font-weight: 800; font-size: 0.9rem; }

        .progress-rail { background: #e9ecef; height: 16px; border-radius: 20px; overflow: hidden; margin-bottom: 15px; }
        .progress-fill { background: var(--main-orange); height: 100%; width: <?php echo $progress_percent; ?>%; border-radius: 20px; box-shadow: 0 0 15px rgba(255,140,0,0.3); transition: 1s ease-in-out; }

        .btn-start { display: block; background: var(--main-orange); color: #fff; text-align: center; padding: 22px; border-radius: 15px; text-decoration: none; font-weight: 900; text-transform: uppercase; font-size: 1.2rem; margin-bottom: 40px; transition: 0.3s; box-shadow: 0 8px 20px rgba(255, 140, 0, 0.2); }
        .btn-start:hover { transform: translateY(-4px); background: #e67e00; }

        .info-grid { display: grid; grid-template-columns: 350px 1fr; gap: 30px; }
        .sidebar-vitals { background: #fff; border-radius: 20px; padding: 30px; box-shadow: var(--card-shadow); height: fit-content; border-left: 6px solid var(--main-orange); }

        .vital-item { margin-bottom: 25px; display: flex; align-items: center; gap: 15px; }
        .vital-item i { color: var(--main-orange); font-size: 1.3rem; }
        .vital-item b { display: block; font-size: 1.1rem; }
        .vital-item span { font-size: 0.85rem; color: #888; }

        .table-container { background: #fff; border-radius: 20px; padding: 30px; box-shadow: var(--card-shadow); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { padding: 15px; border-bottom: 2px solid #f0f0f0; color: #888; font-size: 0.8rem; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid #f9f9f9; font-size: 0.9rem; font-weight: 600; }
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 800; background: #e8f5e9; color: #2e7d32; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-brand"><h2>GOKU'S GYM</h2></div>
        <ul class="nav-menu">
            <li class="nav-item"><a href="member_index.php" class="nav-link active"><i class="fas fa-th-large"></i> Mission Control</a></li>
            <li class="nav-item"><a href="member_challenge.php" class="nav-link"><i class="fas fa-dumbbell"></i> Training Arc</a></li>
            <li class="nav-item"><a href="profile.php" class="nav-link"><i class="fas fa-user-circle"></i> Warrior Profile</a></li>
        </ul>
        <div class="sidebar-footer"><a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> LOGOUT</a></div>
    </aside>

    <main class="main-container">
        <div class="header-section">
            <h1>Mission <span>Control</span></h1>
            <p>Welcome back, <b><?php echo htmlspecialchars($username); ?></b>!</p>
        </div>

        <?php if(isset($_GET['status']) && $_GET['status'] == 'completed'): ?>
            <div class="alert">
                <i class="fas fa-medal"></i> SESSION COMPLETE! Your training data has been synchronized.
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-top">
                <span>Journey Progress</span>
                <span style="color: var(--main-orange)">Current Day: <?php echo $current_day; ?> / 30</span>
            </div>
            <div class="progress-rail"><div class="progress-fill"></div></div>
            <p style="color: #888; font-size: 0.95rem;">
                <b><?php echo round($progress_percent); ?>%</b> of your 30-day training arc is complete.
            </p>
        </div>

        <a href="member_challenge.php" class="btn-start"><i class="fas fa-fire"></i> Resume Training session</a>

        <div class="info-grid">
            <div class="sidebar-vitals">
                <h3 style="margin-top:0; margin-bottom:25px; font-weight:900;">WARRIOR STATS</h3>
                <div class="vital-item">
                    <i class="fas fa-bullseye"></i>
                    <div><span>Current Goal</span><b><?php echo strtoupper($goal); ?></b></div>
                </div>
                <div class="vital-item">
                    <i class="fas fa-medal"></i>
                    <div><span>Difficulty</span><b><?php echo strtoupper($diff); ?></b></div>
                </div>
                <div class="vital-item">
                    <i class="fas fa-venus-mars"></i>
                    <div><span>Gender</span><b><?php echo strtoupper($gender); ?></b></div>
                </div>
            </div>

            <div class="table-container">
                <h3 style="margin-top:0; margin-bottom:20px;">RECENT TRAINING LOGS</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Day #</th>
                            <th>Date Completed</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($history_query) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($history_query)): ?>
                                <tr>
                                    <td>Day <?php echo $row['day_number']; ?></td>
                                    <td><?php 
                                        // Display date if it exists, otherwise show 'N/A'
                                        echo (!empty($row['date_completed'])) ? date('M d, Y', strtotime($row['date_completed'])) : 'Today'; 
                                    ?></td>
                                    <td><span class="status-badge">COMPLETED</span></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="3" style="text-align:center; color:#999; padding: 40px;">No training logged yet. Start your journey today!</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>