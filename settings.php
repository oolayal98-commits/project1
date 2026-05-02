<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$username = $_SESSION['username'];

// جلب بيانات المستخدم الحالية (mysqli)
$sql = "SELECT * FROM users WHERE username='$username'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// تجهيز الصورة
$profile_image = "images/default.png"; // صورة افتراضية
if (!empty($user['profile_image'])) {
    $profile_image = "images/" . $user['profile_image'];
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>الإعدادات</title>
<link rel="stylesheet" href="style.css">

<style>
.settings-box {
    width: 450px;
    margin: 120px auto;
    background: rgba(0,0,0,0.55);
    padding: 30px;
    border-radius: 20px;
    text-align: center;
    color: white;
}
.settings-box input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 10px;
    border: none;
}
.profile-img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 15px;
    border: 3px solid #6bb3ff;
}
</style>

</head>
<body>

<div class="settings-box">

    <h2>إعدادات الحساب</h2>

    <img src="<?php echo $profile_image; ?>" class="profile-img">

    <form action="save_settings.php" method="post" enctype="multipart/form-data">

        <label>اسم المستخدم:</label>
        <input type="text" name="new_username" value="<?php echo $user['username']; ?>">

        <label>الإيميل:</label>
        <input type="email" name="new_email" value="<?php echo $user['email']; ?>">

        <label>النيك نيم:</label>
        <input type="text" name="nickname" value="<?php echo $user['nickname'] ?? ''; ?>">

        <label>كلمة المرور الجديدة:</label>
        <input type="password" name="new_password">

        <label>الصورة الشخصية:</label>
        <input type="file" name="profile_image">

        <button type="submit" style="padding:12px 25px; border-radius:10px; background:#3498db; color:white; border:none; margin-top:15px;">
            حفظ التغييرات
        </button>

    </form>

</div>

</body>
</html>
