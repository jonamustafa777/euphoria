<?php 
/*Creating a session  based on a session identifier, passed via a GET or POST request.
   Creating a form which users will use to give some event data, then we will post those datas into addEvent.php file
*/

session_start();

?>

<!DOCTYPE html>
<html>
<head>
  <title>Dashboard - Add Event</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    #floatingInput{
      margin: 20px 0px;
    }
  </style>
</head>
<body>

<header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
  <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#"><?php echo "Welcome to dashboard ".$_SESSION['username']; ?></a>
  <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
    <span class="navbar-toggler-icon"></span>
  </button>
  <input class="form-control form-control-dark w-50" type="text" placeholder="Search">
  <div class="navbar-nav">
    <div class="nav-item text-nowrap">
      <a class="nav-link px-3" href="logout.php">Sign out</a>
    </div>
  </div>
</header>

<div class="container-fluid">
  <div class="row">
    <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
      <div class="position-sticky pt-3">
        <ul class="nav flex-column">
           <?php if ($_SESSION['is_admin'] == 'true') { ?>
            <li class="nav-item">
              <a class="nav-link" href="home.php">
                Home
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link active" href="admin_dashboard.php">
                Dashboard
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="list_events.php">
                Events
              </a>
            </li>
          <?php } ?>
          <li class="nav-item">
            <a class="nav-link" href="bookings.php">
              Bookings
            </a>
          </li>
        </ul>
      </div>
    </nav>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
      <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <h1 class="h2">Dashboard</h1>
      </div>

      <h2>Add Event</h2>

      <form action="addEvent.php" method="post" enctype="multipart/form-data">
        <div class="form-floating">
          <input type="text" class="form-control" id="floatingInput" placeholder="Event Name" name="event_name" required>
          <label for="floatingInput">Event Name</label>
        </div>
        <div class="form-floating">
          <textarea class="form-control" id="floatingDescription" placeholder="Event Description" name="event_desc" style="height:100px" required></textarea>
          <label for="floatingDescription">Event Description</label>
        </div>
        <div class="form-floating">
          <input type="date" class="form-control" id="floatingDate" name="event_date" required>
          <label for="floatingDate">Event Date</label>
        </div>
        <div class="form-floating">
          <input type="text" class="form-control" id="floatingLocation" placeholder="Event Location" name="event_location" required>
          <label for="floatingLocation">Event Location</label>
        </div>
        <div class="form-floating">
          <input type="file" class="form-control" id="floatingImage" name="event_image">
          <label for="floatingImage">Event Image</label>
        </div>
        <button class="w-100 btn btn-lg btn-primary" type="submit" name="submit"> Add Event </button>
      </form>

    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
