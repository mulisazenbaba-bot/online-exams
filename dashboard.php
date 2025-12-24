<?php
session_start();
include "../database.php";

$result = mysqli_query($conn, "SELECT * FROM exams");
?>

<h2>Available Exams</h2>

<?php while($row = mysqli_fetch_assoc($result)){ ?>
    <a href="take_exam.php?exam_id=<?=$row['id']?>"><?=$row['title']?></a><br>
<?php } ?>

<br>
<a href="logout.php">Logout</a>