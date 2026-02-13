<?php
session_start();
include_once('config.php');

// Only admins can access
if ($_SESSION['is_admin'] != '1') {
    header("Location: home.php");
    exit;
}

// Handle form submission
if (isset($_POST['submit'])) {

    $name = $_POST['event_name'];
    $date = $_POST['event_date'];
    $time = $_POST['event_time'];
    $desc = $_POST['event_desc'];
    $location = $_POST['event_location'] ?? '';  

    // Handle image upload
    $imgName = null;
    if (isset($_FILES['event_image']) && $_FILES['event_image']['error'] == 0) {
        $imgName = time() . '_' . $_FILES['event_image']['name']; // unique filename
        move_uploaded_file($_FILES['event_image']['tmp_name'], 'event_images/' . $imgName);
    }

    if (!empty($name) && !empty($date) && !empty($time) && !empty($location)) {

        $sql = "INSERT INTO events (event_name, event_date, event_time, event_desc, event_location, event_image)
                VALUES (:name, :date, :time, :desc, :location, :image)";

        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':date', $date);
        $stmt->bindParam(':time', $time);
        $stmt->bindParam(':desc', $desc);
        $stmt->bindParam(':location', $location);
        $stmt->bindParam(':image', $imgName); 

        $stmt->execute();

        header("Location: list_events.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Event</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121212;
            color: #fff;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(90deg, #6a11cb, #2575fc);
        }
        .navbar-brand, .nav-link {
            color: #fff !important;
        }
        .nav-link:hover {
            color: #ffd700 !important;
        }

        /* Container / Card */
        .container {
            max-width: 600px;
            margin-top: 50px;
            background-color: #1e1e1e;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
        }

        h2 {
            color: #fff;
            margin-bottom: 25px;
            text-align: center;
        }

        .form-control, textarea {
            background-color: #1e1e1e;
            color: #fff;
            border: 1px solid #444;
            padding: 12px 15px;
            border-radius: 5px;
        }

        .form-control:focus, textarea:focus {
            background-color: #1e1e1e !important;
            color: #fff !important;
            border-color: #2575fc;
            box-shadow: 0 0 8px #2575fc;
        }

        textarea {
            min-height: 100px;
        }

        label {
            color: #ccc;
        }

        button.btn-primary {
            background: #6a11cb;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            font-weight: bold;
            width: 100%;
            margin-top: 15px;
        }

        button.btn-primary:hover {
            background: #2575fc;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="home.php">Euphoria</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="list_events.php">Events</a></li>
                <li class="nav-item"><a class="nav-link" href="bookings.php">Bookings</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container py-5">
    <h1 class="mb-4">Add New Event</h1>

    <form action="addEvent.php" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Event Name</label>
            <input type="text" name="event_name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Event Date</label>
            <input type="date" name="event_date" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Event Time</label>
            <input type="time" name="event_time" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Location</label>
            <input type="text" name="event_location" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="event_desc" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Event Image</label>
            <input type="file" name="event_image" class="form-control" accept="image/*">
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Add Event</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

