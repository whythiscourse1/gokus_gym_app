<?php
include 'db.php';
header('Content-Type: application/json');

// Count total exercises
$total_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM exercises");
$total_data = mysqli_fetch_assoc($total_query);
$total = $total_data['total'];

// Count completed exercises
$done_query = mysqli_query($conn, "SELECT COUNT(*) as done FROM exercises WHERE status = 'completed'");
$done_data = mysqli_fetch_assoc($done_query);
$done = $done_data['done'];

// Calculate percentage
$percentage = ($total > 0) ? round(($done / $total) * 100) : 0;

echo json_encode([
    "total" => $total,
    "completed" => $done,
    "percentage" => $percentage
]);
?>