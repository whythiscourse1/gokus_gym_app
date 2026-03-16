<?php
include 'db.php';

header('Content-Type: application/json');

// Get the data sent from Flutter
$exercise_name = $_POST['exercise_name'];
$category = $_POST['category'];
$sets = $_POST['sets'];
$reps = $_POST['reps'];

// Insert into your 'exercises' table
$sql = "INSERT INTO exercises (exercise_name, category, sets, reps) 
        VALUES ('$exercise_name', '$category', '$sets', '$reps')";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["status" => "success"]);
} else {
    echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
}
?>