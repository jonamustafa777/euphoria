<?php 
/*
  Home page for Euphoria - Events
  Fetches all events from the database and displays them in a Bootstrap album layout
*/

session_start();
include_once('config.php');

// Redirect to login if session not set
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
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
    <title>Home - Euphoria Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
body {
    background-color: #0a0a0a; /* darker black for depth */
    color: #fff;
    font-family: 'Segoe UI', sans-serif;
}

/* Navbar */
.navbar {
    background: linear-gradient(90deg, #4b3cff, #6a5cff);
}
.navbar-brand, .navbar-text, .nav-link, .btn-outline-light {
    color: #fff !important;
}
.btn-outline-light:hover {
    background: linear-gradient(90deg, #4b3cff, #6a5cff);
    color: #fff;
    border-color: transparent;
}

/* Hero Section */
.hero {
    position: relative;
    height: 300px;
    background: url('your-hero-image.jpg') center/cover no-repeat;
    border-radius: 15px;
    margin-bottom: 50px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: #fff;
}
.hero h1 {
    font-size: 3rem;
    text-shadow: 0 0 15px rgba(106, 92, 255, 0.7);
}
.hero p {
    font-size: 1.2rem;
    text-shadow: 0 0 10px rgba(0,0,0,0.6);
}

/* Album & Cards */
.album {
    padding: 50px 0;
}
.card {
    background-color: #111111;
    border-radius: 12px;
    color: #fff;
    transition: transform 0.3s, box-shadow 0.3s, border 0.3s;
    border: 2px solid transparent; /* default border */
    position: relative;
}
.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 25px rgba(75, 60, 255, 0.5);
    border: 2px solid #6a5cff; /* purple border on hover */
}
.card-img-top {
    border-top-left-radius: 12px;
    border-top-right-radius: 12px;
    object-fit: cover;
    height: 250px;
    width: 100%;
}
.card-title {
    color: #b51ee8;
    font-weight: 600;
}
.card-text {
    color: #ccc;
}
.text-muted {
    color: #888 !important;
}

/* Optional badge / overlay icon */
.card .overlay-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background-color: #6a5cff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.8rem;
    font-weight: bold;
    color: #fff;
    box-shadow: 0 4px 10px rgba(75, 60, 255, 0.5);
    transition: transform 0.3s;
}
.card:hover .overlay-badge {
    transform: scale(1.2);
}

/* Buttons inside cards */
.btn-group .btn {
    background: linear-gradient(90deg, #4b3cff, #6a5cff);
    border: none;
    color: #fff;
    transition: 0.3s;
}
.btn-group .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(106, 92, 255, 0.6);
}


/* Responsive tweaks */
@media (max-width: 768px) {
    .album {
        padding: 30px 0;
    }
    .hero h1 {
        font-size: 2rem;
    }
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
            <a href="bookings.php" class="btn btn-outline-light btn-sm">Bookings</a>
           
            <?php if($_SESSION['is_admin'] == 1): ?>
                <a href="admin_dashboard.php" class="btn btn-outline-light btn-sm">Dashboard</a>
            <?php endif; ?>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </div>
  </nav>
</header>


  <section class="hero mb-5">
    <div>
      <h1>Welcome to Euphoria Events</h1>
      <p>Discover the most amazing events happening near you</p>
    </div>
  </section>

  
<div class="album">
    <div class="container">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
            <?php foreach ($events_data as $event): ?>
            <div class="col">
                <div class="card shadow-sm">

                    <!-- Main Event Image -->
                    <?php
                    $imgFile = !empty($event['event_image']) ? $event['event_image'] : 'techno.jpg';
                    ?>
                    <img src="event_images/<?php echo htmlspecialchars($imgFile); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($event['event_name']); ?>">

                    <!-- Optional overlay badge -->
                    <?php if(!empty($event['featured']) && $event['featured'] == 1): ?>
                        <div class="overlay-badge">HOT</div>
                    <?php endif; ?>

                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($event['event_name']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($event['event_desc']); ?></p>
                        <p class="card-text"><small class="text-muted">Date: <?php echo htmlspecialchars($event['event_date']); ?></small></p>
                        <p class="card-text"><small class="text-muted">Location: <?php echo htmlspecialchars($event['event_location']); ?></small></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="btn-group">
                                <a href="details.php?id=<?php echo $event['id']; ?>" class="btn btn-sm">View</a>
                                <?php if($_SESSION['is_admin'] == 1): ?>
                                <a href="edit.php?id=<?php echo $event['id']; ?>" class="btn btn-sm">Edit</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

</main>

  

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
