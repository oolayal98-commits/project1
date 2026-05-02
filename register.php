<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>MyMovies - إنشاء حساب</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box fade-in">

    <!-- الشعار -->
    <img src="images/logo.png" class="logo">

    <h2>إنشاء حساب</h2>

    <!-- نموذج إنشاء الحساب -->
    <form method="post" action="register_action.php">
        <input type="text" name="username" placeholder="اسم المستخدم" required>
        <input type="email" name="email" placeholder="البريد الإلكتروني" required>
        <input type="password" name="password" placeholder="كلمة المرور" required>

        <button class="btn-blue" type="submit">إنشاء حساب</button>
    </form>

    <!-- رجوع لتسجيل الدخول -->
    <a href="index.php" class="small-link">لديك حساب؟ تسجيل دخول</a>

</div>

</body>
</html>
