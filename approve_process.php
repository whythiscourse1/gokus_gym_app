<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // 1. Get Fee details from the member record
    $res = mysqli_query($conn, "SELECT first_name, last_name, membership_fee FROM members WHERE id = '$id'");
    $data = mysqli_fetch_assoc($res);
    $fee = $data['membership_fee'];
    $name = $data['first_name'] . " " . $data['last_name'];

    // 2. Activate Member
    $update = "UPDATE members SET status = 'Active' WHERE id = '$id'";
    
    // 3. Log into Sales for Revenue Tracking
    $sales = "INSERT INTO sales (amount, description, sale_date) 
              VALUES ('$fee', 'Membership: $name', NOW())";

    if (mysqli_query($conn, $update) && mysqli_query($conn, $sales)) {
        header("Location: add_member.php?msg=Member Activated & Revenue Logged!");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>