<?php
session_start();
include "db.php";

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$username = $_SESSION['username'];

// جلب بيانات المستخدم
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
<title>ملفي الشخصي</title>
<link rel="stylesheet" href="style.css">

<style>
.profile-box {
    width: 450px;
    margin: 120px auto;
    background: rgba(0,0,0,0.55);
    padding: 35px;
    border-radius: 20px;
    text-align: center;
    color: white;
    box-shadow: 0 0 25px rgba(0,0,0,0.6);
}

.profile-img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 15px;
    border: 3px solid #6bb3ff;
}

.info-box {
    background: rgba(255,255,255,0.08);
    padding: 12px;
    border-radius: 10px;
    margin: 10px 0;
    font-size: 17px;
}
</style>

</head>
<body>

<div class="profile-box fade-in">

    <img src="<?php echo $profile_image; ?>" class="profile-img">

    <h2>ملفي الشخصي</h2>

    <div class="info-box">
        اسم المستخدم:  
        <span style="color:#6bb3ff;"><?php echo $user['username']; ?></span>
    </div>

    <div class="info-box">
        الإيميل:  
        <span style="color:#6bb3ff;"><?php echo $user['email']; ?></span>
    </div>

    <div class="info-box">
        النيك نيم:  
        <span style="color:#6bb3ff;"><?php echo $user['nickname'] ?? '—'; ?></span>
    </div>

    
    <a href="settings.php" class="btn-blue" style="margin-bottom:10px;">تعديل الملف الشخصي</a>
    <a href="home.php" class="btn-blue" style="margin-bottom:10px;">رجوع</a>
    <a href="logout.php" class="small-link">تسجيل خروج</a>

</div>

</body>
</html>
