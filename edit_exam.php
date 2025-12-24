<?php
include "admin_auth.php";
include "../database.php";
if(!isset($_GET['id'])){
    header("Location: manage_exams.php");
    exit();
}

$exam_id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM exams WHERE id=?");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$result = $stmt->get_result();
$exam = $result->fetch_assoc();

if(!$exam){
    header("Location: manage_exams.php");
    exit();
}
if(isset($_POST['update_exam'])){
    $title = $_POST['title'];
    $stmt = $conn->prepare("UPDATE exams SET title=? WHERE id=?");
    $stmt->bind_param("si", $title, $exam_id);
    $stmt->execute();
    $stmt->close();
    header("Location: manage_exams.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Exam</title>
    <style>
        body { font-family: Arial; margin: 20px; background-color: #f2f2f2; }
        input[type=text] { padding: 5px; width: 300px; }
        input[type=submit] { padding: 5px 10px; background-color: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer; }
        input[type=submit]:hover { background-color: #45a049; }
    </style>
</head>
<body>
<h2>Edit Exam</h2>

<form method="POST">
    <input type="text" name="title" value="<?php echo htmlspecialchars($exam['title']); ?>" required>
    <input type="submit" name="update_exam" value="Update Exam">
</form>

<br>
<a href="manage_exams.php">Back to Manage Exams</a>

</body>
</html>