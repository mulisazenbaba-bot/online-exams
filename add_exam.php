<?php
include "admin_auth.php";
include "../database.php";

if(isset($_POST['add_exam'])){
    $title = $_POST['title'];
    $stmt = $conn->prepare("INSERT INTO exams (title) VALUES (?)");
    $stmt->bind_param("s", $title);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_exams.php");
    exit();
}
?>

<h2>Add Exam</h2>
<form method="POST">
    <input type="text" name="title" placeholder="Exam Title" required><br><br>
    <input type="submit" name="add_exam" value="Add Exam">
</form>
<a href="dashboard.php">Back to Dashboard</a>