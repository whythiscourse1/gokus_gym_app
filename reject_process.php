<?php
include 'db.php';
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    if (mysqli_query($conn, "DELETE FROM members WHERE id = '$id' AND status = 'Pending'")) {
        header("Location: add_member.php?msg=Registration Rejected");
    }
}
?>