<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Capture and Clean Data
    $fname   = mysqli_real_escape_string($conn, $_POST['first_name']);
    $mname   = mysqli_real_escape_string($conn, $_POST['middle_name']);
    $lname   = mysqli_real_escape_string($conn, $_POST['last_name']);
    $dob     = mysqli_real_escape_string($conn, $_POST['dob']);
    $gender  = mysqli_real_escape_string($conn, $_POST['gender']);
    $user    = mysqli_real_escape_string($conn, $_POST['username']);
    
    // Using password_hash for security as in your original snippet
    $pass    = password_hash($_POST['password'], PASSWORD_DEFAULT); 
    $type    = $_POST['membership_type'];

    // 2. Define fees
    $fee_map = ['Regular' => 100, 'Student' => 75, 'Monthly' => 600];
    $fee     = isset($fee_map[$type]) ? $fee_map[$type] : 0;

    // 3. Check if username already exists (The Duplicate Shield)
    $check_user = mysqli_query($conn, "SELECT id FROM members WHERE username = '$user'");
    
    if (mysqli_num_rows($check_user) > 0) {
        echo "<script>alert('Error: Username already taken! Please choose another.'); window.history.back();</script>";
        exit();
    }

    // 4. INSERT into your specific table structure
    // Columns match your table: first_name, middle_name, last_name, dob, gender, etc.
    $sql = "INSERT INTO members (first_name, middle_name, last_name, dob, gender, username, password, membership_type, membership_fee, status, role) 
            VALUES ('$fname', '$mname', '$lname', '$dob', '$gender', '$user', '$pass', '$type', '$fee', 'Pending', 'Customer')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Signup Successful! Please wait for Admin approval.'); window.location='login.php';</script>";
    } else {
        // This will help catch any remaining column name mismatches
        echo "Database Error: " . mysqli_error($conn);
    }
}
?>