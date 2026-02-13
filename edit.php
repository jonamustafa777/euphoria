<?php
session_start();
include_once('config.php');

if ($_SESSION['is_admin'] != 1) {
    header("Location: home.php");
    exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM events WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id);
$stmt->execute();
$event = $stmt->fetch();

if (isset($_POST['submit'])) {
    $name = $_POST['event_name'];
    $date = $_POST['event_date'];
    $time = $_POST['event_time'];
    $desc = $_POST['event_desc'];
    $location = $_POST['event_location'];


$imgName = $event['event_image']; 


if (isset($_FILES['event_image']) && $_FILES['event_image']['error'] == 0) {
    $imgName = time() . '_' . $_FILES['event_image']['name'];
    move_uploaded_file($_FILES['event_image']['tmp_name'], 'event_images/' . $imgName);
}


    $sql = "UPDATE events 
            SET event_name=:name, event_date=:date, event_time=:time, 
                event_desc=:desc, event_location=:location, event_image=:image 
            WHERE id=:id";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':date', $date);
    $stmt->bindParam(':time', $time);
    $stmt->bindParam(':desc', $desc);
    $stmt->bindParam(':location', $location);
    $stmt->bindParam(':image', $imgName);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    header("Location: home.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Event</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
   background-color: #121212;
    color: #fff; 
    font-family: 'Segoe UI',
     sans-serif; 
  }
.navbar {
   background: linear-gradient(90deg, #6a11cb, #2575fc);
   }
.form-control, 
.form-select, textarea { 
  background-color: #1e1e1e; 
  color: #fff; 
  border: 1px solid #444;
   padding: 12px 15px;
    border-radius: 5px; 
  }
.form-control:focus, 
.form-select:focus, textarea:focus { 
  background-color: #1e1e1e !important;
   color: #fff !important; 
   border-color: #2575fc; 
   box-shadow: 0 0 8px #2575fc; 
  }
label {
   color: #ccc;
    font-weight: 500;
   }
button.btn-primary { 
  background: #6a11cb;
   border: none; 
   padding: 12px 20px;
    border-radius: 5px; 
    font-weight: bold;
   }
button.btn-primary:hover { 
  background: #2575fc;
 }
.card { 
  background-color: #1e1e1e; 
  border-radius: 10px;
   padding: 30px;
    margin: 50px auto;
     max-width: 600px;
     }
h1, h2 { 
  color: #fff;
   margin-bottom: 20px;
   }
textarea { 
  min-height: 100px;
 }
img.event-preview { 
  width: 100%; 
  border-radius: 5px; 
  margin-bottom: 15px;
   }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="admin_dashboard.php">Euphoria Admin</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="list_events.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="bookings.php">Bookings</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-7">
      <div class="card">
        <h2 class="mb-4 text-center">Edit Event</h2>
        <form method="post" enctype="multipart/form-data">
          

          <div class="mb-3">
            <label for="event_name" class="form-label">Event Name</label>
            <input type="text" id="event_name" name="event_name" class="form-control" value="<?= htmlspecialchars($event['event_name']) ?>" required>
          </div>
          <div class="mb-3">
            <label for="event_date" class="form-label">Event Date</label>
            <input type="date" id="event_date" name="event_date" class="form-control" value="<?= $event['event_date'] ?>" required>
          </div>
          <div class="mb-3">
            <label for="event_time" class="form-label">Event Time</label>
            <input type="time" id="event_time" name="event_time" class="form-control" value="<?= $event['event_time'] ?>" required>
          </div>
          <div class="mb-3">
            <label for="event_desc" class="form-label">Event Description</label>
            <textarea id="event_desc" name="event_desc" class="form-control" rows="5"><?= htmlspecialchars($event['event_desc']) ?></textarea>
          </div>
          <div class="mb-3">
            <label for="event_location" class="form-label">Event Location</label>
            <input type="text" id="event_location" name="event_location" class="form-control" value="<?= htmlspecialchars($event['event_location']) ?>" required>
          </div>
          <div class="mb-3">
          <label for="event_image" class="form-label">Change Event Image</label>
          <input type="file" name="event_image" class="form-control" accept="image/*">
          <input type="hidden" name="current_image" value="<?= htmlspecialchars($event['event_image']); ?>">
          </div>

          <button type="submit" name="submit" class="btn btn-primary w-100">Update Event</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
