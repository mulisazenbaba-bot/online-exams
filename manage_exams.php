<?php
include "admin_auth.php";   
include "../database.php";  
if (isset($_POST['add_exam'])) {
    $title = trim($_POST['title']);

    $stmt = $conn->prepare("INSERT INTO exams (title) VALUES (?)");
    $stmt->bind_param("s", $title);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_exams.php");
    exit();
}
if (isset($_GET['delete_id'])) {
    $id = (int) $_GET['delete_id'];

    $stmt = $conn->prepare("DELETE FROM exams WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_exams.php");
    exit();
}
$result = $conn->query("SELECT * FROM exams ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Exams</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f2f2f2; }
        table { border-collapse: collapse; width: 80%; }
        th, td { border: 1px solid #ccc; padding: 8px; }
        th { background: #4CAF50; color: white; }
        a { padding: 5px 10px; color: white; text-decoration: none; border-radius: 4px; }
        .edit { background: #007BFF; }
        .delete { background: red; }
    </style>
</head>
<body>

<h2>Manage Exams</h2>

<form method="POST">
    <input type="text" name="title" placeholder="Exam Title" required>
    <input type="submit" name="add_exam" value="Add Exam">
</form>

<hr>

<table>
<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Actions</th>
</tr>

<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= htmlspecialchars($row['title']); ?></td>
    <td>
        <a class="edit" href="edit_exam.php?id=<?= $row['id']; ?>">Edit</a>
        <a class="delete"
           href="manage_exams.php?delete_id=<?= $row['id']; ?>"
           onclick="return confirm('Are you sure?')">Delete</a>
    </td>
</tr>
<?php } ?>

</table>

<br>
<a href="dashboard.php">⬅ Back to Dashboard</a>

</body>
</html>