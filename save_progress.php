<?php
include 'db.php';
session_start();

// 1. Security check: Only POST requests from logged-in members
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['member_id'])) {
    
    $mid = $_SESSION['member_id'];
    $day = mysqli_real_escape_string($conn, $_POST['day_number']);
    
    // Capture the current date for the dashboard logs
    $today = date('Y-m-d');

    // 2. Prevent duplicate entries for the same day
    $check_query = "SELECT id FROM member_progress WHERE member_id = '$mid' AND day_number = '$day'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) == 0) {
        // 3. Insert the record including the date
        // Note: Ensure your 'member_progress' table has a 'date_completed' column
        $sql = "INSERT INTO member_progress (member_id, day_number, date_completed) 
                VALUES ('$mid', '$day', '$today')";
        
        if(mysqli_query($conn, $sql)) {
            // Send them back to the dashboard with a success status
            header("Location: member_index.php?status=completed");
            exit();
        } else {
            echo "Error saving progress: " . mysqli_error($conn);
        }
    } else {
        // They already finished this day
        header("Location: member_index.php?status=already_done");
        exit();
    }
} else {
    // If someone tries to access this file directly, send them to login
    header("Location: login.php");
    exit();
}
?>