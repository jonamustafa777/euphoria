<?php
/*
    Delete a user in Euphoria.
    Includes config.php and deletes a user based on their ID.
*/
include_once('config.php');

$id = $_GET['id'];
$sql = "DELETE FROM users WHERE id = :id";

$prep = $conn->prepare($sql);
$prep->bindParam(':id', $id);
$prep->execute();

// Redirect back to admin dashboard
header("Location: admin_dashboard.php");
exit;
?>
