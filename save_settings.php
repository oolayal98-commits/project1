<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$current_username = $_SESSION['username'];

// القيم الجديدة
$new_username = $_POST['new_username'];
$new_email = $_POST['new_email'];
$new_password = $_POST['new_password'];
$nickname = $_POST['nickname'];

// معالجة الصورة
$profile_image = null;

if (!empty($_FILES['profile_image']['name'])) {
    $image_name = time() . "_" . $_FILES['profile_image']['name'];
    $target = "images/" . $image_name;

    if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $target)) {
        $profile_image = $image_name;
    }
}

// بناء جملة SQL
$sql = "UPDATE users SET 
        username = '$new_username',
        email = '$new_email',
        nickname = '$nickname'";

if (!empty($new_password)) {
    $sql .= ", password = '$new_password'";
}

if ($profile_image !== null) {
    $sql .= ", profile_image = '$profile_image'";
}

$sql .= " WHERE username = '$current_username'";

// تنفيذ التحديث
if (mysqli_query($conn, $sql)) {

    // تحديث الجلسة
    $_SESSION['username'] = $new_username;

    // الرجوع للهوم
    header("Location: home.php");
}
