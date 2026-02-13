<?php 
/*
    Admin dashboard for Euphoria.
    Session start, DB connection, fetch users data.
*/
session_start();
include_once('config.php');

if (empty($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// Fetch all users for admin
$sql = "SELECT * FROM users";
$selectUsers = $conn->prepare($sql);
$selectUsers->execute();
$users_data = $selectUsers->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<style>
body {
    background-color: #000;
    font-family: 'Segoe UI', sans-serif;
    color: #fff;
}

/* Top Navbar */
.navbar {
    background: linear-gradient(90deg, #4b3cff, #6a5cff);
}

.navbar-brand {
    font-weight: 600;
    font-size: 18px;
}

.nav-link {
    color: white !important;
}

/* Sidebar - FULL BLACK */
.sidebar {
    background-color: #020202 !important;
    min-height: 100vh;
    border-right: 10px solid #471fa5;
}

.sidebar .nav-link {
    color: #bbb !important;
    font-weight: 500;
    padding: 12px 15px;
    border-radius: 8px;
    transition: all 0.3s ease;
}

/* 🔥 Hover Effect */
.sidebar .nav-link:hover {
    background: linear-gradient(90deg, #4b3cff, #6a5cff);
    color: #fff !important;
    transform: translateX(5px);
}

/* Active page */
.sidebar .active {
    background: linear-gradient(90deg, #4b3cff, #6a5cff);
    color: #fff !important;
}

/* Title */
h1.h2 {
    font-weight: 600;
    color: #6a5cff;
}

/* TABLE FIX */
.table {
    background-color: #111;
    border-radius: 10px;
    overflow: hidden;
}

/* FORCE white text everywhere */
.table th,
.table td {
    color: #ffffff !important;
}

/* Header row */
.table thead th {
    background: linear-gradient(90deg, #4b3cff, #6a5cff) !important;
    color: #ffffff !important;
    border: none;
}

/* Body rows */
.table tbody tr {
    background-color: #111 !important;
}

.table-striped > tbody > tr:nth-of-type(odd) {
    background-color: #161616 !important;
}

.table tbody tr:hover {
    background-color: #1f1f1f !important;
}

/* Links */
a {
    text-decoration: none;
    font-weight: 500;
}

a[href*="edit"] {
    color: #4b8dff;
}

a[href*="delete"] {
    color: #ff4b6e;
}
</style>



</head>
<body>

<header class="navbar navbar-dark sticky-top bg-dark flex-md-nowrap p-0 shadow">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3" href="#">
        <?php echo "Welcome to dashboard ".$_SESSION['username']; ?>
    </a>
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
                    <?php if ($_SESSION['is_admin'] == 1) { ?>
                        <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link active" href="admin_dashboard.php">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="list_events.php">Events</a></li>
                        <li class="nav-item"><a class="nav-link" href="bookings.php">Bookings</a></li>
                    <?php } else { ?>
                        <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="bookings.php">Bookings</a></li>
                    <?php } ?>
                </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Dashboard</h1>
            </div>

            <?php if ($_SESSION['is_admin'] == 1) { ?>
                <h2>Users</h2>
                <div class="table-responsive">
                    <table class="table table-striped table-sm">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Emri</th>
                                <th scope="col">Username</th>
                                <th scope="col">Email</th>
                                <th scope="col">Update</th>
                                <th scope="col">Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users_data as $user_data) { ?>
                                <tr>
                                    <td><?= $user_data['id']; ?></td>
                                    <td><?= $user_data['emri']; ?></td>
                                    <td><?= $user_data['username']; ?></td>
                                    <td><?= $user_data['email']; ?></td>
                                    <td><a href="editUsers.php?id=<?= $user_data['id'];?>">Update</a></td>
                                    <td><a href="deleteUsers.php?id=<?= $user_data['id'];?>">Delete</a></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
