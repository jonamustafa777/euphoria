<?php
include_once('config.php');

if(isset($_POST['submit']))
{
    $emri = $_POST['emri'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if(empty($emri) || empty($username) || empty($email) || empty($password) || empty($confirm_password))
    {
        echo "You have not filled in all the fields.";
    }
    else if ($password !== $confirm_password) {
        echo "Passwords do not match!";
    }
    else
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users(emri,username,email,password) VALUES (:emri, :username, :email, :password)";
        $insertSql = $conn->prepare($sql);

        $insertSql->bindParam(':emri', $emri);
        $insertSql->bindParam(':username', $username);
        $insertSql->bindParam(':email', $email);
        $insertSql->bindParam(':password', $hashedPassword);

        $insertSql->execute();

        header("Location: login.php");
    }
}
?>
