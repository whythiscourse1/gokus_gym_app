<?php
include 'db.php';

if (isset($_POST['member_id'])) {
    $id = $_POST['member_id'];
    $new_plan = $_POST['new_plan']; // REGULAR, STUDENT, or MONTHLY
    $today = date('Y-m-d');

    // Logic: MONTHLY adds 30 days, others add 1 day
    if ($new_plan == 'MONTHLY') {
        $expiry = date('Y-m-d', strtotime($today . ' + 30 days'));
    } else {
        $expiry = date('Y-m-d', strtotime($today . ' + 1 day'));
    }

    // Update BOTH the type and the expiry date
    $sql = "UPDATE members SET membership_type = '$new_plan', expiry_date = '$expiry' WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: renewal.php?success=1");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>