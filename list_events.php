<?php
session_start();
include_once('config.php');

if ($_SESSION['is_admin'] != 1) {
    header("Location: home.php");
    exit;
}

// Handle Add Event form submission
if (isset($_POST['submit'])) {

    $name = $_POST['event_name'];
    $date = $_POST['event_date'];
    $time = $_POST['event_time'];
    $desc = $_POST['event_desc'];
    $location = $_POST['event_location'] ?? '';

    if (!empty($name) && !empty($date) && !empty($time)) {
        $sql = "INSERT INTO events (event_name, event_date, event_time, event_desc, event_location)
                VALUES (:name, :date, :time, :desc, :location)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':time', $time);
        $stmt->bindParam(':desc', $desc);
        $stmt->bindParam(':location', $location);
        $stmt->execute();

        header("Location: list_events.php");
        exit;
    }
}

// Fetch all events
$sql = "SELECT * FROM events";
$selectEvents = $conn->prepare($sql);
$selectEvents->execute();
$events_data = $selectEvents->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Events - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121212;
            color: #fff;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            background: linear-gradient(90deg, #6a11cb, #2575fc);
            padding: 1rem 2rem;
            aligtn-items: right;
        }

        .navbar-brand {
            color: #fff !important;
            font-weight: bold;
        }

        .admin-card {
            background-color: #1e1e1e;
            padding: 30px;
            border-radius: 12px;
            margin-bottom: 40px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.4);
        }

        .form-control, textarea {
            background-color: #1e1e1e;
            color: #fff;
            border: 1px solid #444;
            border-radius: 5px;
        }

        .form-control:focus, textarea:focus {
            background-color: #1e1e1e;
            color: #fff;
            border-color: #2575fc;
            box-shadow: 0 0 8px #2575fc;
        }

        .btn-primary {
            background: #6a11cb;
            border: none;
            font-weight: bold;
        }

        .btn-primary:hover {
            background: #2575fc;
        }

        .table {
            color: #fff;
        }

        .table thead {
            background-color: #1e1e1e;
        }

        .table tbody tr {
            background-color: #181818;
            transition: 0.3s;
        }

        .table tbody tr:hover {
            background-color: #222;
        }

        .btn-warning {
            background-color: #ffc107;
            border: none;
            font-weight: bold;
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
            font-weight: bold;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        h1, h3 {
            font-weight: 600;
        }

        hr {
            border-color: #333;
        }

       
        .btn-primary:active {
            transform: scale(0.98);
        }
       
input[type="date"],
input[type="time"],
input[type="text"],
textarea {
    background-color: #1e1e1e;
    color: #fff;
    border: 1px solid #444;
    border-radius: 5px;
    padding: 12px 15px;
}

input[type="date"]::-webkit-calendar-picker-indicator,
input[type="time"]::-webkit-calendar-picker-indicator {
    filter: invert(1);
}

input[type="date"]:focus,
input[type="time"]:focus,
input[type="text"]:focus,
textarea:focus {
    background-color: #1e1e1e;
    color: #fff;
    border-color: #2575fc;
    box-shadow: 0 0 8px #2575fc;
}


input[type="date"]::-moz-placeholder,
input[type="time"]::-moz-placeholder,
input[type="text"]::-moz-placeholder {
    color: #ccc;
}

    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="container d-flex justify-content-between">
        <span class="navbar-brand">Euphoria Admin Panel</span>
        <a href="home.php" class="btn btn-outline-light btn-sm">Home</a>
        <a href="admin_dashboard.php" class="btn btn-outline-light btn-sm">Dashboard</a>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
</nav>

<div class="container py-5">

    <h1 class="mb-4">Manage Events</h1>

    <!-- Add Event Card -->
    <div class="admin-card">
        <h3 class="mb-3">Add New Event</h3>

        <form method="post">
            <div class="mb-3">
                <input type="text" class="form-control" name="event_name" placeholder="Event Name" required>
            </div>

            <div class="mb-3">
                <input type="date" class="form-control" name="event_date" required>
            </div>

            <div class="mb-3">
                <input type="time" class="form-control" name="event_time" required>
            </div>

            <div class="mb-3">
                <textarea class="form-control" name="event_desc" placeholder="Event Description"></textarea>
            </div>

            <div class="mb-3">
                <input type="text" class="form-control" name="event_location" placeholder="Event Location">
            </div>

            <button class="btn btn-primary px-4" type="submit" name="submit">Add Event</button>
        </form>
    </div>

    <!-- Events Table -->
    <div class="admin-card">
        <h3 class="mb-3">All Events</h3>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Description</th>
                        <th>Location</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events_data as $event): ?>
                        <tr>
                            <td><?= $event['id'] ?></td>
                            <td><?= htmlspecialchars($event['event_name']) ?></td>
                            <td><?= $event['event_date'] ?></td>
                            <td><?= $event['event_time'] ?></td>
                            <td><?= htmlspecialchars($event['event_desc']) ?></td>
                            <td><?= htmlspecialchars($event['event_location']) ?></td>
                            <td>
                                <?php if ($_SESSION['is_admin'] == 1): ?>
                                <a href="edit.php?id=<?= $event['id'] ?>" 
                                   class="btn btn-sm btn-warning me-2">Edit</a>
                                <a href="delete.php?id=<?= $event['id'] ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this event?');">
                                   Delete
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>

</div>

</body>
</html>
