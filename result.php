<?php
session_start();
include "../database.php";

if (!isset($_POST['exam_id']) || !isset($_POST['ans'])) {
    die("Invalid access");
}

$exam_id = $_POST['exam_id'];
$answers = $_POST['ans'];

$total = count($answers);
$correct = 0;

foreach ($answers as $qid => $user_answer) {
    $qry = mysqli_query($conn, "SELECT correct_option FROM questions WHERE id='$qid'");
    $row = mysqli_fetch_assoc($qry);

    if ($row['correct_option'] == $user_answer) {
        $correct++;
    }
}

$score = ($correct / $total) * 100;
?>

<h2>Exam Result</h2>
<p>Total Questions: <?php echo $total; ?></p>
<p>Correct Answers: <?php echo $correct; ?></p>
<p>Score: <?php echo $score; ?>%</p>

<a href="dashboard.php">Back to Dashboard</a>