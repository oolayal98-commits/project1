<?php
session_start();
include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];

$q = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");

if (mysqli_num_rows($q) > 0) {
    $_SESSION['username'] = $username;
   header("Location: welcome.php");
    exit;
} else {
    header("Location: index.php?error=1");
    exit;
}
?>
