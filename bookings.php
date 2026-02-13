<?php 
session_start();
include_once('config.php');


if (!isset($_SESSION['id']) || !isset($_SESSION['is_admin'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['id'];
$is_admin = (int) $_SESSION['is_admin'];

// Fetch bookings based on user type
if ($is_admin === 1) {
    $sql = "SELECT events.event_name, users.email, ticket_bookings.id, ticket_bookings.nr_tickets, 
            ticket_bookings.booking_date, ticket_bookings.booking_time, ticket_bookings.booking_status
            FROM events
            INNER JOIN ticket_bookings ON events.id = ticket_bookings.event_id
            INNER JOIN users ON users.id = ticket_bookings.user_id";
    $selectBookings = $conn->prepare($sql);
    $selectBookings->execute();
    $bookings_data = $selectBookings->fetchAll();
} else {
    $sql = "SELECT events.event_name, users.email, ticket_bookings.nr_tickets, 
            ticket_bookings.booking_date, ticket_bookings.booking_time, ticket_bookings.booking_status
            FROM events
            INNER JOIN ticket_bookings ON events.id = ticket_bookings.event_id
            INNER JOIN users ON users.id = ticket_bookings.user_id
            WHERE ticket_bookings.user_id = :user_id";
    $selectBookings = $conn->prepare($sql);
    $selectBookings->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $selectBookings->execute();
    $bookings_data = $selectBookings->fetchAll();
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Bookings - Euphoria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            background-color: #131111;
            color: #fff;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            background: linear-gradient(90deg, #6a11cb, #2575fc);
        }

        .navbar a, .navbar .navbar-brand, .navbar-text {
            color: #fff !important;
        }

        h1, h2 {
            color: #fff;
        }

        .table {
            background-color: #1e1e1e;
            color: #fff;
            border-color: #f5f1f1;
        }

        .table th, 
        .table td {
            vertical-align: middle;
            border-color: #333;
            color: #fff !important;
        }


        .table-striped > tbody > tr:nth-of-type(odd) {
            background-color: #2a2a2a;
        }

        .btn-approve {
            background: #6a11cb;
            color: #fff;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .btn-approve:hover {
            background: #2575fc;
            color: #fff;
        }

        .btn-decline {
            background: #fc5f5f;
            color: #fff;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .btn-decline:hover {
            background: #ff0000;
            color: #fff;
        }
    </style>
</head>
<body>

<header>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="home.php">Euphoria</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
                    <?php if ($is_admin === 1) { ?>
                        <li class="nav-item"><a class="nav-link active" href="bookings.php">Bookings</a></li>
                        <li class="nav-item"><a class="nav-link" href="list_events.php">Events</a></li>
                    <?php } else { ?>
                        <li class="nav-item"><a class="nav-link active" href="bookTicket.php">Book a Ticket</a></li>
                    <?php } ?>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<div class="container py-5">
    <h2>Event Bookings</h2>
    <div class="table-responsive">
        <table class="table table-striped table-sm">
            <thead>
                <tr>
                    <th>Event Name</th>
                    <th>User Email</th>
                    <th>Tickets</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <?php if ($is_admin === 1) { ?>
                        <th>Approve</th>
                        <th>Decline</th>
                    <?php } ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings_data as $booking) { ?>
                <tr>
                    <td><?= $booking['event_name']; ?></td>
                    <td><?= $booking['email'] ?? '—'; ?></td>
                    <td><?= $booking['nr_tickets']; ?></td>
                    <td><?= $booking['booking_date']; ?></td>
                    <td><?= $booking['booking_time']; ?></td>
                    <td><?= $booking['booking_status']; ?></td>
                    <?php if ($_SESSION['is_admin'] == 1) { ?>
                        <td><a class="btn btn-approve" href="approveBooking.php?id=<?= $booking['id'];?>">Approve</a></td>
                        <td><a class="btn btn-decline" href="decline.php?id=<?= $booking['id'];?>">Decline</a></td>
                    <?php } ?>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
