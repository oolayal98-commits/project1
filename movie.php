<?php
include "db.php";

$id = $_GET['id'];
$q  = mysqli_query($conn, "SELECT * FROM movies WHERE id=$id");
$movie = mysqli_fetch_assoc($q);
?>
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
<title><?php echo $movie['title']; ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box fade-in">

    <img src="images/logo.png" class="logo">

    <h2><?php echo $movie['title']; ?></h2>

    <?php if ($movie['image']): ?>
        <img src="posters/<?php echo $movie['image']; ?>" width="200" style="border-radius:10px; margin-bottom:15px;">
    <?php endif; ?>

    <p>النوع: <?php echo $movie['genre']; ?></p>
    <p>التقييم الحالي: <?php echo $movie['rating']; ?> / 5</p>

    <h3 style="color:#6bb3ff;">قيّم هذا الفيلم</h3>

    <form method="post" action="rate.php">
        <input type="hidden" name="movie_id" value="<?php echo $movie['id']; ?>">

        <select name="rating" required>
            <option value="5">★★★★★</option>
            <option value="4">★★★★</option>
            <option value="3">★★★</option>
            <option value="2">★★</option>
            <option value="1">★</option>
        </select>

        <button class="btn-blue" type="submit">حفظ التقييم</button>
    </form>

    <a href="list.php" class="small-link">رجوع</a>

</div>

</body>
</html>
