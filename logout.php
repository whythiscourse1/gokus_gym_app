<?php
session_start();
// Clear all session variables
session_unset();
// Destroy the session
session_destroy();

// Send the user back to the login screen
header("Location: login.php");
exit();
?>