<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "gokus_gym_db"; // Make sure this matches your actual DB name

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed"]));
}
?>