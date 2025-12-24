<?php
include "admin_auth.php";
include "../database.php";

$sql = "SELECT * FROM results";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Results</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f2f2f2; }
        table { border-collapse: collapse; width: 80%; }
        th, td { border: 1px solid #ccc; padding: 8px; }
        th { background: #4CAF50; color: white; }
    </style>
</head>
<body>

<h2>Exam Results</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Student</th>
        <th>Exam</th>
        <th>Score</th>
    </tr>

    <?php
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['student_name']}</td>
                    <td>{$row['exam_title']}</td>
                    <td>{$row['score']}</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No results found</td></tr>";
    }
    ?>
</table>

<br>
<a href="dashboard.php">Back to Dashboard</a>

</body>
</html>