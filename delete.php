<?php
session_start();
include_once('config.php');

if ($_SESSION['is_admin'] != 1) {
    header("Location: home.php");
    exit;
}

$id = $_GET['id'];
$sql = "DELETE FROM events WHERE id=:id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();

header("Location: list_events.php");
?>
