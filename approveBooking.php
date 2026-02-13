<?php 
/*
    Include config.php for database connection.
    Get the ticket booking id and update the booking status to 'approved'.
*/
include_once('config.php');

$id = $_GET['id'];
$sql = "UPDATE `ticket_bookings` SET `booking_status` = 'approved' WHERE id = :id";

$prep = $conn->prepare($sql);
$prep->bindParam(':id', $id);
$prep->execute();

// Redirect to the list of events with pending bookings
header("Location: bookings.php");
?>
