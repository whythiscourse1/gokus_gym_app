<?php
include 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['member_id'])) {
    
    $mid = $_SESSION['member_id'];
    
    // Sanitize the inputs
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $goal = mysqli_real_escape_string($conn, $_POST['fitness_goal']);
    $diff = mysqli_real_escape_string($conn, $_POST['difficulty']);

    // Update the member's profile
    $sql = "UPDATE members SET 
            gender = '$gender', 
            fitness_goal = '$goal', 
            difficulty = '$diff' 
            WHERE id = '$mid'";

    if (mysqli_query($conn, $sql)) {
        // Redirect back to profile with a success message
        header("Location: profile.php?update=success");
        exit();
    } else {
        echo "Error updating profile: " . mysqli_error($conn);
    }
} else {
    header("Location: login.php");
    exit();
}
?>