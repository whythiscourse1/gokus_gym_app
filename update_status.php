<?php
include 'db.php';

// Allow Flutter to send data
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $status = $_POST['status']; // This will be 'completed'

    // Update the database for this specific exercise ID
    $sql = "UPDATE exercises SET status = '$status' WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(["status" => "success", "message" => "Training Logged!"]);
    } else {
        echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
    }
}
?>