<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Get the data from the form
    $day = mysqli_real_escape_string($conn, $_POST['day_number']);
    $name = mysqli_real_escape_string($conn, $_POST['exercise_name']);
    $instr = mysqli_real_escape_string($conn, $_POST['instructions']);

    // 2. The SQL query to save it
    $sql = "INSERT INTO exercises (day_number, exercise_name, instructions) 
            VALUES ('$day', '$name', '$instr')";

    // 3. Check if it worked
    if (mysqli_query($conn, $sql)) {
        // Redirect back with a success message
        header("Location: add_exercise.php?msg=Exercise added successfully to Day $day!");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>