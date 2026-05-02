<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

include "db.php";

$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title  = $_POST['title'];
    $rating = $_POST['rating'];
    $genre  = $_POST['genre'];

    // رفع البوستر
    $image_name = "";
    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "posters/" . $image_name);
    }

    // حفظ البيانات
    mysqli_query($conn, "INSERT INTO movies (title, rating, genre, image)
    VALUES ('$title', '$rating', '$genre', '$image_name')");

    $msg = "تم إضافة الفيلم بنجاح";
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>إضافة فيلم</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box fade-in">

    <img src="images/logo.png" class="logo">

    <h2>إضافة فيلم جديد</h2>

    <?php if ($msg): ?>
        <p style="color:#6bb3ff;"><?php echo $msg; ?></p>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <input type="text" name="title" placeholder="اسم الفيلم" required>

        <select name="rating" required>
            <option value="5">★★★★★</option>
            <option value="4">★★★★</option>
            <option value="3">★★★</option>
            <option value="2">★★</option>
            <option value="1">★</option>
        </select>

        <input type="text" name="genre" placeholder="نوع الفيلم" required>

        <label style="display:block; margin-top:10px;">بوستر الفيلم</label>
        <input type="file" name="image" required>

        <button class="btn-blue" type="submit">إضافة</button>
    </form>

    <a href="home.php" class="small-link">رجوع</a>

</div>

</body>
</html>
