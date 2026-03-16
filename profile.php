<?php
session_start();
include 'db.php';

// Security: Redirect if not logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: login.php");
    exit();
}

$member_id = $_SESSION['member_id'];

// Success message handling
$message = "";
if (isset($_POST['update_profile'])) {
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $goal   = mysqli_real_escape_string($conn, $_POST['fitness_goal']);
    $diff   = mysqli_real_escape_string($conn, $_POST['difficulty']);

    // Update the database
    $update = mysqli_query($conn, "UPDATE members SET gender='$gender', fitness_goal='$goal', difficulty='$diff' WHERE id='$member_id'");
    
    if ($update) {
        $message = "Mission Specs Synchronized!";
        // CRITICAL: Update Session so Training Arc sees changes immediately
        $_SESSION['fitness_goal'] = $goal;
        $_SESSION['difficulty'] = $diff;
    }
}

// Fetch fresh data for the form
$query = mysqli_query($conn, "SELECT * FROM members WHERE id = '$member_id'");
$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Warrior Profile | Goku's Gym</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800;900&display=swap" rel="stylesheet">
    <style>
        :root { 
            --main-orange: #ff8c00; 
            --bg-body: #f4f7f6; 
            --text-dark: #1a1a1a;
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
        
        .sidebar-footer { margin-top: auto; }
        .logout-btn { display: flex; align-items: center; gap: 15px; padding: 15px 20px; text-decoration: none; color: #ff4d4d; font-weight: 700; border: 1.5px solid #ff4d4d; border-radius: 12px; justify-content: center; transition: 0.3s; }
        .logout-btn:hover { background: #ff4d4d; color: #fff; }

        /* --- MAIN CONTENT STYLE --- */
        .main-container { margin-left: var(--sidebar-width); padding: 60px; flex-grow: 1; max-width: 900px; }
        .header-section { margin-bottom: 40px; }
        .header-section h1 { font-size: 3rem; margin: 0; font-weight: 900; }
        .header-section h1 span { color: var(--main-orange); }

        .card { background: #fff; padding: 40px; border-radius: 25px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid #eee; }
        
        /* --- FORM STYLING --- */
        .form-group { margin-bottom: 25px; }
        label { display: block; font-weight: 800; margin-bottom: 10px; color: #444; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.5px; }
        select, input { width: 100%; padding: 15px; border-radius: 12px; border: 2px solid #eee; font-family: inherit; font-weight: 600; box-sizing: border-box; font-size: 1rem; color: var(--text-dark); transition: 0.3s; }
        select:focus, input:focus { border-color: var(--main-orange); outline: none; background: #fffcf9; }
        input:disabled { background: #f9f9f9; cursor: not-allowed; color: #999; }

        .btn-save { background: var(--main-orange); color: #fff; border: none; padding: 20px; width: 100%; border-radius: 15px; font-weight: 900; cursor: pointer; font-size: 1.1rem; transition: 0.3s; box-shadow: 0 8px 20px rgba(255, 140, 0, 0.2); text-transform: uppercase; }
        .btn-save:hover { background: #e67e00; transform: translateY(-3px); }
        
        .msg { background: #e1ffed; color: #27ae60; padding: 20px; border-radius: 15px; margin-bottom: 30px; border: 1px solid #27ae60; font-weight: 700; text-align: center; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-brand"><h2>GOKU'S GYM</h2></div>
        <ul class="nav-menu">
            <li class="nav-item"><a href="member_index.php" class="nav-link"><i class="fas fa-th-large"></i> Mission Control</a></li>
            <li class="nav-item"><a href="member_challenge.php" class="nav-link"><i class="fas fa-dumbbell"></i> Training Arc</a></li>
            <li class="nav-item"><a href="profile.php" class="nav-link active"><i class="fas fa-user-circle"></i> Warrior Profile</a></li>
        </ul>
        <div class="sidebar-footer">
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> LOGOUT</a>
        </div>
    </aside>

    <main class="main-container">
        <div class="header-section">
            <h1>Warrior <span>Profile</span></h1>
            <p>Adjust your training specs to modify your 30-day arc.</p>
        </div>
        
        <?php if($message): ?> 
            <div class="msg">
                <i class="fas fa-check-circle"></i> <?php echo $message; ?>
            </div> 
        <?php endif; ?>

        <div class="card">
            <form method="POST">
                <div class="form-group">
                    <label>Warrior Name</label>
                    <input type="text" value="<?php echo htmlspecialchars($user['username'] ?? 'Trainee'); ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Gender Identity</label>
                    <select name="gender">
                        <option value="Male" <?php if(($user['gender'] ?? '') == 'Male') echo 'selected'; ?>>Male</option>
                        <option value="Female" <?php if(($user['gender'] ?? '') == 'Female') echo 'selected'; ?>>Female</option>
                        <option value="Other" <?php if(($user['gender'] ?? '') == 'Other') echo 'selected'; ?>>Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Current Fitness Goal</label>
                    <select name="fitness_goal">
                        <option value="Build Muscle" <?php if(($user['fitness_goal'] ?? '') == 'Build Muscle') echo 'selected'; ?>>Build Muscle</option>
                        <option value="Weight Loss" <?php if(($user['fitness_goal'] ?? '') == 'Weight Loss') echo 'selected'; ?>>Weight Loss</option>
                        <option value="Get Abs" <?php if(($user['fitness_goal'] ?? '') == 'Get Abs') echo 'selected'; ?>>Get Abs</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Training Intensity (Difficulty)</label>
                    <select name="difficulty">
                        <option value="Beginner" <?php if(($user['difficulty'] ?? '') == 'Beginner') echo 'selected'; ?>>Beginner (3 Sets Per Exercises)</option>
                        <option value="Intermediate" <?php if(($user['difficulty'] ?? '') == 'Intermediate') echo 'selected'; ?>>Intermediate (6 Sets Per Exercises)</option>
                        <option value="Advanced" <?php if(($user['difficulty'] ?? '') == 'Advanced') echo 'selected'; ?>>Advanced (10 Sets Per Exercises)</option>
                    </select>
                </div>

                <button type="submit" name="update_profile" class="btn-save">
                    <i class="fas fa-sync-alt"></i> Update Mission Specs
                </button>
            </form>
        </div>
    </main>

</body>
</html>