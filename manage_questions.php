<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
include "admin_auth.php";
include "../database.php";

$questions = $conn->query("SELECT q.*, e.title AS exam_title FROM questions q JOIN exams e ON q.exam_id = e.id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Questions</title>
</head>
<body>
<h2>Manage Questions</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Exam</th>
        <th>Question</th>
        <th>Correct Option</th>
        <th>Actions</th>
    </tr>
    <?php while($q = $questions->fetch_assoc()){ ?>
    <tr>
        <td><?php echo $q['id']; ?></td>
        <td><?php echo htmlspecialchars($q['exam_title']); ?></td>
        <td><?php echo htmlspecialchars($q['question']); ?></td>
        <td><?php echo $q['correct_option']; ?></td>
        <td>
            <a href="edit_question.php?id=<?php echo $row['id']; ?>">Edit</a>
            <a href="delete_question.php?id=<?php echo $q['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

<br>
<a href="dashboard.php">Back to Dashboard</a>
</body>
</html>