<?php
include "admin_auth.php";
include "../database.php";

if (!isset($_GET['id'])) {
    die("Question ID not provided");
}

$id = intval($_GET['id']);
$query = "SELECT * FROM questions WHERE id = $id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    die("Question not found");
}

$row = mysqli_fetch_assoc($result);
if (isset($_POST['update'])) {
    $question = $_POST['question'];
    $a = $_POST['option_a'];
    $b = $_POST['option_b'];
    $c = $_POST['option_c'];
    $d = $_POST['option_d'];
    $correct = $_POST['correct_option'];

    $update = "UPDATE questions SET 
        question='$question',
        option_a='$a',
        option_b='$b',
        option_c='$c',
        option_d='$d',
        correct_option='$correct'
        WHERE id=$id";

    mysqli_query($conn, $update);

    header("Location: manage_questions.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Question</title>
</head>
<body>

<h2>Edit Question</h2>

<form method="post">
    <input type="text" name="question" value="<?php echo $row['question']; ?>" required><br><br>

    <input type="text" name="option_a" value="<?php echo $row['option_a']; ?>" required><br>
    <input type="text" name="option_b" value="<?php echo $row['option_b']; ?>" required><br>
    <input type="text" name="option_c" value="<?php echo $row['option_c']; ?>" required><br>
    <input type="text" name="option_d" value="<?php echo $row['option_d']; ?>" required><br><br>

    <label>Correct Option:</label>
    <select name="correct_option" required>
        <option value="a" <?php if($row['correct_option']=='a') echo 'selected'; ?>>A</option>
        <option value="b" <?php if($row['correct_option']=='b') echo 'selected'; ?>>B</option>
        <option value="c" <?php if($row['correct_option']=='c') echo 'selected'; ?>>C</option>
        <option value="d" <?php if($row['correct_option']=='d') echo 'selected'; ?>>D</option>
    </select>
    <br><br>

    <button type="submit" name="update">Update Question</button>
</form>

<br>
<a href="manage_questions.php">⬅ Back</a>

</body>
</html>