<?php
include "../database.php";

if(isset($_POST['add'])){
    $exam_id = $_POST['exam_id'];
    $question = $_POST['question'];
    $a = $_POST['a'];
    $b = $_POST['b'];
    $c = $_POST['c'];
    $d = $_POST['d'];
    $correct = $_POST['correct'];

    mysqli_query($conn,
    "INSERT INTO questions
    (exam_id, question, option_a, option_b, option_c, option_d, correct_option)
    VALUES
    ('$exam_id','$question','$a','$b','$c','$d','$correct')");
}
?>

<h2>Add Question</h2>
<form method="post">
Exam ID: <input type="number" name="exam_id" required><br>
Question: <input type="text" name="question" required><br>
Option A: <input type="text" name="a"><br>
Option B: <input type="text" name="b"><br>
Option C: <input type="text" name="c"><br>
Option D: <input type="text" name="d"><br>

Correct Option:
<select name="correct">
  <option value="option_a">A</option>
  <option value="option_b">B</option>
  <option value="option_c">C</option>
  <option value="option_d">D</option>
</select><br>

<button name="add">Add Question</button>
</form>