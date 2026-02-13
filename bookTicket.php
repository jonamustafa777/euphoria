<?php 
session_start();
include_once('config.php');

if (!isset($_SESSION['id']) || !isset($_SESSION['event_id'])) {
    header("Location: home.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: home.php");
    exit;
}

$user_id = (int) $_SESSION['id'];
$event_id = (int) $_SESSION['event_id'];

$nr_tickets = (int) $_POST['nr_tickets'];
$booking_date = $_POST['booking_date'];
$booking_time = $_POST['booking_time'];

// Basic validation
if ($nr_tickets <= 0 || empty($booking_date) || empty($booking_time)) {
    die("Invalid input.");
}

$sql = "INSERT INTO ticket_bookings 
        (user_id, event_id, nr_tickets, booking_date, booking_time) 
        VALUES (:user_id, :event_id, :nr_tickets, :booking_date, :booking_time)";

$stmt = $conn->prepare($sql);

$stmt->bindParam(":user_id", $user_id);
$stmt->bindParam(":event_id", $event_id);
$stmt->bindParam(":nr_tickets", $nr_tickets);
$stmt->bindParam(":booking_date", $booking_date);
$stmt->bindParam(":booking_time", $booking_time);

$stmt->execute();

header("Location: bookings.php");
exit;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Ticket</title>
    <style>
        body {
            background-color: #f8f5f9;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .booking-container {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            width: 350px;
        }

        h2 {
            text-align: center;
            color: #6a1b3d;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 12px;
            font-weight: 600;
            color: #333;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ddd;
            border-radius: 6px;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #6a1b3d;
            box-shadow: 0 0 0 2px rgba(106,27,61,0.15);
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            background-color: #6a1b3d;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        button:hover {
            background-color: #8e244f;
        }
    </style>
</head>
<body>

<div class="booking-container">
    <h2>Book Your Ticket</h2>

    <form method="POST" action="bookTicket.php">
        
        <label>Number of Tickets</label>
        <input type="number" name="nr_tickets" min="1" required>

        <label>Booking Date</label>
        <input type="date" name="booking_date" required>

        <label>Booking Time</label>
        <input type="time" name="booking_time" required>

        <button type="submit" name="submit">Confirm Booking</button>
    </form>
</div>

</body>
</html>
