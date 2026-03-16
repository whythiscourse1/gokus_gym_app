<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Collect and sanitize input from the form
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $middle_name = mysqli_real_escape_string($conn, $_POST['middle_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']); // Added to match your new SQL
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $membership_type = mysqli_real_escape_string($conn, $_POST['membership_type']);
    $fee = mysqli_real_escape_string($conn, $_POST['fee']);
    
    // 2. Set expiry date logic
    if ($membership_type == 'MONTHLY') {
        $expiry_date = date('Y-m-d', strtotime('+30 days'));
    } else {
        $expiry_date = date('Y-m-d'); 
    }

    // 3. FINALIZED QUERY: Matches your 11-column structure
    // Note: 'status' and 'joined_date' are handled by your DB defaults
    $query = "INSERT INTO members (first_name, middle_name, last_name, dob, gender, contact, membership_type, fee, expiry_date) 
              VALUES ('$first_name', '$middle_name', '$last_name', '$dob', '$gender', '$contact', '$membership_type', '$fee', '$expiry_date')";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php?status=success");
    } else {
        // This will catch any remaining SQL errors
        die("Database Error: " . mysqli_error($conn));
    }
}
?>