<?php
include "db.php";

$q = mysqli_query($conn, "SELECT * FROM movies");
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
<title>عرض الأفلام</title>
<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="box fade-in">

    <img src="images/logo.png" class="logo">

    <h2>عرض الأفلام</h2>

 <table>
    <tr>
        <th>البوستر</th>
        <th>الاسم</th>
        <th>النوع</th>
        <th>التقييم</th>
        <th>عرض</th>
        <th>تعديل</th>
       
    </tr>

    <?php while ($m = mysqli_fetch_assoc($q)): ?>
    <tr>
        <td>
            <?php if (!empty($m['image'])): ?>
                <img src="posters/<?php echo $m['image']; ?>" width="70">
            <?php else: ?>
                <span style="color:#ccc;">لا توجد صورة</span>
            <?php endif; ?>
        </td>

        <td><?php echo $m['title']; ?></td>
        <td><?php echo $m['genre']; ?></td>
        <td><?php echo $m['rating']; ?></td>

        <td>
            <a href="movie.php?id=<?php echo $m['id']; ?>" class="btn-blue" style="padding:8px 15px; font-size:14px;">
                عرض
            </a>
        </td>

        <td>
            <a href="edit.php?id=<?php echo $m['id']; ?>" class="btn-blue" style="padding:8px 15px; font-size:14px; background:#ffc107;">
                تعديل
            </a>
      
         
        </td>
    </tr>
    <?php endwhile; ?>
</table>


    <a href="home.php" class="small-link">رجوع</a>

</div>

</body>
</html>
