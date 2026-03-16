<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['exercise_name']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $sets = mysqli_real_escape_string($conn, $_POST['sets']);
    $reps = mysqli_real_escape_string($conn, $_POST['reps']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $sql = "INSERT INTO exercises (exercise_name, category, sets, reps, description) 
            VALUES ('$name', '$category', '$sets', '$reps', '$description')";

    if (mysqli_query($conn, $sql)) {
        $msg = "Exercise added successfully!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Guide - Goku's Gym</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .form-container { background: #111; padding: 40px; border-radius: 15px; border: 1px solid #333; max-width: 800px; margin: 0 auto; }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; color: #888; margin-bottom: 8px; font-size: 0.9rem; }
        .input-group input, .input-group select, .input-group textarea { 
            width: 100%; padding: 12px; background: #1a1a1a; border: 1px solid #333; color: #fff; border-radius: 8px; outline: none;
        }
        .input-group input:focus { border-color: var(--main-color); }
        .btn-save { background: var(--main-color); color: #000; border: none; padding: 15px 30px; border-radius: 8px; font-weight: bold; cursor: pointer; width: 100%; text-transform: uppercase; }
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center; }
        .alert-success { background: rgba(46, 204, 113, 0.2); color: #2ecc71; border: 1px solid #2ecc71; }
    </style>
</head>
<body class="dashboard-body">

    <div class="sidebar">
        <div class="sidebar-brand"><h2>🐉 Goku's Gym</h2></div>
        <ul class="sidebar-menu">
            <li><a href="index.php"><i class="fas fa-home"></i> Dashboard</a></li>
            <li><a href="add_member.php"><i class="fas fa-user-check"></i> Pending Approvals</a></li>
            <li><a href="renewal.php"><i class="fas fa-sync-alt"></i> Renewals</a></li>
            <li><a href="add_exercise.php" class="active"><i class="fas fa-dumbbell"></i> Manage Guide</a></li>
            <li><a href="pos.php"><i class="fas fa-shopping-cart"></i> Shop (POS)</a></li>
            <li><a href="report.php"><i class="fas fa-file-invoice-dollar"></i> Report</a></li>
            <li><a href="logout.php" style="color: #ff4d4d;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <header style="margin-bottom: 40px;">
            <div class="header-title"><h2>MANAGE EXERCISE GUIDE</h2></div>
            <div class="breadcrumb">
                <span style="color: #888;">Home</span> <i class="fas fa-chevron-right" style="font-size: 0.7rem; margin: 0 10px;"></i> <span style="color: var(--main-color);">Add Exercise</span>
            </div>
        </header>

        <main>
            <?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>

            <div class="form-container">
                <form action="add_exercise.php" method="POST">
                    <div class="input-group">
                        <label>Exercise Name</label>
                        <input type="text" name="exercise_name" placeholder="e.g. Bench Press" required>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div class="input-group">
                            <label>Category</label>
                            <select name="category">
                                <option value="Chest">Chest</option>
                                <option value="Back">Back</option>
                                <option value="Legs">Legs</option>
                                <option value="Shoulders">Shoulders</option>
                                <option value="Arms">Arms</option>
                                <option value="Core">Core/Abs</option>
                            </select>
                        </div>
                        <div class="input-group">
                            <label>Target Sets x Reps</label>
                            <div style="display: flex; gap: 10px; align-items: center;">
                                <input type="text" name="sets" placeholder="Sets (e.g. 4)">
                                <span style="color: #555;">X</span>
                                <input type="text" name="reps" placeholder="Reps (e.g. 12)">
                            </div>
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Instructions/Description</label>
                        <textarea name="description" rows="4" placeholder="Briefly explain how to perform the movement..."></textarea>
                    </div>

                    <button type="submit" class="btn-save">Add to Guide</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>