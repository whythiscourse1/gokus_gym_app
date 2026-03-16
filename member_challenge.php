<?php
include 'db.php';
session_start();

if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

// 1. Fetch User Settings
$user_res = mysqli_query($conn, "SELECT * FROM members WHERE id = '$member_id'");
$user = mysqli_fetch_assoc($user_res);

$user_goal = $user['fitness_goal'] ?? 'Build Muscle';
$user_diff = $user['difficulty'] ?? 'Beginner';

// 2. Set Limits based on Difficulty
$limit = 3; 
if ($user_diff == 'Intermediate') $limit = 6;
if ($user_diff == 'Advanced') $limit = 12; 

// This controls how many check-boxes appear per exercise card
$set_count_by_diff = 3; 
if ($user_diff == 'Intermediate') $set_count_by_diff = 4; 
if ($user_diff == 'Advanced') $set_count_by_diff = 5;     

$goal_map = [
    'Get Abs'      => ['abs/core'],
    'Build Muscle' => ['chest', 'back', 'shoulder', 'bicep', 'tricep', 'forearm', 'leg'],
    'Weight Loss'  => ['cardio', 'leg', 'abs/core'] 
];

$categories = $goal_map[$user_goal] ?? [];

// 3. Fix the "Focus" selection
$todays_focus = isset($_GET['focus']) ? mysqli_real_escape_string($conn, $_GET['focus']) : ($categories[0] ?? 'cardio');

// 4. IMPROVED QUERY - Strict matching
$query = "SELECT * FROM exercises 
          WHERE LOWER(TRIM(category)) = LOWER('$todays_focus') 
          ORDER BY RAND() 
          LIMIT $limit";

$exercise_res = mysqli_query($conn, $query);
$exercises = [];
if ($exercise_res) {
    while ($row = mysqli_fetch_assoc($exercise_res)) {
        $exercises[] = $row;
    }
}

// 5. Progress logic
$join_date = new DateTime($user['joined_date'] ?? $user['date_joined'] ?? 'now');
$current_day = (int)$join_date->diff(new DateTime())->format("%a") + 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Arc | Goku's Gym</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;900&display=swap" rel="stylesheet">
    <style>
        :root { 
            --main: #ff8c00; 
            --dark: #1a1a1a; 
            --bg: #f4f7f6; 
            --sidebar: 280px; 
            --success: #27ae60; 
            --danger: #ff4d4d;
        }
        body { margin: 0; font-family: 'Poppins', sans-serif; background: var(--bg); display: flex; }

        /* --- SIDEBAR STYLE --- */
        .sidebar { width: var(--sidebar); height: 100vh; background: #fff; border-right: 1px solid #eee; position: fixed; padding: 40px 20px; box-sizing: border-box; display: flex; flex-direction: column; z-index: 100; }
        .sidebar h2 { color: var(--main); font-weight: 900; text-align: center; margin-bottom: 40px; letter-spacing: -1px; }
        
        .nav-link { display: flex; align-items: center; gap: 15px; padding: 15px; color: #666; text-decoration: none; font-weight: 600; border-radius: 12px; margin-bottom: 5px; transition: 0.3s; }
        .nav-link:hover { background: #f9f9f9; color: var(--main); }
        .nav-link.active { background: #fff4e6; color: var(--main); }
        
        .sidebar-footer { margin-top: auto; }
        .logout-btn { 
            display: flex; 
            align-items: center; 
            gap: 15px; 
            padding: 15px 20px; 
            text-decoration: none; 
            color: var(--danger); 
            font-weight: 700; 
            border: 1.5px solid var(--danger); 
            border-radius: 12px; 
            justify-content: center; 
            transition: 0.3s; 
        }
        .logout-btn:hover { background: var(--danger); color: #fff; }

        /* --- MAIN CONTENT --- */
        .content { margin-left: var(--sidebar); padding: 60px; flex-grow: 1; max-width: 1100px; }
        .selector { display: flex; gap: 10px; margin-bottom: 30px; flex-wrap: wrap; }
        .btn { padding: 10px 20px; background: #fff; border: 2px solid #eee; text-decoration: none; color: #555; border-radius: 12px; font-weight: 800; transition: 0.3s; text-transform: uppercase; font-size: 0.8rem; }
        .btn.active { background: var(--main); color: #fff; border-color: var(--main); }
        
        .card { background: #fff; border-radius: 25px; overflow: hidden; border: 1px solid #eee; margin-bottom: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); transition: 0.4s; }
        .card.done-faded { opacity: 0.6; filter: grayscale(0.8); pointer-events: none; border: 2px solid var(--success); }
        .card-head { background: var(--dark); color: var(--main); padding: 15px 25px; display: flex; justify-content: space-between; align-items: center; font-weight: 900; }
        .card-body { display: grid; grid-template-columns: 1fr 1.2fr; }
        
        .visual-box { background: #000; height: 350px; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .visual-box img { width: 100%; height: 100%; object-fit: cover; }
        
        .info-box { padding: 25px; display: flex; flex-direction: column; }
        .label { font-size: 0.7rem; color: #aaa; font-weight: 800; text-transform: uppercase; display: block; margin-bottom: 5px; }
        .target-text { color: var(--main); font-weight: 900; margin: 0 0 15px 0; font-size: 1.2rem; }
        
        .sets-tracker { padding: 15px; background: #f9f9f9; border-radius: 15px; flex-grow: 1; }
        .set-row { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #eee; }
        .check-btn { background: #eee; border: none; padding: 8px 15px; border-radius: 8px; cursor: pointer; font-weight: 800; transition: 0.3s; min-width: 80px; }
        .check-btn.completed { background: var(--success); color: #fff; }
        .check-btn:disabled { opacity: 0.4; cursor: not-allowed; }
        
        .finish-ex-btn { background: var(--main); color: #fff; border: none; padding: 15px; width: 100%; border-radius: 12px; font-weight: 900; cursor: pointer; font-size: 1rem; transition: 0.3s; margin-top: 20px; text-transform: uppercase; }
        
        @media (max-width: 900px) { .card-body { grid-template-columns: 1fr; } .visual-box { height: 250px; } }
    </style>
</head>
<body>
    <aside class="sidebar">
        <h2>GOKU'S GYM</h2>
        <nav style="flex-grow: 1;">
            <a href="member_index.php" class="nav-link"><i class="fas fa-th-large"></i> Mission Control</a>
            <a href="member_challenge.php" class="nav-link active"><i class="fas fa-dumbbell"></i> Training Arc</a>
            <a href="profile.php" class="nav-link"><i class="fas fa-user-circle"></i> Warrior Profile</a>
        </nav>
        <div class="sidebar-footer">
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> LOGOUT</a>
        </div>
    </aside>

    <main class="content">
        <h1 style="font-weight:900; font-size: 2.5rem; margin-bottom: 10px;">TRAINING <span style="color:var(--main)">ARC</span></h1>
        <p style="margin-bottom: 30px; font-weight: bold; color: #666;">
            Goal: <span style="color: var(--main);"><?php echo htmlspecialchars($user_goal); ?></span> | 
            Intensity: <span style="color: var(--main);"><?php echo htmlspecialchars($user_diff); ?></span> (<?php echo $set_count_by_diff; ?> Sets)
        </p>

        <div class="selector">
            <?php foreach($categories as $cat): ?>
                <a href="?focus=<?php echo $cat; ?>" class="btn <?php echo (strtolower($todays_focus) == strtolower($cat)) ? 'active' : ''; ?>">
                    <?php echo $cat; ?>
                </a>
            <?php endforeach; ?>
        </div>

        <div style="display: grid; grid-template-columns: 250px 1fr; gap: 30px; align-items: start;">
            <div style="background: #fff; padding: 30px 20px; border-radius: 20px; border: 1px solid #eee; text-align: center; position: sticky; top: 60px;">
                <span class="label">Current Day</span>
                <h2 style="font-size: 4rem; margin: 10px 0; font-weight: 900; line-height: 1;"><?php echo $current_day; ?></h2>
                <p style="font-size: 0.85rem; color: #888; font-weight: 600;">Focus: <?php echo ucfirst($todays_focus); ?></p>
            </div>

            <div>
                <?php if(empty($exercises)): ?>
                    <div class="card" style="padding: 60px; text-align: center;">
                        <i class="fas fa-search" style="font-size: 4rem; color: #eee; margin-bottom: 20px;"></i>
                        <h3 style="color: #444; margin-bottom: 10px;">No Exercises Found</h3>
                        <p style="color: #888;">Searching for: <strong><?php echo htmlspecialchars($todays_focus); ?></strong></p>
                    </div>
                <?php else: ?>
                    <?php foreach($exercises as $ex): ?>
                        <div class="card" id="ex-card-<?php echo $ex['id']; ?>">
                            <div class="card-head">
                                <span><?php echo strtoupper($ex['exercise_name'] ?? 'Exercise'); ?></span>
                                <span style="font-size: 0.75rem; background: rgba(255,255,255,0.1); padding: 4px 10px; border-radius: 20px;">
                                    EQ: <?php echo htmlspecialchars($ex['equipment'] ?? 'None'); ?>
                                </span>
                            </div>
                            <div class="card-body">
                                <div class="visual-box">
                                    <img src="<?php echo htmlspecialchars($ex['exercise_gif'] ?? ''); ?>" onerror="this.src='https://via.placeholder.com/400x350/000000/ff8c00?text=GIF+NOT+FOUND'">
                                </div>
                                <div class="info-box">
                                    <span class="label">Target Muscle</span>
                                    <p class="target-text"><?php echo htmlspecialchars($ex['target_muscle'] ?? 'N/A'); ?></p>
                                    <div class="sets-tracker">
                                        <?php for($s = 1; $s <= $set_count_by_diff; $s++): ?>
                                            <div class="set-row">
                                                <span style="font-weight: 900; color: var(--main); font-size: 0.8rem;">SET <?php echo $s; ?></span>
                                                <button type="button" 
                                                        class="check-btn" 
                                                        onclick="markSetDone(this)" 
                                                        <?php echo ($s > 1) ? 'disabled' : ''; ?>>
                                                    DONE
                                                </button>
                                            </div>
                                        <?php endfor; ?>
                                    </div>
                                    <button type="button" class="finish-ex-btn" onclick="finishExercise(this, '<?php echo $ex['id']; ?>')">Finish Exercise</button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script>
        function markSetDone(btn) {
            btn.classList.add('completed');
            btn.innerHTML = '<i class="fas fa-check"></i>';
            btn.disabled = true;

            const currentSetRow = btn.closest('.set-row');
            const nextSetRow = currentSetRow.nextElementSibling;

            if (nextSetRow) {
                const nextBtn = nextSetRow.querySelector('.check-btn');
                if (nextBtn) {
                    nextBtn.disabled = false;
                }
            }
        }

        function finishExercise(btn, exId) {
            const card = document.getElementById('ex-card-' + exId);
            const totalSets = card.querySelectorAll('.check-btn').length;
            const completedSets = card.querySelectorAll('.check-btn.completed').length;

            if (completedSets < totalSets) {
                alert("Finish all sets first, Warrior!");
                return;
            }

            btn.innerHTML = '<i class="fas fa-check-circle"></i> Completed';
            btn.classList.add('completed');
            card.classList.add('done-faded');
        }
    </script>
</body>
</html>