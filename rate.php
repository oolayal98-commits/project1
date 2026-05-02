<?php
include "db.php";

$movie_id = $_POST['movie_id'];
$rating   = $_POST['rating'];

mysqli_query($conn, "UPDATE movies SET rating='$rating' WHERE id=$movie_id");

header("Location: movie.php?id=".$movie_id);
exit;
?>
