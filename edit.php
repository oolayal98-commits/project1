<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

include "db.php";

// التحقق من وجود id
if (!isset($_GET['id'])) {
    die("خطأ: لم يتم تحديد الفيلم");
}

$id = $_GET['id'];

// جلب بيانات الفيلم
$result = mysqli_query($conn, "SELECT * FROM movies WHERE id = $id");
$movie = mysqli_fetch_assoc($result);

if (!$movie) {
    die("خطأ: الفيلم غير موجود");
}

$msg = "";

// عند حفظ التعديل
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title  = $_POST['title'];
    $rating = $_POST['rating'];
    $genre  = $_POST['genre'];

    // تحديث الصورة إذا تم رفع واحدة جديدة
    $image_name = $movie['image'];

    if (!empty($_FILES['image']['name'])) {
        $image_name = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "posters/" . $image_name);
    }

    mysqli_query($conn, "UPDATE movies SET 
        title='$title',
        rating='$rating',
        genre='$genre',
        image='$image_name'
        WHERE id=$id
    ");

    $msg = "تم تعديل الفيلم بنجاح";
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>تعديل فيلم</title>
<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="box fade-in">

    <img src="images/logo.png" class="logo">

    <h2>تعديل الفيلم</h2>

    <?php if ($msg): ?>
        <p style="color:#6bb3ff;"><?php echo $msg; ?></p>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <input type="text" name="title" value="<?php echo $movie['title']; ?>" required>

        <select name="rating" required>
            <option value="5" <?php if($movie['rating']==5) echo 'selected'; ?>>★★★★★</option>
            <option value="4" <?php if($movie['rating']==4) echo 'selected'; ?>>★★★★</option>
            <option value="3" <?php if($movie['rating']==3) echo 'selected'; ?>>★★★</option>
            <option value="2" <?php if($movie['rating']==2) echo 'selected'; ?>>★★</option>
            <option value="1" <?php if($movie['rating']==1) echo 'selected'; ?>>★</option>
        </select>

        <input type="text" name="genre" value="<?php echo $movie['genre']; ?>" required>

        <label style="display:block; margin-top:10px;">بوستر الفيلم</label>
        <input type="file" name="image">

        <button class="btn-blue" type="submit">حفظ التعديلات</button>
    </form>

    <a href="list.php" class="small-link">رجوع</a>

</div>

</body>
</html>
