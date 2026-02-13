<?php 
session_start();
include_once('config.php');

// Check if 'id' exists in URL
if (!isset($_GET['id'])) {
    // redirect if no ID
    header("Location: home.php");
    exit;
}

$id = (int) $_GET['id'];
$_SESSION['event_id'] = $id;

// Fetch event
$sql = "SELECT * FROM events WHERE id = :id";
$selectEvent = $conn->prepare($sql);
$selectEvent->bindParam(":id", $id);
$selectEvent->execute();
$event_data = $selectEvent->fetch(PDO::FETCH_ASSOC);

// Check if the event exists
if (!$event_data) {
    // redirect if no event found
    header("Location: home.php");
    exit;
}
?>


<!DOCTYPE html>
<html>
<head>
  <title>Euphoria Event</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1">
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
        .navbar-brand, .navbar-text, .nav-link {
            color: #fff !important;
        }
        .btn-outline-light {
            border-color: #fff;
            color: #fff;
        }
        .btn-outline-light:hover {
            background-color: #6a11cb;
            border-color: #2575fc;
            color: #fff;
        }

    /* Card */
    .card {
      background-color: #1e1e1e;
      border-radius: 10px;
      padding: 30px;
      margin-top: 50px;
      margin-bottom: 100px;
    }

    .card img {
      border-radius: 8px;
    }

    /* Form Inputs */
    .form-control, .form-select, textarea {
      background-color: #1e1e1e;
      color: #fff;
      border: 1px solid #444;
      border-radius: 5px;
      padding: 12px 15px;
      margin-bottom: 20px;
    }

    .form-control:focus, .form-select:focus, textarea:focus {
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

    h1, h4 {
      color: #fff;
    }

    p {
      color: #ccc;
    }

    .section-title {
      margin-bottom: 40px;
    }

    .white-box {
      background-color: #1e1e1e;
      border-radius: 10px;
      padding: 15px;
    }
  </style>
</head>
<body>

<header>
  <!-- Navbar -->
  <nav class="navbar navbar-dark" style="background: linear-gradient(90deg, #6a11cb, #2575fc); padding: 1rem 2rem;">
    <div class="container d-flex justify-content-between align-items-center">
        <!-- Brand -->
        <a href="home.php" class="navbar-brand mb-0 h1">
            Euphoria Events
        </a>

        <!-- User Links -->
        <div class="d-flex align-items-center gap-3">
            <span class="text-white">Hello, <?php echo $_SESSION['username']; ?></span>
            <a href="home.php" class="btn btn-outline-light btn-sm">Home</a>
            
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
  </nav>
</header>

<section class="py-5 text-center container">
  <div class="row py-lg-5">
    <div class="col-lg-6 col-md-8 mx-auto">
      <h1 class="fw-light">Book your ticket</h1>
      <p class="lead text-muted">Reserve your spot for this event</p>
    </div>
  </div>
</section>

<div class="album py-5 bg-dark">
  <div class="container">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="col-lg-5 col-md-5 col-sm-6">
            <div class="white-box text-center" style="width: 100%;height: 100%;">
              <img src="event_images/<?php echo $event_data['event_image']; ?>" class="img-responsive" style="width: 70%; height: 90%;">
            </div>
          </div>
          <div class="col-lg-7 col-md-7 col-sm-6">
            <h4 class="box-title mt-5"><?php echo $event_data['event_name']; ?></h4>
            <p><?php echo $event_data['event_desc']; ?></p>
            <form action="bookTicket.php" method="POST">
              <div class="form-floating">
                <input type="number" class="form-control" placeholder="Number of tickets" name="nr_tickets" min="1" required>
                <label>Number of tickets</label>
              </div>
              <div class="form-floating">
                <input type="date" class="form-control" placeholder="Date" name="booking_date" required>
                <label>Date</label>
              </div>
             <div class="form-floating mb-3">
                <select class="form-select" name="booking_time" required>
                  <option value="" disabled selected>Choose time</option>
                  <option value="23:00">11:00 PM</option>
                  <option value="00:00">12:00 AM</option>
                  <option value="01:00">1:00 AM</option>
                  <option value="03:00">3:00 AM</option>
                  <option value="05:00">5:00 AM</option>

                </select>

                <label for="booking_time">Time</label>
            </div>

              <button class="w-100 btn btn-lg btn-primary" type="submit" name="submit">Book</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
