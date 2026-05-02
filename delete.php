<?php
include "db.php";

// لو المستخدم ضغط زر حذف
if (isset($_GET['del'])) {
    $id = $_GET['del'];
    mysqli_query($conn, "DELETE FROM movies WHERE id=$id");
}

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
<title>حذف فيلم</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="box fade-in">

    <img src="images/logo.png" class="logo">

    <h2>حذف فيلم</h2>

    <table>
        <tr>
            <th>البوستر</th>
            <th>الاسم</th>
            <th>النوع</th>
            <th>التقييم</th>
            <th>حذف</th>
        </tr>

        <?php while ($m = mysqli_fetch_assoc($q)): ?>
        <tr>
            <td>
                <?php if ($m['image']): ?>
                    <img src="posters/<?php echo $m['image']; ?>" width="70">
                <?php endif; ?>
            </td>

            <td><?php echo $m['title']; ?></td>
            <td><?php echo $m['genre']; ?></td>
            <td><?php echo $m['rating']; ?></td>

            <td>
                <a href="delete.php?del=<?php echo $m['id']; ?>" 
                   class="btn-blue" 
                   style="background:#b22222; padding:8px 15px; font-size:14px;">
                    حذف
                </a>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>

    <a href="home.php" class="small-link">رجوع</a>

</div>

</body>
</html>
