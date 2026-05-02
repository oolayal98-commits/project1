<?php
$conn = mysqli_connect("localhost", "root", "", "mymovies");

if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}
?>
