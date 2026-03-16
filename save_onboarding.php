<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gokus_gym_db"; // Make sure this matches your DB name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}

// Get data from Flutter POST request
$user_id     = $_POST['user_id'] ?? '';
$gender      = $_POST['gender'] ?? '';
$height      = $_POST['height'] ?? '';
$weight      = $_POST['weight'] ?? '';
$goal        = $_POST['goal'] ?? '';
$focus_areas = $_POST['focus_areas'] ?? '';

if (!empty($user_id)) {
    $sql = "INSERT INTO users (user_id, gender, height, weight, goal, focus_areas) 
            VALUES ('$user_id', '$gender', '$height', '$weight', '$goal', '$focus_areas')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["status" => "success", "message" => "Warrior data saved!"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "No data received"]);
}

$conn->close();
?>