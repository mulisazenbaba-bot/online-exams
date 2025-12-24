<?php
include "../database.php";
$qry = mysqli_query($conn,"SELECT * FROM questions");
?>

<h2>All Questions</h2>

<table border="1">
<tr>
<th>ID</th><th>Question</th><th>Correct</th><th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($qry)){ ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['question']; ?></td>
<td><?php echo $row['correct_option']; ?></td>
<td>
<a href="edit_question.php?id=<?php echo $row['id']; ?>">Edit</a> |
<a href="delete_question.php?id=<?php echo $row['id']; ?>">Delete</a>
</td>
</tr>
<?php } ?>
</table>