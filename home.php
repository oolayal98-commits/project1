<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>MyMovies - الرئيسية</title>
<link rel="stylesheet" href="style.css">

</head>
<body>



<div class="box fade-in">

    <!-- الشعار -->
    <img src="images/logo.png" class="logo">

    <h2>مرحباً <?php echo $_SESSION['username']; ?></h2>

    <!-- أزرار التحكم -->
    <a href="list.php" class="btn-blue" style="margin-top:15px;">عرض الأفلام</a>
    <a href="add.php" class="btn-blue" style="margin-top:15px;">إضافة فيلم</a>
   
    <a href="delete.php" class="btn-blue" style="margin-top:15px;">حذف فيلم</a>
    <a href="profile.php" class="btn-blue" style="margin-top:15px;">ملفي الشخصي</a>

    <!-- تسجيل خروج -->
    <a href="logout.php" class="small-link">تسجيل خروج</a>

</div>
<script>
function toggleMenu() {
    let menu = document.getElementById("sideMenu");
    menu.style.right = (menu.style.right === "0px") ? "-300px" : "0px";
}
</script>

</body>
</html>
