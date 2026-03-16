<?php
include 'db.php';
header('Content-Type: application/json');

// 1. Get the username from Flutter (sent via GET or POST)
$username = isset($_GET['username']) ? mysqli_real_escape_string($conn, $_GET['username']) : '';

if (empty($username)) {
    echo json_encode(["error" => "No username provided"]);
    exit();
}

// 2. Fetch the user's fitness_goal from the members table
// Flutter must send the username like: get_exercises.php?username=kayapaba123
$username = isset($_GET['username']) ? mysqli_real_escape_string($conn, $_GET['username']) : '';
$user_row = mysqli_fetch_assoc($user_query);

// Default to 'Build Muscle' if no goal is found in the database
$user_goal = isset($user_row['fitness_goal']) ? $user_row['fitness_goal'] : 'Build Muscle';

// 3. Select exercises that match the User's Fitness Goal
// This ensures "Build Muscle" users see muscle exercises, and "Weight Loss" users see cardio.
$query = mysqli_query($conn, "SELECT * FROM exercises WHERE fitness_goal = '$user_goal' ORDER BY day_number ASC");

$result = array();

if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        // Ensure status exists for the Flutter checkmark logic
        if (!isset($row['status']) || empty($row['status'])) {
            $row['status'] = 'pending';
        }
        $result[] = $row;
    }
}

// 4. Send the personalized Training Arc back to Flutter
echo json_encode($result);
?>