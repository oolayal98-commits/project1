<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>MyMovies - تسجيل دخول</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box fade-in">

    <!-- الشعار -->
    <img src="images/logo.png" class="logo">

    <h2>تسجيل دخول</h2>
<?php if (isset($_GET['error'])) echo "<p style='color:#ff6b6b;'>كلمه المرور او اسم المستخدم غير صحيحه <p>"; ?>

    <!-- نموذج تسجيل الدخول -->
    <form method="post" action="login.php">
        <input type="text" name="username" placeholder="اسم المستخدم" required>
        <input type="password" name="password" placeholder="كلمة المرور" required>

        <button class="btn-blue" type="submit">تسجيل دخول</button>
    </form>

    <!-- رابط إنشاء حساب -->
    <a href="register.php" class="small-link">لا تملك حساب؟ إنشاء حساب</a>

</div>

</body>
</html>
