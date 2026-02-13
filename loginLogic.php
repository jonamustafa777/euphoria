<?php
/*
  Login logic for Euphoria Events
  Authenticates users and redirects them to home.php (events homepage)
*/

session_start();
include_once('config.php');

if(isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        echo "Please fill in all fields";
    } else {
        // Select user by username
        $sql = "SELECT id, emri, username, email, password, is_admin FROM users WHERE username=:username";
        $selectUser = $conn->prepare($sql);
        $selectUser->bindParam(":username", $username);
        $selectUser->execute();
        $data = $selectUser->fetch();

        if ($data == false) {
            echo "The user does not exist";
        } else {
            if (password_verify($password, $data['password'])) {
                // Store user info in session
                $_SESSION['id'] = $data['id'];
                $_SESSION['username'] = $data['username'];
                $_SESSION['email'] = $data['email'];
                $_SESSION['emri'] = $data['emri'];
                $_SESSION['is_admin'] = $data['is_admin'];

                // Redirect to home page for events
                header('Location: home.php');
                exit;
            } else {
                echo "The password is not valid";
            }
        }
    }
}
?>
