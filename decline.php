<?php 
include_once('config.php');

$id = $_GET['id'];

// Make sure the table and column exist
$sql = "UPDATE `ticket_bookings` SET `booking_status` = 'declined' WHERE id = :id";

$prep = $conn->prepare($sql);
$prep->bindParam(':id', $id);
$prep->execute();

// Redirect to events bookings list
header("Location: bookings.php");
exit;
?>
