<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>مرحباً بك</title>
<link rel="stylesheet" href="style.css">

<style>

/* الخلفية */
body {
    background: url("images/welcome.jpg") no-repeat center center fixed;
    background-size: cover;
}

/* الشعار الكبير */
.big-logo {
    width: 260px;
    position: absolute;
    left: 20px;
    top: 20px;
    filter: drop-shadow(0 0 12px rgba(255,255,255,0.8));
    animation: fadeSlide 1.2s ease forwards;
    opacity: 0;
}

/* البوكس في النص */
.center-box {
    width: 550px;              /* كبرته */
    margin: 220px auto;        /* نزلته تحت */
    padding: 50px 25px;        /* كبرته من الداخل */
    background: rgba(0,0,0,0.55);
    border-radius: 20px;
    text-align: center;
    color: white;
    box-shadow: 0 0 25px rgba(0,0,0,0.4);
}


/* أنيميشن */
@keyframes fadeSlide {
    0% { opacity: 0; transform: translateY(25px); }
    100% { opacity: 1; transform: translateY(0); }
}

</style>

</head>
<body>

<!-- الشعار -->
<img src="images/logo.png" class="big-logo">

<!-- البوكس -->
<div class="center-box">

    <h2 style="font-size:32px; margin-bottom:10px;">
        مرحباً بك يا <?php echo $username; ?>
    </h2>

    <p style="font-size:18px; color:#6bb3ff;">
        سعيدين بوجودك معنا 💙
    </p>

    <a href="home.php" class="btn-blue" style="margin-top:25px; display:inline-block;">
        الانتقال للصفحة الرئيسية
    </a>

</div>

</body>
</html>

