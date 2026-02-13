<?php 
/* 
  Session based on session identifier.
  Includes config.php for database connection.
  Fetches user data and shows a form to edit it.
*/

session_start();
include_once('config.php');

$id = $_GET['id'];

$sql = "SELECT * FROM users WHERE id=:id";
$selectUser = $conn->prepare($sql);
$selectUser->bindParam(':id', $id);
$selectUser->execute();

$user_data = $selectUser->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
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
}

/* Sidebar */
.sidebar {
    background-color: #000 !important;
    min-height: 100vh;
    border-right: 10px solid #471fa5;
}

.sidebar .nav-link {
    color: #bbb !important;
    padding: 12px 15px;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.sidebar .nav-link:hover {
    background: linear-gradient(90deg, #4b3cff, #6a5cff);
    color: #fff !important;
    transform: translateX(5px);
}

.sidebar .active {
    background: linear-gradient(90deg, #4b3cff, #6a5cff);
    color: #fff !important;
}

/* Title */
h1.h2 {
    color: #6a5cff;
    font-weight: 600;
}

/* Form Container */
.table-responsive {
    background-color: #111;
    padding: 30px;
    border-radius: 15px;
    max-width: 500px;
    box-shadow: 0 0 20px rgba(75, 60, 255, 0.2);
}

/* Form Inputs */
.form-control {
    background-color: #1a1a1a;
    border: 1px solid #2a2a2a;
    color: #fff;
}

.form-control:focus {
    background-color: #1a1a1a;
    color: #fff;
    border-color: #6a5cff;
    box-shadow: 0 0 8px rgba(106, 92, 255, 0.6);
}

/* Floating labels */
.form-floating label {
    color: #aaa;
}

.form-floating > .form-control:focus ~ label,
.form-floating > .form-control:not(:placeholder-shown) ~ label {
    color: #6a5cff;
}
/* Fix readonly input (ID field) */
.form-control[readonly] {
    background-color: #1a1a1a !important;
    color: #6a5cff !important;
    border: 1px solid #6a5cff !important;
    opacity: 1 !important;
    pointer-events: none;
}



/* Button */
.btn-primary {
    background: linear-gradient(90deg, #4b3cff, #6a5cff);
    border: none;
    transition: 0.3s;
}

.btn-primary:hover {
    transform: scale(1.03);
    box-shadow: 0 0 15px rgba(106, 92, 255, 0.6);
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
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="admin_dashboard.php">Dashboard</a>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Edit User Details</h1>
            </div>

            <div class="table-responsive">
                <form action="updateUsers.php" method="post">
                    <div class="form-floating mb-3">
                        <input type="number" class="form-control" name="id" value="<?php echo $user_data['id']; ?>" readonly>
                        <label>ID</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" name="emri" value="<?php echo $user_data['emri']; ?>">
                        <label>Emri</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" name="username" value="<?php echo $user_data['username']; ?>">
                        <label>Username</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="email" class="form-control" name="email" value="<?php echo $user_data['email']; ?>">
                        <label>Email</label>
                    </div>
                    <button class="btn btn-lg btn-primary w-100" type="submit" name="submit">Update</button>
                </form>
            </div>
        </main>
    </div>
</div>
</body>
</html>
