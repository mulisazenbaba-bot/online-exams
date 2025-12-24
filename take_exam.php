<?php
session_start();
include "../database.php";

if (!isset($_GET['exam_id'])) {
    die("Exam not found");
}

$exam_id = $_GET['exam_id'];
$qry = mysqli_query($conn, "SELECT * FROM questions WHERE exam_id='$exam_id'");
?>

<form method="post" action="result.php">
<input type="hidden" name="exam_id" value="<?php echo $exam_id; ?>">

<?php while ($row = mysqli_fetch_assoc($qry)) { ?>

    <p><b><?php echo $row['question']; ?></b></p>

    <input type="radio" name="ans[<?php echo $row['id']; ?>]" value="option_a" required>
    <?php echo $row['option_a']; ?><br>

    <input type="radio" name="ans[<?php echo $row['id']; ?>]" value="option_b">
    <?php echo $row['option_b']; ?><br>

    <input type="radio" name="ans[<?php echo $row['id']; ?>]" value="option_c">
    <?php echo $row['option_c']; ?><br>

    <input type="radio" name="ans[<?php echo $row['id']; ?>]" value="option_d">
    <?php echo $row['option_d']; ?><br><br>

<?php } ?>

<button type="submit">Submit Exam</button>
</form>